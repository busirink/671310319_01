<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KrathongPost extends Model
{
    //
    use SoftDeletes;
    protected $table = 'krathong_posts';
    protected $guarded = [];

    public function krathong(){
        return $this->belongsTo(Krathong::class,'krathong_id','id');
    }
}
