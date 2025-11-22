@extends('layouts.app')

@section('title', 'Movimientos Pokémon')

@section('content')

<h1 class="text-4xl font-bold mb-6 text-black">Movimientos</h1>

<!-- Buscador -->
<div class="mb-6">
    <input id="search-move"
           type="text"
           placeholder="Buscar movimiento..."
           class="w-full p-3 rounded-lg bg-gray-200 text-black border border-gray-500">
</div>

<!-- Grid -->
<div id="moves-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($moves as $m)
    <div class="bg-white p-4 rounded-xl shadow cursor-pointer hover:scale-105 transition border border-gray-300"
         onclick="openMove('{{ $m['name'] }}')">

        <div class="text-center">
            <h3 class="capitalize text-lg font-semibold text-black">{{ $m['name'] }}</h3>
        </div>
    </div>
    @endforeach
</div>


<!-- =======================================================
🔥 MODAL MEJORADO Y OPTIMIZADO
=============================================================== -->
<div id="move-modal"
     class="fixed inset-0 hidden items-center justify-center z-50 bg-black/90 backdrop-blur-sm p-4"
     onclick="closeModalOnOverlay(event)">

    <!-- Caja del modal - Tamaño controlado -->
    <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl w-full max-w-2xl shadow-2xl border-2 border-gray-600 
                animate__animated animate__fadeInDown overflow-hidden flex flex-col"
         style="max-height: 90vh;"
         onclick="event.stopPropagation()">

        <!-- Header fijo con botón cerrar -->
        <div class="bg-gray-900/95 border-b border-gray-700 px-6 py-4 flex justify-between items-center flex-shrink-0">
            <h2 class="text-xl md:text-2xl font-bold text-white">Detalles del Movimiento</h2>
            <button onclick="closeMoveModal()"
                    class="bg-red-600 hover:bg-red-700 text-white rounded-full w-9 h-9 flex items-center justify-center shadow-lg transition-all hover:scale-110 font-bold text-lg flex-shrink-0">
                ✕
            </button>
        </div>

        <!-- Contenido con scroll -->
        <div id="move-content" class="overflow-y-auto px-6 py-6 scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-gray-800 flex-1">
            <!-- El contenido se carga dinámicamente aquí -->
        </div>
    </div>
</div>



<script>
// ==================================================
// BUSCADOR
// ==================================================
document.getElementById('search-move').addEventListener('input', function() {
    let q = this.value.toLowerCase();
    document.querySelectorAll('#moves-grid div').forEach(card => {
        let txt = card.innerText.toLowerCase();
        card.style.display = txt.includes(q) ? '' : 'none';
    });
});



// ==================================================
// ICONOS POR TIPO
// ==================================================
const typeIcons = {
    normal: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/normal.svg",
    fire: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/fire.svg",
    water: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/water.svg",
    electric: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/electric.svg",
    grass: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/grass.svg",
    ice: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/ice.svg",
    fighting: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/fighting.svg",
    poison: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/poison.svg",
    ground: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/ground.svg",
    flying: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/flying.svg",
    psychic: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/psychic.svg",
    bug: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/bug.svg",
    rock: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/rock.svg",
    ghost: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/ghost.svg",
    dragon: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/dragon.svg",
    dark: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/dark.svg",
    steel: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/steel.svg",
    fairy: "https://raw.githubusercontent.com/duiker101/pokemon-type-svg-icons/master/icons/fairy.svg",
};



