<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    private $base = 'https://pokeapi.co/api/v2';

    protected function idFromUrl($url)
    {
        $parts = explode('/', trim($url, '/'));
        return end($parts);
    }

    // normaliza datos que usan las vistas
    protected function flattenDetail(array $p): array
    {
        return [
            'id' => $p['id'] ?? null,
            'name' => $p['name'] ?? null,
            'image' => $p['sprites']['other']['official-artwork']['front_default'] 
                        ?? $p['sprites']['front_default'] 
                        ?? null,
            'height' => isset($p['height']) ? $p['height'] / 10 : null, // m
            'weight' => isset($p['weight']) ? $p['weight'] / 10 : null, // kg
            'types' => array_map(fn($t) => $t['type']['name'], $p['types'] ?? []),
            'moves' => array_map(fn($m) => $m['move']['name'], array_slice($p['moves'] ?? [], 0, 8)),
            'stats' => array_map(fn($s) => ['name'=>$s['stat']['name'],'value'=>$s['base_stat']], $p['stats'] ?? []),
        ];
    }

    public function home()
    {
        $featured = Cache::remember('featured_pokemon', now()->addHours(12), function () {
            // IDs representativos
            $ids = [1,4,7,25,150,133];
            $out = [];
            foreach ($ids as $id) {
                $res = Http::poke()->get("{$this->base}/pokemon/{$id}");
                if ($res->ok()) {
                    $out[] = $this->flattenDetail($res->json());
                }
            }
            return $out;
        });

        return view('home', compact('featured'));
    }

    public function pokedex(Request $request)
    {
        // paginación simple, default 30
        $perPage = (int)$request->query('per_page', 30);
        $page = (int)$request->query('page', 1);

        // cache la lista básica (name + url) 24h
        $all = Cache::remember('pokedex_list_151', now()->addDay(), function () {
            $res = Http::poke()->get("{$this->base}/pokemon?limit=151");
            $list = $res->json()['results'] ?? [];
            $out = [];
            foreach ($list as $item) {
                $id = $this->idFromUrl($item['url']);
                $out[] = [
                    'id' => (int)$id,
                    'name' => $item['name'],
                    'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png",
                    'url' => $item['url'],
                ];
            }
            return $out;
        });

        $total = count($all);
        $lastPage = (int) ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $items = array_slice($all, $offset, $perPage);

        $meta = [
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => $lastPage,
        ];

        return view('pokedex', compact('items','meta'));
    }

    // detalle por nombre (ruta usa name)
    public function show(string $name)
    {
        $key = "pokemon_detail_{$name}";

        $pokemon = Cache::remember($key, now()->addDay(), function () use ($name) {
            $res = Http::poke()->get("{$this->base}/pokemon/{$name}");
            if (!$res->ok()) return null;
            return $this->flattenDetail($res->json());
        });

        if (!$pokemon) {
            abort(404, 'Pokemon no encontrado');
        }

        return view('pokemon_show', ['pokemon' => $pokemon]);
    }
    
}
