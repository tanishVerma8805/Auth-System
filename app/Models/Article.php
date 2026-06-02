<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;
    protected $primary_key = 'id';

    protected $fillable = [
        'title' , 'author' , 'text'
    ];
}
