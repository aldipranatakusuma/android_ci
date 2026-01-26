<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class UploadCsv extends ResourceController
{
    protected $format = 'json';

    public function upload($jenis)
    {
        $file = $this->request->getFile('file');

        if (!$file || !$file->isValid()) {
            return $this->fail('File CSV tidak valid');
        }

        // ================= PILIH MODEL & HEADER =================
        switch ($jenis) {

            // ================= CURAH HUJAN =================
            case 'curah-hujan':
                $model = new \App\Models\CurahHujanModel();
                $headerWajib = ['tanggal','nama_stasiun','curah_hujan_mm'];

                $mapper = function($row){
                    return [
                        'tanggal' => $row[0],
                        'nama_stasiun' => $row[1],
                        'curah_hujan_mm' => (float)$row[2]
                    ];
                };
                break;


            // ================= TMA =================
            case 'tma':
                $model = new \App\Models\TMAModel();
                $headerWajib = ['tanggal','lokasi','jenis','tinggi_m'];

                $mapper = function($row){
                    return [
                        'tanggal' => $row[0],
                        'lokasi' => $row[1],
                        'jenis' => $row[2],
                        'tinggi_m' => (float)$row[3]
                    ];
                };
                break;


            // ================= DEBIT =================
            case 'debit':
                $model = new \App\Models\DebitModel();
                $headerWajib = ['tanggal','lokasi','inflow','outflow','catatan'];

                $mapper = function($row){
                    return [
                        'tanggal' => $row[0],
                        'lokasi' => $row[1],
                        'inflow' => (float)$row[2],
                        'outflow' => (float)$row[3],
                        'catatan' => $row[4] ?? ''
                    ];
                };
                break;


            // ================= KLIMATOLOGI =================
            case 'klimatologi':
                $model = new \App\Models\KlimatologiModel();
                $headerWajib = ['tanggal','stasiun','suhu','evaporasi','curah_hujan','kelembapan'];

                $mapper = function($row){
                    return [
                        'tanggal' => $row[0],
                        'stasiun' => $row[1],
                        'suhu' => (float)$row[2],
                        'evaporasi' => (float)$row[3],
                        'curah_hujan' => (float)$row[4],
                        'kelembapan' => (int)$row[5]
                    ];
                };
                break;


            default:
                return $this->fail('Jenis data tidak dikenali');
        }


        // ================= BACA CSV =================
        $handle = fopen($file->getTempName(), 'r');
        if (!$handle) return $this->fail('Gagal membaca CSV');

        $header = fgetcsv($handle);

        if ($header !== $headerWajib) {
            return $this->respond([
                'status'=>false,
                'message'=>'Header CSV salah',
                'harus'=>$headerWajib,
                'dikirim'=>$header
            ],400);
        }

        // ================= INSERT BATCH =================
        $dataBatch = [];
        $baris = 1;

        while(($row = fgetcsv($handle)) !== false){
            $baris++;

            if(count($row) < count($headerWajib)){
                return $this->fail("Format salah di baris $baris");
            }

            $dataBatch[] = $mapper($row);
        }

        fclose($handle);

        if(empty($dataBatch)){
            return $this->fail('CSV kosong');
        }

        $model->insertBatch($dataBatch);

        return $this->respond([
            'status'=>true,
            'message'=>'Import berhasil',
            'total'=>count($dataBatch)
        ]);
    }
}
