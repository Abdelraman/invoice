<?php

namespace App\Models;

use App\Enums\PaymentMethodEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_id', 'amount', 'payment_method', 'reference_number', 'paid_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'payment_method' => PaymentMethodEnum::class,
    ];

    //attr

    //scope
    public function scopeWhenInvoiceId($query, $invoiceId)
    {
        return $query->when($invoiceId, function ($q) use ($invoiceId) {

            return $q->where('invoice_id', $invoiceId);

        });

    }// end of scopeWhenInvoiceId

    public function scopeWhenPaymentMethod($query, $paymentMethod)
    {
        return $query->when($paymentMethod, function ($q) use ($paymentMethod) {

            return $q->where('payment_method', $paymentMethod);

        });

    }// end of scopeWhenPaymentMethod

    //rel
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);

    }// end of invoice

    //fun

}//end of model
