<?php

namespace App\Controllers;

use App\Models\TmaModel;
use CodeIgniter\RESTful\ResourceController;

class Tma extends ResourceController
{
    protected $model;
    protected $format = 'json';

    public function __construct()
    {
        $this->model = new TmaModel();
    }

    /**
     * GET /api/tma
     */
    public function index()
    {
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $this->model->findAll()
        ]);
    }

    /**
     * POST /api/tma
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
            'message' => 'Data TMA berhasil disimpan'
        ])->setStatusCode(201);
    }
}
