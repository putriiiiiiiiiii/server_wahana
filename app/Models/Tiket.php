<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'tiket';
    
    protected $fillable = [
        'id_pengunjung',
        'id_wahana',
        'tipe',
        'total_bayar',
    ];

    public function pengunjung()
    {
        return $this->belongsTo(Pengunjung::class, 'id_pengunjung');
    }

    public function wahana()
    {
        return $this->belongsTo(Wahana::class, 'id_wahana');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_tiket');
    }
}
