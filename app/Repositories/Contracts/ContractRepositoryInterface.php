<?php

namespace App\Repositories\Contracts;

use App\Enums\ContractStatusEnum;
use App\Models\Contract;
use Illuminate\Support\Collection;

interface ContractRepositoryInterface
{
    public function findById(int $id): ?Contract;

    public function create(array $data): Contract;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function getByTenantId(int $tenantId): Collection;

    public function getByStatus(ContractStatusEnum $status): Collection;

    public function getAll(): Collection;
}
