<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wahana extends Model
{
    protected $table = 'wahana';
    
    protected $fillable = [
        'nama',
        'kapasitas',
        'harga',
    ];

    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'id_wahana');
    }
}
