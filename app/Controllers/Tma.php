<?php

namespace App\Controllers;

use App\Models\TmaModel;
use CodeIgniter\RESTful\ResourceController;

class Tma extends ResourceController
{
    protected $modelName = TmaModel::class;
    protected $format = 'json';

    // GET
    public function index()
    {
        return $this->respond([
            'status' => true,
            'data' => $this->model
                ->orderBy('tanggal','DESC')
                ->findAll()
        ]);
    }

    // POST
    public function create()
    {
        $data = $this->request->getJSON(true);

        $this->model->insert($data);

        return $this->respond([
            'status' => true,
            'message' => 'Data berhasil disimpan'
        ]);
    }

    // PUT
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        $this->model->update($id, $data);

        return $this->respond([
            'status' => true,
            'message' => 'Data berhasil diperbarui'
        ]);
    }

    // DELETE
    public function delete($id = null)
    {
        $this->model->delete($id);

        return $this->respond([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
