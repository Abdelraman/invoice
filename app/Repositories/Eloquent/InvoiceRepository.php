<?php

namespace App\Repositories\Eloquent;

use App\Enums\InvoiceStatusEnum;
use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use Illuminate\Support\Collection;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function __construct(
        private Invoice $model
    ) {
    }

    public function findById(int $id): ?Invoice
    {
        return $this->model->find($id);
    }

    public function create(array $data): Invoice
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $invoice = $this->findById($id);

        if (!$invoice) {
            return false;
        }

        return $invoice->update($data);
    }

    public function delete(int $id): bool
    {
        $invoice = $this->findById($id);

        if (!$invoice) {
            return false;
        }

        return $invoice->delete();
    }

    public function getByContractId(int $contractId): Collection
    {
        return $this->model->whenContractId($contractId)->get();
    }

    public function getByStatus(InvoiceStatusEnum $status): Collection
    {
        return $this->model->whenStatus($status)->get();
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }
    
}//end of class
