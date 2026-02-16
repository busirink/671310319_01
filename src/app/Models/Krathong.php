<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Krathong extends Model
{
    //
    use SoftDeletes;
    protected $table = 'krathongs';
    protected $guarded = [];
}

