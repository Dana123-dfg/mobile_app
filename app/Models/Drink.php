<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drink extends Model
{
    protected $table = 'drinks';
    // Add this line
    protected $fillable = ['name', 'description', 'image', 'price'];
}
