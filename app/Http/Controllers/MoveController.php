<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MoveController extends Controller
{
    // Página principal
    public function index()
    {
        // Cache 1 hora para evitar timeouts
        $moves = cache()->remember('moves_list', 3600, function () {
            try {
                $resp = Http::timeout(10)->get('https://pokeapi.co/api/v2/move?limit=300');
                if ($resp->failed()) return [];
                return $resp->json()['results'] ?? [];
            } catch (\Exception $e) {
                return [];
            }
        });

        return view('moves', compact('moves'));
    }

    // API para el modal
    public function api($name)
    {
        try {
            $resp = Http::timeout(10)->get("https://pokeapi.co/api/v2/move/{$name}");

            if ($resp->failed()) {
                return response()->json(['error' => 'Move not found'], 404);
            }

            return $resp->json();

        } catch (\Exception $e) {
            return response()->json(['error' => 'Connection failed'], 500);
        }
    }
}
