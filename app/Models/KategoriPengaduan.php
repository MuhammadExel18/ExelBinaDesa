<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPengaduan extends Model
{
    protected $table = 'kategori_pengaduans';
    protected $primaryKey = 'kategori_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'sla_hari',
        'prioritas',
    ];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'kategori_id', 'kategori_id');
    }
}
