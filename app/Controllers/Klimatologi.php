<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Klimatologi extends ResourceController
{
    protected $format = 'json';

    // ================= GET =================
    public function index()
    {
        $db = \Config\Database::connect();
        $data = $db->table('klimatologi')
                   ->orderBy('tanggal', 'DESC')
                   ->get()
                   ->getResultArray();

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
            ], 400);
        }

        $db = \Config\Database::connect();

        $db->table('klimatologi')->insert([
            'tanggal'     => $data['tanggal'],
            'stasiun'     => $data['stasiun'],
            'suhu'        => $data['suhu'],
            'evaporasi'   => $data['evaporasi'],
            'curah_hujan' => $data['curah_hujan'],
            'kelembapan'  => $data['kelembapan'],
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Data klimatologi berhasil disimpan'
        ], 201);
    }

    // ================= PUT (UPDATE) =================
    public function update($id = null)
    {
        if (!$id) {
            return $this->respond([
                'status'  => false,
                'message' => 'ID tidak ditemukan'
            ], 400);
        }

        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->respond([
                'status'  => false,
                'message' => 'Data kosong'
            ], 400);
        }

        $db = \Config\Database::connect();

        $db->table('klimatologi')
           ->where('id', $id)
           ->update([
                'tanggal'     => $data['tanggal'],
                'stasiun'     => $data['stasiun'],
                'suhu'        => $data['suhu'],
                'evaporasi'   => $data['evaporasi'],
                'curah_hujan' => $data['curah_hujan'],
                'kelembapan'  => $data['kelembapan'],
           ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Data klimatologi berhasil diperbarui'
        ]);
    }

    // ================= DELETE =================
    public function delete($id = null)
    {
        if (!$id) {
            return $this->respond([
                'status'  => false,
                'message' => 'ID tidak ditemukan'
            ], 400);
        }

        $db = \Config\Database::connect();
        $db->table('klimatologi')->delete(['id' => $id]);

        return $this->respond([
            'status'  => true,
            'message' => 'Data klimatologi berhasil dihapus'
        ]);
    }
}
