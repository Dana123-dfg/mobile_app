<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class DessertController extends Controller
{
    public function store(Request $request)
    {
        // Capture all incoming request data
        $data = $request->all();

        // Use the DB facade to insert data
        DB::table('desserts')->insert([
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
        $desserts = DB::table('desserts')->get();
        return response()->json($desserts);
    }

    public function update($id, Request $request)
    {
        $data = $request->all();
        
        DB::table('desserts')->where('id', $id)->update([
            'name'        => $data['name'],
            'description' => $data['description'],
            'image'       => $data['image'] ?? null, 
            'duration'    => $data['duration'],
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
        DB::table('desserts')->where('id', $id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data deleted successfully'
        ]);
    }
}
