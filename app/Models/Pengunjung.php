<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengunjung extends Model
{
    protected $table = 'pengunjung';
    
    protected $fillable = [
        'nama',
        'kontak',
        'email',
    ];

    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'id_pengunjung');
    }
}
