<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Courses extends Model
{

    protected $connection = "mongodb";

    protected $collection = "courses";
    protected $fillable = [
        'name',
        'slug',
        'status'
    ];
}
