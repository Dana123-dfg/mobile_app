<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// YOU MUST ADD THIS LINE BELOW:
use Illuminate\Support\Facades\DB; 

class FoodController extends Controller
{
    public function store(Request $request)
    {
        // Capture all incoming request data
        $data = $request->all();

        // Use the DB facade to insert data
        DB::table('foods')->insert([
            'name'        => $data['name'],
            'description' => $data['description'],
            'image'       => $data['image'] ?? null, 
            'duration'    => $data['duration'],
            'price'       => $data['price'],
            'created_at'  => now(), 
            'updated_at'  => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data inserted successfully',
            'data' => $data
        ]);
    }

    public function index(){
        $foods = DB::table('foods')->get();
        return response()->json($foods);
    }
}