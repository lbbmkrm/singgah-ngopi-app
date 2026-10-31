<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    protected $fillable = ['invoice_number', 'total_amount', 'paid_amount', 'change_amount', 'transaction_date'];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
