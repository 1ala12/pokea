@extends('layouts.app')

@section('title', $selectedType ? 'Tipo: ' . ucfirst($selectedType['name']) : 'Tipos Pokémon')

@section('content')

{{-- ================================
     VISTA DE LISTA DE TIPOS
================================= --}}
@if(!$selectedType)

<h1 class="text-4xl font-bold mb-6 text-black">Tipos Pokémon</h1>

<p class="text-gray-600 mb-6">Explora todos los tipos de Pokémon y descubre sus fortalezas y debilidades.</p>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
    @foreach($types as $t)
    <a href="{{ route('types.show', $t['name']) }}" 
       class="bg-white p-5 rounded-xl shadow-lg text-center hover:scale-105 hover:shadow-2xl transition-all duration-300 cursor-pointer border-2 border-gray-200 hover:border-indigo-400">
        
        {{-- Icono del tipo --}}
        @if(file_exists(public_path("types/{$t['name']}.svg")))
            <img src="{{ asset("types/{$t['name']}.svg") }}" 
                 class="mx-auto w-16 h-16 mb-3 drop-shadow-lg"
                 alt="{{ $t['name'] }}">
        @else
            <div class="mx-auto w-16 h-16 mb-3 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center shadow-inner">
                <span class="text-3xl">❓</span>
            </div>
        @endif
        
        {{-- Nombre del tipo --}}
        <h3 class="capitalize font-bold text-lg text-black mb-2">{{ $t['name'] }}</h3>
        
        {{-- Botón --}}
        <span class="inline-block px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-lg text-sm font-medium hover:from-indigo-600 hover:to-purple-600 transition shadow-md">
            Ver Detalles
        </span>
    </a>
    @endforeach
</div>

@else

{{-- ================================
     VISTA DE DETALLE DE UN TIPO
================================= --}}

{{-- Botón volver --}}
<div class="mb-6">
    <a href="{{ route('types.index') }}" 
       class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition font-medium shadow">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Volver a tipos
    </a>
</div>

{{-- Header del tipo --}}
<div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl shadow-2xl p-8 mb-8 text-white">
    <div class="flex items-center gap-6">
        @if(file_exists(public_path("types/{$selectedType['name']}.svg")))
            <img src="{{ asset("types/{$selectedType['name']}.svg") }}" 
                 class="w-24 h-24 drop-shadow-2xl"
                 alt="{{ $selectedType['name'] }}">
        @endif
        <div>
            <h1 class="text-5xl font-extrabold capitalize mb-2">{{ $selectedType['name'] }}</h1>
            <p class="text-indigo-100 text-lg">Descubre las características de este tipo</p>
        </div>
    </div>
</div>

