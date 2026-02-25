<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyTranslation extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['name', 'code'];

    public function getCodeAttribute($value)
    {
        return strtoupper($value);

    }// end of getCodeAttribute

}// end of model
