<?php

namespace App\Repositories\Contracts;

use App\Enums\PaymentMethodEnum;
use App\Models\Payment;
use Illuminate\Support\Collection;

interface PaymentRepositoryInterface
{
    public function findById(int $id): ?Payment;

    public function create(array $data): Payment;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function getByInvoiceId(int $invoiceId): Collection;

    public function getByPaymentMethod(PaymentMethodEnum $paymentMethod): Collection;

    public function getAll(): Collection;
    
}//end of interface
