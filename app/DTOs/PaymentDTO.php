<?php

namespace App\DTOs;

use App\Http\Requests\Admin\PaymentRequest;
use App\Http\Requests\Api\CreatePaymentRequest;

class PaymentDTO
{
    public function __construct(
        public readonly int $invoice_id,
        public readonly float $amount,
        public readonly string $payment_method,
        public readonly ?string $reference_number,
    ) {
    }

    public static function fromRequest(PaymentRequest $request): self
    {
        $validated = $request->validated();
        
        return new self(
            invoice_id: $validated['invoice_id'],
            amount: $validated['amount'],
            payment_method: $validated['payment_method'],
            reference_number: $validated['reference_number'] ?? null,
        );
    }

    public static function fromApiRequest(CreatePaymentRequest $request, int $invoiceId): self
    {
        $validated = $request->validated();
        
        return new self(
            invoice_id: $invoiceId,
            amount: $validated['amount'],
            payment_method: $validated['payment_method'],
            reference_number: $validated['reference_number'] ?? null,
        );
    }
}
