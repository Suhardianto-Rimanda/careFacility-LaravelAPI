<?php

namespace App\Http\Controllers\API;

use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = Location::all();
        return response()->json(['data' => $locations]);
    }

    /**
     * Store a newly created resource in storage.
     * Hanya Admin yang bisa menambah lokasi.
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'Admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name_location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $location = Location::create($request->all());
        return response()->json(['message' => 'Location created successfully', 'data' => $location], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Location $location)
    {
        return response()->json(['data' => $location]);
    }

    /**
     * Update the specified resource in storage.
     * Hanya Admin yang bisa mengubah lokasi.
     */
    public function update(Request $request, Location $location)
    {
        if (Auth::user()->role !== 'Admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'name_location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $location->update($request->all());
        return response()->json(['message' => 'Location updated successfully', 'data' => $location]);
    }

    /**
     * Remove the specified resource from storage.
     * Hanya Admin yang bisa menghapus lokasi.
     */
    public function destroy(Location $location)
    {
        if (Auth::user()->role !== 'Admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $location->delete();
        return response()->json(['message' => 'Location deleted successfully']);
    }
}
