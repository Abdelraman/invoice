<?php

namespace App\Models;

use App\Enums\InvoiceStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contract_id', 'invoice_number', 'subtotal', 'tax_amount', 'total', 'status', 'due_date', 'paid_at'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'status' => InvoiceStatusEnum::class,
    ];

    //attr

    //scope
    public function scopeWhenContractId($query, $contractId)
    {
        return $query->when($contractId, function ($q) use ($contractId) {

            return $q->where('contract_id', $contractId);

        });

    }// end of scopeWhenContractId

    public function scopeWhenStatus($query, $status)
    {
        return $query->when($status, function ($q) use ($status) {

            return $q->where('status', $status);

        });

    }// end of scopeWhenStatus

    //rel
    public function contract()
    {
        return $this->belongsTo(Contract::class);

    }// end of contract

    public function payments()
    {
        return $this->hasMany(Payment::class);

    }// end of payments

    //fun

}//end of model
