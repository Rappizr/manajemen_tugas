<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    // Daftarkan semua kolom yang boleh diisi secara massal
    protected $fillable = [
        'user_id', 
        'tugas', 
        'tanggal_mulai', 
        'tanggal_selesai', 
        'status', 
        'bukti_tugas'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}