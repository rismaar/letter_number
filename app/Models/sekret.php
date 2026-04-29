<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sekret extends Model
{
    use HasFactory;
    protected $table = 'sekrets';
    protected $guarded = ['nomor'];
    protected $primarykey = 'id';
    protected $fillable = ['klasifikasi','tanggal','peminta','ttd','nomor'];
    public $timestamps = false;

    public function klasi()
    {
        return $this->hasOne(klasifikasi::class, 'klasifikasi', 'klasifikasi_id');
    }

    public function tanda()
    {
        return $this->hasOne(tdsekret::class, 'ttd', 'id');
    }
}
