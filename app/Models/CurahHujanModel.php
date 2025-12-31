<?php

namespace App\Models;

use CodeIgniter\Model;

class CurahHujanModel extends Model
{
    protected $table = 'curah_hujan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tanggal',
        'lokasi',
        'curah_hujan_mm'
    ];

    protected $useTimestamps = true;
}
