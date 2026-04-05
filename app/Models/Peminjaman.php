<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // 1. PAKSA Laravel pakai nama tabel 'peminjaman' (biar gak nyari peminjamen)
    protected $table = 'peminjaman';

    // 2. Buka gembok agar semua kolom bisa diisi (Mass Assignment)
    protected $guarded = [];

    // 3. Relasi ke tabel Buku (Satu peminjaman punya satu buku)
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // 4. Relasi ke tabel User (Satu peminjaman punya satu user/siswa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}