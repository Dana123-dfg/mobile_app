<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class PopularFoodController extends Controller
{
   public function store(Request $request)
    {
        // Capture all incoming request data
        $data = $request->all();

        // Use the DB facade to insert data
        DB::table('popularfoods')->insert([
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
        $popularfoods = DB::table('popularfoods')->get();
        return response()->json($popularfoods);
    }

    public function update($id, Request $request)
    {
        $data = $request->all();
        
        DB::table('popularfoods')->where('id', $id)->update([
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
        DB::table('popularfoods')->where('id', $id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data deleted successfully'
        ]);
    }
}
