<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peliharaan extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'jenis',
        'ras',
        'umur',
        'berat',
        'catatan',
        'panjang',
        'tinggi',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
