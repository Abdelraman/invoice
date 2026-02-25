<?php

namespace App\Services\Invoice;

use App\DTOs\InvoiceDTO;
use App\DTOs\PaymentDTO;
use App\Enums\ContractStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Payment;
use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Services\Tax\TaxService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InvoiceService
{
    public function __construct(
        private ContractRepositoryInterface $contractRepo,
        private InvoiceRepositoryInterface  $invoiceRepo,
        private PaymentRepositoryInterface  $paymentRepo,
        private TaxService                  $taxService,
    )
    {
    }

    public function storeInvoice(InvoiceDTO $dto): Invoice
    {
        return DB::transaction(function () use ($dto) {

            $contract = $this->contractRepo->findById($dto->contract_id);

            if (!$contract) {
                throw new ModelNotFoundException("Contract not found with ID: {$dto->contract_id}");
            }

            if ($contract->status !== ContractStatusEnum::ACTIVE) {
                throw new InvalidArgumentException("Cannot create invoice for non-active contract");
            }

            $subtotal = $contract->rent_amount;

            $taxAmount = $this->taxService->calculateTotalTax($subtotal);

            $total = $subtotal + $taxAmount;

            $invoiceNumber = $this->generateInvoiceNumber($contract->tenant_id);

            $invoiceData = [
                'contract_id' => $dto->contract_id,
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'status' => InvoiceStatusEnum::PENDING,
                'due_date' => $dto->due_date,
            ];

            return $this->invoiceRepo->create($invoiceData);
        });
    }

    public function storePayment(PaymentDTO $dto): Payment
    {
        return DB::transaction(function () use ($dto) {

            $invoice = $this->invoiceRepo->findById($dto->invoice_id);

            if (!$invoice) {
                throw new ModelNotFoundException("Invoice not found with ID: {$dto->invoice_id}");
            }

            $existingPayments = $this->paymentRepo->getByInvoiceId($dto->invoice_id);

            $totalPaid = $existingPayments->sum('amount');

            $remainingBalance = $invoice->total - $totalPaid;

            if ($dto->amount > $remainingBalance) {
                throw new InvalidArgumentException("Payment amount exceeds remaining invoice balance");
            }

            $newTotalPaid = $totalPaid + $dto->amount;

            $invoiceUpdateData = [];

            if ($newTotalPaid >= $invoice->total) {
                $invoiceUpdateData['status'] = InvoiceStatusEnum::PAID;
                $invoiceUpdateData['paid_at'] = now();
            } elseif ($newTotalPaid > 0) {
                $invoiceUpdateData['status'] = InvoiceStatusEnum::PARTIALLY_PAID;
            }

            // Create payment
            $paymentData = [
                'invoice_id' => $dto->invoice_id,
                'amount' => $dto->amount,
                'payment_method' => $dto->payment_method,
                'reference_number' => $dto->reference_number,
                'paid_at' => now(),
            ];

            $payment = $this->paymentRepo->create($paymentData);

            if (!empty($invoiceUpdateData)) {
                $this->invoiceRepo->update($invoice->id, $invoiceUpdateData);
            }

            return $payment;
        });

    }//end of storePayment

    public function getInvoicesByContract(int $contractId, array $filters = []): Collection
    {
        $query = Invoice::query()
            ->where('contract_id', $contractId)
            ->with(['contract']);

        if (isset($filters['status']) && $filters['status']) {
            $query->whenStatus($filters['status']);
        }

        if (isset($filters['from_date']) && $filters['from_date']) {
            $query->whereDate('due_date', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date']) && $filters['to_date']) {
            $query->whereDate('due_date', '<=', $filters['to_date']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getContractSummary(Contract $contract): array
    {
        $invoices = $this->invoiceRepo->getByContractId($contract->id);

        $totalInvoiced = $invoices->sum('total');

        $totalPaid = 0;

        foreach ($invoices as $invoice) {
            $payments = $this->paymentRepo->getByInvoiceId($invoice->id);
            $totalPaid += $payments->sum('amount');
        }

        $outstandingBalance = $totalInvoiced - $totalPaid;

        return [
            'contract_id' => $contract->id,
            'total_invoiced' => round($totalInvoiced, 2),
            'total_paid' => round($totalPaid, 2),
            'outstanding_balance' => round($outstandingBalance, 2),
        ];

    }//end of getContractSummary

    private function generateInvoiceNumber(int $tenantId): string
    {
        $prefix = 'INV';
        $yearMonth = now()->format('Ym'); // e.g., "202602"

        $lastInvoice = Invoice::query()
            ->whereHas('contract', function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastInvoice) {

            $lastNumber = (int)substr($lastInvoice->invoice_number, -4);

            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        } else {
            $nextNumber = '0001';
        }

        return $prefix . '-' . $tenantId . '-' . $yearMonth . '-' . $nextNumber;

    }//end of generateInvoiceNumber

}//end of service
