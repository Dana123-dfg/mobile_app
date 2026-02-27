<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class DrinkController extends Controller
{
     public function store(Request $request)
    {
        // Capture all incoming request data
        $data = $request->all();

        // Use the DB facade to insert data
        DB::table('drinks')->insert([
            'name'        => $data['name'],
            'description' => $data['description'],
            'image'       => $data['image'] ?? null, 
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
        $drinks = DB::table('drinks')->get();
        return response()->json($drinks);
    }

    public function update($id, Request $request)
    {
        $data = $request->all();
        
        DB::table('drinks')->where('id', $id)->update([
            'name'        => $data['name'],
            'description' => $data['description'],
            'image'       => $data['image'] ?? null, 
            'price'       => $data['price'],
            'updated_at'  => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data updated successfully',
            'data' => $data
        ]);
    }

    public function destroy($id)
    {
        DB::table('drinks')->where('id', $id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data deleted successfully'
        ]);
    }
}
