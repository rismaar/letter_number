<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class jenis extends Model
{
    use HasFactory;
    protected $table = 'jenis';
    protected $guarded = ['id'];
    protected $primarykey = 'jenis_id';
    protected $string = 'jenis';
    public $timestamps = false;
}
