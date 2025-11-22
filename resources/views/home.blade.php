@extends('layouts.app')

@section('title','Inicio')

@section('content')

<section class="relative overflow-hidden rounded-2xl mb-12 shadow-2xl">
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 opacity-90"></div>
    
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative z-10 text-white py-20 px-8 md:py-28 md:px-16">
        <div class="max-w-4xl mx-auto text-center">
            <div class="mb-6 animate-fade-in-down">
                <h1 class="text-6xl md:text-7xl font-extrabold mb-2 drop-shadow-2xl">
                    🔴 ApiPoke ⚪
                </h1>
                <div class="h-1 w-32 bg-yellow-400 mx-auto rounded-full shadow-lg"></div>
            </div>
            
            <p class="text-xl md:text-2xl mb-8 text-white/90 font-medium leading-relaxed drop-shadow-lg">
                Tu catálogo visual profesional de Pokémon.<br>
                Explora, descubre y aprende sobre todas las especies.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('pokedex') }}" 
                   class="bg-yellow-400 hover:bg-yellow-500 text-black px-8 py-4 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 flex items-center gap-2">
                    <span></span> Ir a la Pokédex
                </a>
                <a href="{{ route('types.index') }}" 
                   class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-8 py-4 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 border-2 border-white/30 flex items-center gap-2">
                    <span></span> Ver Tipos
                </a>
            </div>
            
    
            <div class="mt-12 grid grid-cols-3 gap-6 max-w-2xl mx-auto">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                    <p class="text-3xl font-bold text-yellow-300">100+</p>
                    <p class="text-sm text-white/80">Pokémon</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                    <p class="text-3xl font-bold text-yellow-300">18</p>
                    <p class="text-sm text-white/80">Tipos</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                    <p class="text-3xl font-bold text-yellow-300">30+</p>
                    <p class="text-sm text-white/80">Movimientos</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="mb-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-4xl font-bold text-black flex items-center gap-3">
                <span class="text-5xl">⭐</span>
                Pokémon Destacados
            </h2>
            <p class="text-gray-600 mt-2">Los más populares y poderosos del momento</p>
        </div>
        <a href="{{ route('pokedex') }}" 
           class="hidden md:inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-semibold transition">
            Ver todos
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 mb-12">
    @foreach($featured as $index => $f)
        <a href="{{ route('pokemon.show', $f['name']) }}"
           class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105 border-2 border-gray-200 hover:border-indigo-400 relative overflow-hidden"
           style="animation-delay: {{ $index * 0.1 }}s;">
            
            <div class="absolute top-3 right-3 bg-indigo-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow">
                #{{ $f['id'] ?? $index + 1 }}
            </div>
            
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 to-purple-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <div class="relative z-10 bg-white/50 rounded-xl p-3 mb-4 shadow-inner">
                <img src="{{ $f['image'] }}" 
                     class="mx-auto w-full h-32 object-contain group-hover:scale-110 transition-transform duration-300 drop-shadow-lg" 
                     alt="{{ $f['name'] }}"
                     loading="lazy">
            </div>
            
            <h3 class="relative z-10 text-center text-lg font-bold capitalize text-black group-hover:text-indigo-600 transition-colors">
                {{ $f['name'] }}
            </h3>
            
            @if(isset($f['types']) && !empty($f['types']))
            <div class="relative z-10 flex justify-center gap-1 mt-2">
                @foreach($f['types'] as $type)
                    <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded-full capitalize">
                        {{ $type }}
                    </span>
                @endforeach
            </div>
            @endif
        </a>
    @endforeach
</div>


<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <a href="{{ route('pokedex') }}" 
       class="group bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 text-white/10 text-9xl font-bold transform translate-x-4 -translate-y-4">📖</div>
        <div class="relative z-10">
            <div class="text-5xl mb-4">📖</div>
            <h3 class="text-2xl font-bold mb-2">Pokédex Completa</h3>
            <p class="text-red-100 mb-4">Explora más de 100 especies de Pokémon con información detallada</p>
            <span class="inline-flex items-center gap-2 font-semibold group-hover:gap-3 transition-all">
                Explorar ahora 
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        </div>
    </a>

    <a href="{{ route('types.index') }}" 
       class="group bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 text-white/10 text-9xl font-bold transform translate-x-4 -translate-y-4">⚡</div>
        <div class="relative z-10">
            <div class="text-5xl mb-4">⚡</div>
            <h3 class="text-2xl font-bold mb-2">Tipos Pokémon</h3>
            <p class="text-blue-100 mb-4">Descubre las fortalezas y debilidades de cada tipo elemental</p>
            <span class="inline-flex items-center gap-2 font-semibold group-hover:gap-3 transition-all">
                Ver tipos 
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        </div>
    </a>

    <a href="{{ route('moves.index') }}" 
       class="group bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 text-white/10 text-9xl font-bold transform translate-x-4 -translate-y-4">💥</div>
        <div class="relative z-10">
            <div class="text-5xl mb-4">💥</div>
            <h3 class="text-2xl font-bold mb-2">Movimientos</h3>
            <p class="text-purple-100 mb-4">Consulta el catálogo completo de movimientos y ataques</p>
            <span class="inline-flex items-center gap-2 font-semibold group-hover:gap-3 transition-all">
                Ver movimientos 
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        </div>
    </a>
</div>

<div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-2xl p-8 text-white text-center shadow-xl">
    <h3 class="text-2xl font-bold mb-3">¿Listo para convertirte en un maestro Pokémon?</h3>
    <p class="text-gray-300 mb-6">Explora el mundo Pokémon con las herramientas más completas</p>
    <a href="{{ route('pokedex') }}" 
       class="inline-block bg-yellow-400 hover:bg-yellow-500 text-black px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
        Comenzar Aventura 🚀
    </a>
</div>

@endsection


<style>
@keyframes fade-in-down {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-down {
    animation: fade-in-down 0.8s ease-out;
}
</style>