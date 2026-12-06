<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    use HasFactory;

    protected $table = 'permohonan'; // Sesuaikan jika nama tabel Anda berbeda

    // Tambahkan baris $fillable ini agar kolom bisa diisi melalui Eloquent::create()
    protected $fillable = [
        'masyarakat_id',
        'layanan_id',
        'nomor_permohonan',
        'tanggal_pengajuan',
        'status',
        'keterangan',
    ];

    // Relasi ke tabel layanan (jika ada)
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    // Relasi ke tabel masyarakat (jika ada)
    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id');
    }
}