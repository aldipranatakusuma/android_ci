<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Debit extends ResourceController
{
    protected $modelName = 'App\Models\DebitModel';
    protected $format    = 'json';


    // ================= GET =================
    public function index()
    {
        $data = $this->model
                ->orderBy('tanggal', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll();

        return $this->respond([
            'status' => true,
            'data'   => $data
        ]);
    }


    // ================= POST =================
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->respond([
                'status'  => false,
                'message' => 'Data kosong'
            ]);
        }

        $this->model->insert($data);

        return $this->respond([
            'status'  => true,
            'message' => 'Data berhasil disimpan'
        ]);
    }


    // ================= UPDATE =================
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$id) {
            return $this->respond([
                'status'  => false,
                'message' => 'ID tidak ditemukan'
            ]);
        }

        $this->model->update($id, $data);

        return $this->respond([
            'status'  => true,
            'message' => 'Data berhasil diupdate'
        ]);
    }


    // ================= DELETE =================
    public function delete($id = null)
    {
        if (!$id) {
            return $this->respond([
                'status'  => false,
                'message' => 'ID tidak ditemukan'
            ]);
        }

        $this->model->delete($id);

        return $this->respond([
            'status'  => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
