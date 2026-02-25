<?php

namespace App\Repositories\Eloquent;

use App\Enums\ContractStatusEnum;
use App\Models\Contract;
use App\Repositories\Contracts\ContractRepositoryInterface;
use Illuminate\Support\Collection;

class ContractRepository implements ContractRepositoryInterface
{
    public function __construct(
        private Contract $model
    ) {
    }

    public function findById(int $id): ?Contract
    {
        return $this->model->find($id);
    }

    public function create(array $data): Contract
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $contract = $this->findById($id);

        if (!$contract) {
            return false;
        }

        return $contract->update($data);
    }

    public function delete(int $id): bool
    {
        $contract = $this->findById($id);

        if (!$contract) {
            return false;
        }

        return $contract->delete();
    }

    public function getByTenantId(int $tenantId): Collection
    {
        return $this->model->whenTenantId($tenantId)->get();
    }

    public function getByStatus(ContractStatusEnum $status): Collection
    {
        return $this->model->whenStatus($status)->get();
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }
    
}//end of class
