<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class surat extends Model
{
    use HasFactory;
    protected $table = 'surats';
    protected $guarded = ['id'];
    protected $primarykey = 'id';
    public function jenis(){
        return $this->belongsTo(jenis::class, 'jenis_id', 'id');
    }
    public function klasifikasi(){
        return $this->belongsTo(klasifikasi::class, 'klasifikasi_id', 'id');
    }
}
