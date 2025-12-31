<?php

namespace App\Models;

use CodeIgniter\Model;

class DebitModel extends Model
{
    protected $table = 'debit';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tanggal',
        'lokasi',
        'inflow',
        'outflow'
    ];

    protected $useTimestamps = true;
}
