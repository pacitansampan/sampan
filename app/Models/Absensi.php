<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    /** @use HasFactory<\Database\Factories\AbsensiFactory> */
    use HasFactory;
    protected $fillable = [
        'agenda_id',
        'user_id',
        'waktu_absen',
        'keterangan',
        'latitude',
        'longitude',
        'address',
    ];

    public function agenda()
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
