<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    use HasFactory;

    // Sesuaikan nama tabel jika Laravel tidak otomatis mendeteksi (karena pakai bahasa Indonesia)
    protected $table = 'proyek';

    // Field yang boleh diisi secara massal
    protected $fillable = [
        'user_id',
        'nama_proyek',
        'jenis_proyek',
        'teknologi',
        'deskripsi',
        'status_proyek',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    // Relasi: Satu Proyek dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}