<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class loan extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'description',
        'status',
        'tenor_months',
        'start_date',
        'due_date',
        'final_score',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function installments()
    {
        return $this->hasMany(loan_installments::class);
    }
}
