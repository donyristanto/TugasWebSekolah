<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuTamu extends Model
{
    protected $table = 'tb_tamu';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'instansi',
        'nomor_telepon',
        'status_pengunjung',
        'alamat',
        'pihak_yg_dituju',
        'tujuan',
        'keterangan',
        'waktu_kunjungan',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kunjungan' => 'datetime',
        ];
    }
}
