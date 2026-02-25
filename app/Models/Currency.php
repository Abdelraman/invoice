<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory, Translatable;

    protected $fillable = ['dollar_exchange_rate', 'decimal_places', 'skip_api_fetching'];

    public $translatedAttributes = ['name', 'code'];

    //attr

    //scope

    //rel
    public function countries()
    {
        return $this->hasMany(Country::class);

    }// end of countries

    //fun


}// end of model
