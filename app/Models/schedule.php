<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class schedule extends Model
{

    protected $table = 'schedules'; // pastikan ini sesuai nama tabel di database
    protected $fillable = ['user_id', 'program_name', 'broadcast_date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
