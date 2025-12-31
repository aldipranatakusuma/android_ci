<?php

namespace App\Controllers;

use App\Models\CurahHujanModel;
use CodeIgniter\RESTful\ResourceController;

class CurahHujan extends ResourceController
{
    protected $model;
    protected $format = 'json';

    public function __construct()
    {
        $this->model = new CurahHujanModel();
    }

    /**
     * GET /cek  atau  GET /api/curah-hujan
     */
    public function index()
    {
        $data = $this->model->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    /**
     * POST /api/curah-hujan
     */
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data kosong'
            ])->setStatusCode(400);
        }

        $this->model->insert($data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Data curah hujan berhasil disimpan'
        ])->setStatusCode(201);
    }
}
