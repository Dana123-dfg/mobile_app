<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopularFood extends Model
{
    protected $table = 'popularfoods';
    // Add this line
    protected $fillable = ['name', 'description', 'image','duration', 'price'];
}
