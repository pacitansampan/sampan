<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iuran extends Model
{
    protected $fillable = ['user_id', 'uid', 'tahun', 'bulan', 'status_pembayaran', 'approve_payment', 'jatuh_tempo', 'jumlah', 'bukti_pembayaran'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
