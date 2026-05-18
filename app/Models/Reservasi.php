<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pasien;
use App\Models\Dokter;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'tb_reservasi';

    protected $primaryKey = 'id_reservasi';

    protected $fillable = [
        'id_pasien',
        'id_dokter',
        'tanggal_reservasi',
        'jam_reservasi',
        'keluhan',
        'status_reservasi'
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }
    public function dokter()
{
    return $this->belongsTo(Dokter::class, 'id_dokter');
}
}