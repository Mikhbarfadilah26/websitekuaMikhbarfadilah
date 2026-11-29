<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    protected $table = 'permohonan';

    protected $fillable = [
        'masyarakat_id',
        'layanan_id',
        'nama_pemohon',
        'no_hp',
        'alamat',
        'tanggal_pengajuan',
        'keterangan',
        'status',
        'catatan_admin',
    ];

    /**
     * Relasi ke tabel masyarakat
     */
    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id');
    }

    /**
     * Relasi ke tabel layanan
     */
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }
}
