<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    use HasFactory;

    protected $table = 'matakuliah';

    protected $fillable = [
        'kode_matakuliah',
        'nama_matakuliah',
        'sks' 
    ];

    /**
     * Jadwals for this matakuliah (could be multiple)
     */
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'id_matakuliah');
    }
} 
