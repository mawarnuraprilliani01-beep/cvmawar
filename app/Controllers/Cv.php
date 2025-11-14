<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PortofolioModel;

class Cv extends BaseController
{
    public function index()
    {
        $biodataModel     = new BiodataModel();
        $pendidikanModel  = new PendidikanModel();
        $pengalamanModel  = new PengalamanModel();
        $keahlianModel    = new KeahlianModel();
        $portofolioModel  = new PortofolioModel();

        $biodata    = $biodataModel->find(1); // id = 1 di DB kamu
        $pendidikan = $pendidikanModel
                        ->where('biodata_id', 1)
                        ->orderBy('tahun_mulai', 'DESC')
                        ->findAll();
        $pengalaman = $pengalamanModel
                        ->where('biodata_id', 1)
                        ->orderBy('tanggal_mulai', 'DESC')
                        ->findAll();
        $keahlian   = $keahlianModel
                        ->where('biodata_id', 1)
                        ->orderBy('urutan', 'ASC')
                        ->findAll();
        $portofolio = $portofolioModel
                        ->where('biodata_id', 1)
                        ->orderBy('tanggal', 'DESC')
                        ->findAll();

        $data = [
            'biodata'    => $biodata,
            'pendidikan' => $pendidikan,
            'pengalaman' => $pengalaman,
            'keahlian'   => $keahlian,
            'portofolio' => $portofolio,
        ];

        // pakai view welcome_message sebagai halaman CV
        return view('welcome_message', $data);
    }
}
