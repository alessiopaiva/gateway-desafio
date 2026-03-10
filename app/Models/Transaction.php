<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'client',
        'gateway',
        'external_id',
        'status',
        'amount',
        'card_last_numbers'
    ];

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'transaction_products'
        )->withPivot('quantity');
    }
}