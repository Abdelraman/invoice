<?php

namespace App\Models;

use App\Enums\ContractStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id', 'unit_name', 'customer_name', 'rent_amount', 'start_date', 'end_date', 'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'rent_amount' => 'decimal:2',
        'status' => ContractStatusEnum::class,
    ];

    //attr

    //scope
    public function scopeWhenTenantId($query, $tenantId)
    {
        return $query->when($tenantId, function ($q) use ($tenantId) {

            return $q->where('tenant_id', $tenantId);

        });

    }// end of scopeWhenTenantId

    public function scopeWhenStatus($query, $status)
    {
        return $query->when($status, function ($q) use ($status) {

            return $q->where('status', $status);

        });

    }// end of scopeWhenStatus

    //rel
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);

    }// end of tenant

    public function invoices()
    {
        return $this->hasMany(Invoice::class);

    }// end of invoices

    //fun

}//end of model
