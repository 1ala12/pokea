@extends('layouts.app')

@section('title', 'Pokemon - ' . ($pokemon['name'] ?? ''))

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">
    <div class="flex flex-col md:flex-row gap-8 items-center">
        <div class="w-full md:w-1/3 text-center">
            <img src="{{ $pokemon['image'] }}" class="mx-auto w-48 h-48 object-contain">
            <h2 class="text-3xl font-bold mt-4 capitalize">{{ $pokemon['name'] }}</h2>
            <div class="text-gray-500 mt-1">#{{ $pokemon['id'] }}</div>
        </div>

        <div class="w-full md:w-2/3">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div><strong>Altura</strong><div>{{ $pokemon['height'] }} m</div></div>
                <div><strong>Peso</strong><div>{{ $pokemon['weight'] }} kg</div></div>
            </div>

            <div class="mb-4">
                <strong>Tipos:</strong>
                <div class="flex gap-2 mt-2">
                    @foreach($pokemon['types'] as $t)
                        <span class="px-3 py-1 bg-gray-100 rounded capitalize">{{ $t }}</span>
                    @endforeach
                </div>
            </div>

            <div>
                <strong>Estadísticas</strong>
                <div class="mt-3 space-y-3">
                    @foreach($pokemon['stats'] as $s)
                        <div>
                            <div class="flex justify-between"><span class="capitalize">{{ $s['name'] }}</span><span>{{ $s['value'] }}</span></div>
                            <div class="w-full bg-gray-200 h-2 rounded mt-1">
                                <div class="h-2 bg-indigo-600" style="width: {{ min(100, $s['value']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('pokedex') }}" class="px-4 py-2 bg-gray-100 rounded">← Volver</a>
    </div>
</div>
@endsection
