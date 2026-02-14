<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'number_of_payments',
        'first_payment_date',
        'last_payment_date',
        'loan_amount',
    ];

    protected $casts = [
        'first_payment_date' => 'datetime',
        'last_payment_date' => 'datetime',
        'loan_amount' => 'decimal:2',
    ];
}
