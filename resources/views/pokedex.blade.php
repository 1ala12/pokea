@extends('layouts.app')

@section('title','Pokedex')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-4xl font-bold">Pokedex (1 - 151)</h1>
    <div class="text-sm text-gray-600">Página {{ $meta['page'] }} de {{ $meta['last_page'] }}</div>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
    @foreach($items as $p)
        <a href="{{ route('pokemon.show', $p['name']) }}" class="bg-white p-4 rounded-xl shadow hover:scale-105 transition flex flex-col items-center">
            <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="w-28 h-28 object-contain">
            <div class="mt-3 text-center">
                <div class="text-sm text-gray-500">#{{ $p['id'] }}</div>
                <div class="text-lg font-semibold capitalize">{{ $p['name'] }}</div>
            </div>
        </a>
    @endforeach
</div>

<!-- pagination simple -->
<div class="mt-8 flex justify-center items-center space-x-2">
    @if($meta['page'] > 1)
        <a href="{{ route('pokedex', ['page'=>$meta['page']-1,'per_page'=>$meta['per_page']]) }}" class="px-3 py-2 bg-white rounded shadow">Anterior</a>
    @endif
    @if($meta['page'] < $meta['last_page'])
        <a href="{{ route('pokedex', ['page'=>$meta['page']+1,'per_page'=>$meta['per_page']]) }}" class="px-3 py-2 bg-white rounded shadow">Siguiente</a>
    @endif
</div>
@endsection
