<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Mengizinkan kolom ini diisi data secara otomatis
    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'tanggal_lahir',
        'guru_tpq', 
        'status', 
    ];

    // Relasi balik ke tabel User (Orang Tua)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sppPayments()
    {
        return $this->hasMany(SppPayment::class, 'user_id', 'user_id');
    }
}