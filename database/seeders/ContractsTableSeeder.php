<?php

namespace Database\Seeders;

use App\Enums\ContractStatusEnum;
use App\Models\Contract;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class ContractsTableSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            $this->command->warn('No tenants found. Please run TenantsTableSeeder first.');
            return;
        }

        $contracts = [
            [
                'tenant_id' => 1,
                'unit_name' => 'Unit 101',
                'customer_name' => 'Ahmed Ali',
                'rent_amount' => 5000.00,
                'start_date' => now()->subMonths(6)->format('Y-m-d'),
                'end_date' => now()->addMonths(6)->format('Y-m-d'),
                'status' => ContractStatusEnum::ACTIVE->value,
            ],
            [
                'tenant_id' => 1,
                'unit_name' => 'Unit 102',
                'customer_name' => 'Mohammed Hassan',
                'rent_amount' => 4500.00,
                'start_date' => now()->subMonths(3)->format('Y-m-d'),
                'end_date' => now()->addMonths(9)->format('Y-m-d'),
                'status' => ContractStatusEnum::ACTIVE->value,
            ],
        ];

        foreach ($contracts as $contract) {

            Contract::create($contract);

        }//end of for each

    }//end of run

}//end of seeder
