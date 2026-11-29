<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Berita;
use App\Models\Masyarakat;
use App\Models\ModelUser;

class KomentarBerita extends Model
{
    protected $table = 'komentar_berita';

    protected $fillable = [
        'berita_id',
        'masyarakat_id',
        'isi_komentar',
        'tanggapan',
        'dibalas_oleh',
    ];

    // Relasi ke berita
    public function berita()
    {
        return $this->belongsTo(Berita::class, 'berita_id');
    }

    // Relasi ke masyarakat yang berkomentar
    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id');
    }

    // Relasi ke admin/petugas yang login
    // jika nantinya digunakan untuk menyimpan pemberi tanggapan
    public function user()
    {
        return $this->belongsTo(ModelUser::class, 'user_id');
    }
}
