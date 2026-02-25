<?php

namespace App\Repositories\Contracts;

use App\Enums\InvoiceStatusEnum;
use App\Models\Invoice;
use Illuminate\Support\Collection;

interface InvoiceRepositoryInterface
{
    public function findById(int $id): ?Invoice;

    public function create(array $data): Invoice;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function getByContractId(int $contractId): Collection;

    public function getByStatus(InvoiceStatusEnum $status): Collection;

    public function getAll(): Collection;
}
