@extends('layouts.app')

@section('title', 'Bayas Pokémon')

@section('content')
<div class="max-w-7xl mx-auto px-6 text-white">

    <h1 class="text-5xl font-extrabold mb-10 text-center text-purple-300 drop-shadow">
        🍇 Bayas Pokémon
    </h1>

    <div id="berries-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8"></div>

    <!-- Modal -->
    <div id="berry-modal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
        <div class="bg-slate-800 p-6 rounded-2xl w-11/12 md:w-2/3 relative border border-purple-500/40 shadow-2xl animate-fade">
            
            <button onclick="closeBerryModal()" 
                    class="absolute top-3 right-3 text-red-400 hover:text-red-200 text-xl">
                ✕
            </button>

            <div id="berry-content"></div>
        </div>
    </div>
</div>

<script>
async function loadBerries() {
    const res = await fetch('https://pokeapi.co/api/v2/berry?limit=64');
    const data = await res.json();
    const grid = document.getElementById('berries-grid');

    grid.innerHTML = "";

    for (const berry of data.results) {
        const name = berry.name;
        const img = `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/items/${name}-berry.png`;

        grid.innerHTML += `
            <div onclick="openBerry('${name}')"
                 class="bg-slate-900/60 border border-purple-600/30 p-5 rounded-xl cursor-pointer shadow hover:shadow-purple-600/40 transition hover:scale-105 text-center">

                <img src="${img}" 
                     onerror="this.src='https://archives.bulbagarden.net/media/upload/4/4c/Berry_Sprite.png'"
                     class="mx-auto w-20 h-20 object-contain">

                <div class="mt-3 capitalize text-purple-300 font-semibold">${name}</div>
            </div>
        `;
    }
}

async function openBerry(name) {
    const res = await fetch(`/api/berry/${name}`);
    const d = await res.json();

    if (d.error) {
        alert("Error cargando información");
        return;
    }

    const img = `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/items/${name}-berry.png`;

    document.getElementById('berry-content').innerHTML = `
        <div class="text-center">
            <img src="${img}" class="mx-auto w-28 h-28 mb-4">

            <h2 class="text-3xl capitalize font-bold text-purple-300 mb-2">${d.name}</h2>

            <p class="text-gray-300"><strong>Consistencia:</strong> ${d.firmness?.name ?? '—'}</p>
            <p class="text-gray-300"><strong>Tamaño:</strong> ${d.size}</p>
            
            <h3 class="text-xl mt-6 mb-2 text-purple-400">Efectos:</h3>
            <p class="text-gray-200 leading-relaxed">
                ${(d.effect_entries || []).map(e => e.effect).join("<br>") || "No disponible"}
            </p>
        </div>
    `;

    document.getElementById('berry-modal').classList.remove('hidden');
    document.getElementById('berry-modal').classList.add('flex');
}

function closeBerryModal() {
    const modal = document.getElementById('berry-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('DOMContentLoaded', loadBerries);
</script>

<style>
@keyframes fade { 
    from { opacity: 0; transform: scale(0.9); } 
    to { opacity: 1; transform: scale(1); } 
}
.animate-fade { animation: fade .2s ease-out; }
</style>

@endsection
