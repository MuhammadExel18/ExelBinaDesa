<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianLayanan extends Model
{
    protected $table = 'penilaian_layanans';
    protected $primaryKey = 'penilaian_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'pengaduan_id',
        'rating',
        'komentar',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id', 'pengaduan_id');
    }
}
