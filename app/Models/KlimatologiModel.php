<?php

namespace App\Models;

use CodeIgniter\Model;

class KlimatologiModel extends Model
{
    protected $table = 'klimatologi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'stasiun',
        'tanggal',
        'suhu',
        'evaporasi',
        'curah_hujan',
        'kelembapan'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = null; // ⬅️ penting
}
