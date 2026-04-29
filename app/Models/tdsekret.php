<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tdsekret extends Model
{
    use HasFactory;
    protected $table = 'ttdsekret';
    protected $guarded = ['id'];
    protected $primarykey = 'ttd_id';
    protected $string = 'ttd';
    public $timestamps = false;
}
