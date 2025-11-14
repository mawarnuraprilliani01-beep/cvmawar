<?php

namespace App\Models;

use CodeIgniter\Model;

class PortofolioModel extends Model
{
    protected $table      = 'portofolio';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'biodata_id','judul','deskripsi','url','gambar_path','tanggal','tag'
    ];
}
