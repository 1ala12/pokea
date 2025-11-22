<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class BerryController extends Controller
{
    public function index()
    {
        return view('berries'); // ✔ CORRECTO
    }

    // Endpoint API para modal
    public function api($name)
    {
        try {
            $resp = Http::timeout(10)->get("https://pokeapi.co/api/v2/berry/{$name}");
            
            if ($resp->failed()) {
                return response()->json(['error' => 'Berry not found'], 404);
            }

            return $resp->json();
        } 
        catch (\Exception $e) {
            return response()->json(['error' => 'Server timeout'], 500);
        }
    }
}


