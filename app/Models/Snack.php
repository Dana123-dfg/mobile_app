<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Snack extends Model
{
    protected $table = 'snacks';
    // Add this line
    protected $fillable = ['name', 'description', 'image','duration', 'price'];
}