{{-- Relaciones de daño --}}
@if(!empty($selectedType['damage_relations']))
<div class="bg-white rounded-2xl shadow-xl p-8 mb-8 border border-gray-200">
    <h2 class="text-3xl font-bold mb-6 text-black flex items-center gap-3">
        <span class="text-4xl">⚔️</span>
        Tabla de Efectividad
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        {{-- Súper efectivo contra (ataque) --}}
        @if(!empty($selectedType['damage_relations']['double_damage_to']))
        <div class="bg-gradient-to-br from-green-50 to-green-100 p-5 rounded-xl border-2 border-green-300 shadow-lg">
            <h3 class="font-bold text-green-900 mb-3 text-lg flex items-center gap-2">
                <span class="text-2xl">✅</span> Súper efectivo contra
            </h3>
            <p class="text-green-700 text-sm mb-3">Causa el doble de daño a:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($selectedType['damage_relations']['double_damage_to'] as $type)
                    <span class="bg-green-200 text-green-900 px-3 py-2 rounded-full text-sm capitalize font-semibold shadow-sm border border-green-300 flex items-center gap-2">
                        @if(file_exists(public_path("types/{$type['name']}.svg")))
                            <img src="{{ asset("types/{$type['name']}.svg") }}" class="w-4 h-4" alt="{{ $type['name'] }}">
                        @endif
                        {{ $type['name'] }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- Débil contra (defensa) --}}
        @if(!empty($selectedType['damage_relations']['double_damage_from']))
        <div class="bg-gradient-to-br from-red-50 to-red-100 p-5 rounded-xl border-2 border-red-300 shadow-lg">
            <h3 class="font-bold text-red-900 mb-3 text-lg flex items-center gap-2">
                <span class="text-2xl">❌</span> Débil contra
            </h3>
            <p class="text-red-700 text-sm mb-3">Recibe el doble de daño de:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($selectedType['damage_relations']['double_damage_from'] as $type)
                    <span class="bg-red-200 text-red-900 px-3 py-2 rounded-full text-sm capitalize font-semibold shadow-sm border border-red-300 flex items-center gap-2">
                        @if(file_exists(public_path("types/{$type['name']}.svg")))
                            <img src="{{ asset("types/{$type['name']}.svg") }}" class="w-4 h-4" alt="{{ $type['name'] }}">
                        @endif
                        {{ $type['name'] }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- Resistente a (defensa) --}}
        @if(!empty($selectedType['damage_relations']['half_damage_from']))
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-5 rounded-xl border-2 border-blue-300 shadow-lg">
            <h3 class="font-bold text-blue-900 mb-3 text-lg flex items-center gap-2">
                <span class="text-2xl">🛡️</span> Resistente a
            </h3>
            <p class="text-blue-700 text-sm mb-3">Recibe la mitad de daño de:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($selectedType['damage_relations']['half_damage_from'] as $type)
                    <span class="bg-blue-200 text-blue-900 px-3 py-2 rounded-full text-sm capitalize font-semibold shadow-sm border border-blue-300 flex items-center gap-2">
                        @if(file_exists(public_path("types/{$type['name']}.svg")))
                            <img src="{{ asset("types/{$type['name']}.svg") }}" class="w-4 h-4" alt="{{ $type['name'] }}">
                        @endif
                        {{ $type['name'] }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- Inmune a (defensa) --}}
        @if(!empty($selectedType['damage_relations']['no_damage_from']))
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-5 rounded-xl border-2 border-purple-300 shadow-lg">
            <h3 class="font-bold text-purple-900 mb-3 text-lg flex items-center gap-2">
                <span class="text-2xl">🚫</span> Inmune a
            </h3>
            <p class="text-purple-700 text-sm mb-3">No recibe daño de:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($selectedType['damage_relations']['no_damage_from'] as $type)
                    <span class="bg-purple-200 text-purple-900 px-3 py-2 rounded-full text-sm capitalize font-semibold shadow-sm border border-purple-300 flex items-center gap-2">
                        @if(file_exists(public_path("types/{$type['name']}.svg")))
                            <img src="{{ asset("types/{$type['name']}.svg") }}" class="w-4 h-4" alt="{{ $type['name'] }}">
                        @endif
                        {{ $type['name'] }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- Poco efectivo contra (ataque) --}}
        @if(!empty($selectedType['damage_relations']['half_damage_to']))
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-5 rounded-xl border-2 border-yellow-300 shadow-lg">
            <h3 class="font-bold text-yellow-900 mb-3 text-lg flex items-center gap-2">
                <span class="text-2xl">⚠️</span> Poco efectivo contra
            </h3>
            <p class="text-yellow-700 text-sm mb-3">Causa la mitad de daño a:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($selectedType['damage_relations']['half_damage_to'] as $type)
                    <span class="bg-yellow-200 text-yellow-900 px-3 py-2 rounded-full text-sm capitalize font-semibold shadow-sm border border-yellow-300 flex items-center gap-2">
                        @if(file_exists(public_path("types/{$type['name']}.svg")))
                            <img src="{{ asset("types/{$type['name']}.svg") }}" class="w-4 h-4" alt="{{ $type['name'] }}">
                        @endif
                        {{ $type['name'] }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- No afecta a (ataque) --}}
        @if(!empty($selectedType['damage_relations']['no_damage_to']))
        <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-5 rounded-xl border-2 border-gray-300 shadow-lg">
            <h3 class="font-bold text-gray-900 mb-3 text-lg flex items-center gap-2">
                <span class="text-2xl">⭕</span> No afecta a
            </h3>
            <p class="text-gray-700 text-sm mb-3">No causa daño a:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($selectedType['damage_relations']['no_damage_to'] as $type)
                    <span class="bg-gray-200 text-gray-900 px-3 py-2 rounded-full text-sm capitalize font-semibold shadow-sm border border-gray-300 flex items-center gap-2">
                        @if(file_exists(public_path("types/{$type['name']}.svg")))
                            <img src="{{ asset("types/{$type['name']}.svg") }}" class="w-4 h-4" alt="{{ $type['name'] }}">
                        @endif
                        {{ $type['name'] }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif
        
    </div>
</div>
@endif

{{-- Pokémon de este tipo --}}
<div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200">
    <h2 class="text-3xl font-bold mb-6 text-black flex items-center gap-3">
        <span class="text-4xl">⚡</span>
        Pokémon de tipo {{ ucfirst($selectedType['name']) }}
        <span class="text-gray-500 text-xl font-normal ml-2">({{ count($selectedType['pokemons']) }} mostrados)</span>
    </h2>
    
    @if(!empty($selectedType['pokemons']))
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
            @foreach($selectedType['pokemons'] as $p)
            <a href="{{ route('pokemon.show', $p['name']) }}" 
               class="bg-gradient-to-br from-gray-50 to-gray-100 p-4 rounded-xl hover:shadow-2xl transition-all duration-300 hover:scale-110 border-2 border-gray-200 hover:border-indigo-400 group">
                
                <div class="bg-white rounded-lg p-2 mb-3 shadow-inner">
                    <img src="{{ $p['image'] }}" 
                         alt="{{ $p['name'] }}"
                         class="w-full h-24 object-contain group-hover:scale-110 transition-transform duration-300"
                         loading="lazy">
                </div>
                
                <p class="text-center">
                    <span class="text-xs text-gray-500 font-semibold">#{{ str_pad($p['id'], 3, '0', STR_PAD_LEFT) }}</span><br>
                    <span class="capitalize font-bold text-black group-hover:text-indigo-600 transition">{{ $p['name'] }}</span>
                </p>
            </a>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <span class="text-6xl mb-4 block">🔍</span>
            <p class="text-gray-500 text-lg">No hay Pokémon disponibles para este tipo.</p>
        </div>
    @endif
</div>

@endif

@endsection