// ==================================================
// ABRIR MODAL
// ==================================================
async function openMove(name) {

    const r = await fetch(`/api/move/${name}`);
    if (!r.ok) { 
        alert("Movimiento no encontrado"); 
        return;
    }

    const d = await r.json();

    let effect = d.effect_entries?.[0]?.effect ?? '—';
    let type = d.type?.name ?? '—';
    let power = d.power ?? '—';
    let accuracy = d.accuracy ?? '—';
    let pp = d.pp ?? '—';
    let icon = typeIcons[type] ?? "";

    let learners = (d.learned_by_pokemon ?? []).slice(0, 20)
        .map(p => `<span class="bg-gray-700 px-3 py-1 rounded text-sm capitalize shadow">${p.name}</span>`)
        .join("");

    if (!learners) learners = `<p class="text-gray-400">No registrado.</p>`;



    // ============================
    // CONTENIDO DEL MODAL
    // ============================
    document.getElementById('move-content').innerHTML = `

        <div class="text-center mb-5">
            <img src="${icon}" class="w-16 h-16 mx-auto mb-2 drop-shadow-xl">
            <h2 class="text-3xl font-extrabold capitalize text-white mb-1">${d.name}</h2>
            <p class="text-gray-400 capitalize text-base">${type}</p>
        </div>

        <div class="grid grid-cols-2 gap-3 mb-5">

            <div class="bg-gray-800 p-3 rounded-lg text-center border border-gray-600 shadow-lg">
                <p class="text-gray-400 text-xs mb-1">Poder</p>
                <p class="text-xl font-bold text-white">${power}</p>
            </div>

            <div class="bg-gray-800 p-3 rounded-lg text-center border border-gray-600 shadow-lg">
                <p class="text-gray-400 text-xs mb-1">Precisión</p>
                <p class="text-xl font-bold text-white">${accuracy}</p>
            </div>

            <div class="bg-gray-800 p-3 rounded-lg text-center border border-gray-600 shadow-lg">
                <p class="text-gray-400 text-xs mb-1">PP</p>
                <p class="text-xl font-bold text-white">${pp}</p>
            </div>

            <div class="bg-gray-800 p-3 rounded-lg text-center border border-gray-600 shadow-lg">
                <p class="text-gray-400 text-xs mb-1">Clase</p>
                <p class="text-xl font-bold capitalize text-white">${d.damage_class?.name ?? "—"}</p>
            </div>
        </div>

        <div class="bg-gray-800 p-4 rounded-xl border border-gray-600 shadow-lg mb-5">
            <h3 class="font-bold text-lg mb-2 text-white flex items-center gap-2">
                <span class="text-blue-400">📝</span> Descripción
            </h3>
            <p class="leading-relaxed text-gray-200 text-sm">${effect}</p>
        </div>

        <div class="bg-gray-800 p-4 rounded-xl border border-gray-600 shadow-lg">
            <h3 class="font-bold text-lg mb-3 text-white flex items-center gap-2">
                <span class="text-yellow-400">⚡</span> Pokémon que aprenden este movimiento
            </h3>
            <div class="flex flex-wrap gap-2 max-h-48 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-gray-700">
                ${learners}
            </div>
        </div>
    `;

    // Resetear scroll al inicio
    document.getElementById('move-content').scrollTop = 0;

    const modal = document.getElementById('move-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Prevenir scroll del body cuando el modal está abierto
    document.body.style.overflow = 'hidden';
}



// ==================================================
// CERRAR MODAL
// ==================================================
function closeMoveModal() {
    const modal = document.getElementById('move-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    
    // Restaurar scroll del body
    document.body.style.overflow = 'auto';
}



// ==================================================
// CERRAR AL HACER CLIC EN EL FONDO (OVERLAY)
// ==================================================
function closeModalOnOverlay(event) {
    if (event.target.id === 'move-modal') {
        closeMoveModal();
    }
}



// ==================================================
// CERRAR CON TECLA ESC
// ==================================================
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeMoveModal();
    }
});
</script>

<!-- Estilos para la barra de desplazamiento personalizada -->
<style>
    /* Scrollbar personalizada para navegadores webkit */
    .scrollbar-thin::-webkit-scrollbar {
        width: 6px;
    }

    .scrollbar-thumb-gray-600::-webkit-scrollbar-thumb {
        background-color: #4b5563;
        border-radius: 3px;
    }

    .scrollbar-thumb-gray-600::-webkit-scrollbar-thumb:hover {
        background-color: #6b7280;
    }

    .scrollbar-track-gray-800::-webkit-scrollbar-track {
        background-color: #1f2937;
        border-radius: 3px;
    }

    .scrollbar-track-gray-700::-webkit-scrollbar-track {
        background-color: #374151;
        border-radius: 3px;
    }

    /* Suavizar el scroll */
    #move-content {
        scroll-behavior: smooth;
    }
</style>

@endsection