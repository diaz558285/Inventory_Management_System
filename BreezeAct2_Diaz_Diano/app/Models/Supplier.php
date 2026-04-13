<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Stock;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'contact',
        'address'
    ];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}