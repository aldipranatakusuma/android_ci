<?php

namespace App\Models;

use CodeIgniter\Model;

class TmaModel extends Model
{
    protected $table = 'tma';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'jenis',
        'lokasi',
        'tanggal',
        'tinggi_m'
    ];

    protected $useTimestamps = true;
}
