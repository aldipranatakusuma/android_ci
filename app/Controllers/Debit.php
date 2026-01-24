<?php

namespace App\Controllers;

use App\Models\DebitModel;
use CodeIgniter\RESTful\ResourceController;

class Debit extends ResourceController
{
    protected $model;
    protected $format = 'json';

    public function __construct()
    {
        $this->model = new DebitModel();
    }

    /**
     * GET /api/debit
     */
    public function index()
    {
        return $this->response->setJSON([
            'status' => true,          // ✅ BOOLEAN
            'data'   => $this->model->findAll()
        ]);
    }

    /**
     * POST /api/debit
     */
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->response->setJSON([
                'status'  => false,     // ✅ BOOLEAN
                'message' => 'Data kosong'
            ])->setStatusCode(400);
        }

        $this->model->insert($data);

        return $this->response->setJSON([
            'status'  => true,          // ✅ BOOLEAN
            'message' => 'Data debit berhasil disimpan'
        ])->setStatusCode(201);
    }
}
