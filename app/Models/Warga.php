<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $table = 'wargas';
    protected $primaryKey = 'warga_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'nik',
        'alamat',
        'no_telepon',
        'email',
        'jenis_kelamin',
        'tanggal_lahir',
    ];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'warga_id', 'warga_id');
    }
}
