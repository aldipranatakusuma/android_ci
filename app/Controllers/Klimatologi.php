<?php

namespace App\Controllers;

use App\Models\KlimatologiModel;
use CodeIgniter\RESTful\ResourceController;

class Klimatologi extends ResourceController
{
    protected $model;
    protected $format = 'json';

    public function __construct()
    {
        $this->model = new KlimatologiModel();
    }

    /**
     * GET /api/klimatologi
     */
    public function index()
    {
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $this->model->findAll()
        ]);
    }

    /**
     * POST /api/klimatologi
     */
    public function create()
{
    $data = $this->request->getJSON(true);

    $db = \Config\Database::connect();
    $db->table('klimatologi')->insert([
        'tanggal'     => $data['tanggal'],
        'stasiun'     => $data['stasiun'],
        'suhu'        => $data['suhu'],
        'evaporasi'   => $data['evaporasi'],
        'curah_hujan' => $data['curah_hujan'],
        'kelembapan'  => $data['kelembapan'],
    ]);

    return $this->response->setJSON([
        'status' => 'success'
    ]);
}
}
