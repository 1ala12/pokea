<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TypeController extends Controller
{
    private $base = 'https://pokeapi.co/api/v2';

    // Lista todos los tipos
    public function index()
    {
        $types = Cache::remember('types_list', now()->addDay(), function () {
            $res = Http::poke()->get("{$this->base}/type");
            $list = $res->json()['results'] ?? [];
            
            return array_map(fn($t) => [
                'name' => $t['name'],
                'url' => $t['url']
            ], $list);
        });

        return view('types', ['types' => $types, 'selectedType' => null]);
    }

    // Muestra detalle de un tipo específico con sus pokémon
    public function show($type)
    {
        // Obtener lista de tipos para el menú
        $types = Cache::remember('types_list', now()->addDay(), function () {
            $res = Http::poke()->get("{$this->base}/type");
            $list = $res->json()['results'] ?? [];
            
            return array_map(fn($t) => [
                'name' => $t['name'],
                'url' => $t['url']
            ], $list);
        });

        // Obtener datos del tipo seleccionado
        $selectedType = Cache::remember("type_{$type}", now()->addDay(), function () use ($type) {
            $res = Http::poke()->get("{$this->base}/type/{$type}");
            
            if (!$res->ok()) return null;
            
            $json = $res->json();
            $pokemons = [];
            
            foreach (array_slice($json['pokemon'] ?? [], 0, 24) as $p) {
                $url = $p['pokemon']['url'];
                $parts = explode('/', trim($url, '/'));
                $id = (int) end($parts);
                
                $pokemons[] = [
                    'name' => $p['pokemon']['name'],
                    'id' => $id,
                    'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png"
                ];
            }
            
            return [
                'name' => $type,
                'pokemons' => $pokemons,
                'damage_relations' => $json['damage_relations'] ?? []
            ];
        });

        if (!$selectedType) abort(404);

        return view('types', ['types' => $types, 'selectedType' => $selectedType]);
    }
}