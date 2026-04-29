<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class klasifikasi extends Model
{
    use HasFactory;
    protected $table = 'klasifikasis';
    protected $guarded = ['id'];
    protected $primarykey = 'klasifikasi_id';
    public $timestamps = false;
}
