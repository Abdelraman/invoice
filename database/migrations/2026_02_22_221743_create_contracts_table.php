<?php

use App\Enums\ContractStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('unit_name');
            $table->string('customer_name');
            $table->decimal('rent_amount', 10, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', [
                ContractStatusEnum::DRAFT->value,
                ContractStatusEnum::ACTIVE->value,
                ContractStatusEnum::EXPIRED->value,
                ContractStatusEnum::TERMINATED->value,
            ])->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
