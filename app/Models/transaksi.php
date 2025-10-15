<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $fillable = [
        'keterangan',
        'jenis', 
        'jumlah',
        'tanggal',
        'user_id', 
    ];

    //RELASI KETABLE USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
