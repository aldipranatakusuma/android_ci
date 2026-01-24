<?php

namespace App\Models;

use CodeIgniter\Model;

class CurahHujanModel extends Model
{
    protected $table = 'curah_hujan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tanggal',
        'nama_stasiun',
        'curah_hujan_mm'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
