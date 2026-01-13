<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllFood extends Model
{
    protected $table = '_all_foods';
    // Add this line
    protected $fillable = ['name', 'description', 'image','duration', 'price'];
}
