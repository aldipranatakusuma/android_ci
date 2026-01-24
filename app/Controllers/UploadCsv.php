<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CurahHujanModel;

class UploadCsv extends ResourceController
{
    protected $format = 'json';

    public function upload($jenis)
    {
        // ================= CEK FILE =================
        $file = $this->request->getFile('file');

        if (!$file || !$file->isValid()) {
            return $this->respond([
                'status' => false,
                'message' => 'File CSV tidak valid'
            ], 400);
        }

        // ================= CEK JENIS =================
        if ($jenis !== 'curah-hujan') {
            return $this->respond([
                'status' => false,
                'message' => 'Jenis data tidak dikenali'
            ], 400);
        }

        $model = new CurahHujanModel();

        // ================= BACA CSV =================
        $handle = fopen($file->getTempName(), 'r');
        if ($handle === false) {
            return $this->respond([
                'status' => false,
                'message' => 'Gagal membaca file CSV'
            ], 400);
        }

        // ================= VALIDASI HEADER =================
        $header = fgetcsv($handle);

        $headerWajib = ['tanggal', 'nama_stasiun', 'curah_hujan_mm'];

        if ($header !== $headerWajib) {
            return $this->respond([
                'status' => false,
                'message' => 'Format header CSV salah',
                'harus'  => $headerWajib,
                'dikirim'=> $header
            ], 400);
        }

        // ================= VALIDASI ISI =================
        $total = 0;
        $baris = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $baris++;

            $data = array_combine($header, $row);

            // ❌ tanggal kosong / format salah
            if (
                empty($data['tanggal']) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['tanggal'])
            ) {
                return $this->respond([
                    'status' => false,
                    'message' => "Tanggal tidak valid di baris $baris"
                ], 400);
            }

            // ❌ nama stasiun kosong
            if (empty($data['nama_stasiun'])) {
                return $this->respond([
                    'status' => false,
                    'message' => "Nama stasiun kosong di baris $baris"
                ], 400);
            }

            // ❌ curah hujan bukan angka
            if (!is_numeric($data['curah_hujan_mm'])) {
                return $this->respond([
                    'status' => false,
                    'message' => "Curah hujan bukan angka di baris $baris"
                ], 400);
            }

            // ================= INSERT =================
            $model->insert([
                'tanggal'          => $data['tanggal'],
                'nama_stasiun'     => $data['nama_stasiun'],
                'curah_hujan_mm'   => (float)$data['curah_hujan_mm']
            ]);

            $total++;
        }

        fclose($handle);

        return $this->respond([
            'status' => true,
            'message'=> 'CSV berhasil diimport',
            'total'  => $total
        ]);
    }
}
