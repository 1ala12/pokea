<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PokeApiService
{
    public function getMoves($limit = 200, $offset = 0)
    {
        return Cache::remember("moves_{$limit}_{$offset}", 3600, function () use ($limit, $offset) {
            return Http::timeout(20)->get("https://pokeapi.co/api/v2/move", [
                'limit' => $limit,
                'offset' => $offset
            ])->json();
        });
    }

    public function getMove($id)
    {
        return Cache::remember("move_{$id}", 3600, function () use ($id) {
            return Http::timeout(20)->get("https://pokeapi.co/api/v2/move/{$id}")->json();
        });
    }
}
