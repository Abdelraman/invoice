<?php

namespace App\Repositories\Eloquent;

use App\Enums\PaymentMethodEnum;
use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Support\Collection;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function __construct(
        private Payment $model
    ) {
    }

    public function findById(int $id): ?Payment
    {
        return $this->model->find($id);
    }

    public function create(array $data): Payment
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $payment = $this->findById($id);

        if (!$payment) {
            return false;
        }

        return $payment->update($data);
    }

    public function delete(int $id): bool
    {
        $payment = $this->findById($id);

        if (!$payment) {
            return false;
        }

        return $payment->delete();
    }

    public function getByInvoiceId(int $invoiceId): Collection
    {
        return $this->model->whenInvoiceId($invoiceId)->get();
    }

    public function getByPaymentMethod(PaymentMethodEnum $paymentMethod): Collection
    {
        return $this->model->whenPaymentMethod($paymentMethod)->get();
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }
}
