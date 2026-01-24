<?php

namespace App\Controllers;

use App\Models\CurahHujanModel;
use CodeIgniter\RESTful\ResourceController;

class CurahHujan extends ResourceController
{
    protected $modelName = CurahHujanModel::class;
    protected $format    = 'json';

    // ================= READ ALL =================
    public function index()
    {
        $data = $this->model
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        return $this->respond([
            'status' => true,
            'data'   => $data
        ]);
    }

    // ================= READ ONE =================
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data tidak ditemukan');
        }

        return $this->respond([
            'status' => true,
            'data'   => $data
        ]);
    }

    // ================= CREATE =================
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (
            empty($data['tanggal']) ||
            empty($data['nama_stasiun']) ||
            !isset($data['curah_hujan_mm'])
        ) {
            return $this->failValidationErrors('Field tidak lengkap');
        }

        $this->model->insert([
            'tanggal'          => $data['tanggal'],
            'nama_stasiun'     => $data['nama_stasiun'],
            'curah_hujan_mm'   => $data['curah_hujan_mm']
        ]);

        return $this->respondCreated([
            'status'  => true,
            'message' => 'Data berhasil disimpan'
        ]);
    }

    // ================= UPDATE =================
    public function update($id = null)
    {
        if (!$id) {
            return $this->fail('ID wajib');
        }

        $data = $this->request->getJSON(true);
        if (!$data) {
            return $this->fail('Body kosong');
        }

        if (!$this->model->find($id)) {
            return $this->failNotFound('Data tidak ditemukan');
        }

        $updateData = array_intersect_key($data, array_flip([
            'tanggal',
            'nama_stasiun',
            'curah_hujan_mm'
        ]));

        if (empty($updateData)) {
            return $this->fail('Tidak ada data untuk diupdate');
        }

        $this->model->update($id, $updateData);

        return $this->respond([
            'status' => true,
            'message' => 'Data berhasil diperbarui'
        ]);
    }


    // ================= DELETE =================
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Data tidak ditemukan');
        }

        $this->model->delete($id);

        return $this->respond([
            'status'  => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
