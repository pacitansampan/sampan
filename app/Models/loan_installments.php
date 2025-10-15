<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class loan_installments extends Model
{
    protected $fillable = [
        'loan_id',
        'installment_number',
        'amount',
        'due_date',
        'paid_date',
        'status',
        'kwitansi_pembayaran',
        'bukti_transfer',
        'score'
    ];

    protected $dates = [
        'due_date',
        'paid_date',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
