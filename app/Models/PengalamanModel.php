<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table      = 'pengalaman';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'biodata_id','tipe','judul','organisasi_perusahaan','lokasi',
        'tanggal_mulai','tanggal_selesai','posisi','deskripsi'
    ];
}
