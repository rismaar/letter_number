<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tdpapu extends Model
{
    use HasFactory;
    protected $table = 'ttdpapu';
    protected $guarded = ['id'];
    protected $primarykey = 'ttd_id';
    protected $string = 'ttd';
    public $timestamps = false;
}
