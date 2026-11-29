<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Masyarakat extends Authenticatable
{
    use Notifiable;

    protected $table = 'masyarakat';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'alamat',
        'foto',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi masyarakat dengan komentar berita.
     * Satu masyarakat dapat memiliki banyak komentar.
     */
    public function komentar()
    {
        return $this->hasMany(KomentarBerita::class, 'user_id', 'id');
    }
}