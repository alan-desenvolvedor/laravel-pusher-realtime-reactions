<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Likes extends Model
{
    protected $table = 'likes';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'curtida',
        'descurtida'
    ];

}
