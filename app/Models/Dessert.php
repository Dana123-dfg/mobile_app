<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
   protected $table = 'desserts';
    // Add this line
    protected $fillable = ['name', 'description', 'image','duration', 'price'];
}
