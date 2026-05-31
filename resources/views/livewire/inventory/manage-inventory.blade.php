<div class="p-6 bg-slate-50 min-h-screen pb-20">
    <div class="max-w-4xl mx-auto space-y-8">

        <a href="{{ route('dashboard') }}" class="bg-white p-4 rounded-2xl shadow font-black text-pink-600 inline-block uppercase italic tracking-tighter">⬅️ Volver al Inicio</a>

        <h2 class="text-5xl font-black text-pink-600 text-center uppercase tracking-tighter italic">Cosas que faltan</h2>

        {{-- Formulario añadir --}}
        <div class="bg-white p-8 rounded-[3rem] shadow-2xl border-4 border-pink-100">
            <div wire:key="inv-form-{{ $formKey }}">
                <input type="text" wire:model="name"
                       placeholder="Ej: Hilos negros"
                       class="w-full text-3xl p-6 rounded-2xl border-4 border-gray-100 font-bold uppercase">
            </div>
            <button wire:click="save"
                    class="mt-6 w-full bg-pink-500 text-white p-8 rounded-3xl text-3xl font-black uppercase shadow-lg active:scale-95 transition-all">
                ➕ AÑADIR A LA LISTA
            </button>
        </div>

        {{-- Buscador --}}
        <input type="text" wire:model.live="search"
               placeholder="🔍 BUSCAR EN LA LISTA..."
               class="w-full text-3xl p-8 rounded-full border-4 border-pink-200 shadow-md">

        {{-- Lista de materiales --}}
        <div class="space-y-4">
            @forelse($materials as $m)
                <div wire:key="material-{{ $m->id }}"
                     class="bg-white p-8 rounded-3xl shadow-lg border-l-[15px]
                        {{ $m->stock_status == 'good' ? 'border-green-500' : ($m->stock_status == 'warning' ? 'border-yellow-400' : 'border-red-500') }}">

                    {{-- Nombre --}}
                    <p class="text-4xl font-black text-gray-800 uppercase mb-6">{{ $m->name }}</p>

                    {{-- Botones de estado --}}
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <button wire:click="setStatus({{ $m->id }}, 'good')"
                                class="p-4 rounded-2xl bg-green-500 text-white font-black text-center shadow-lg {{ $m->stock_status == 'good' ? 'text-lg' : 'text-sm' }}">
                            @if($m->stock_status == 'good')✅<br>@endif
                            BIEN
                        </button>
                        <button wire:click="setStatus({{ $m->id }}, 'warning')"
                                class="p-4 rounded-2xl bg-yellow-400 text-white font-black text-center shadow-lg {{ $m->stock_status == 'warning' ? 'text-lg' : 'text-sm' }}">
                            @if($m->stock_status == 'warning')⚠️<br>@endif
                            POCO
                        </button>
                        <button wire:click="setStatus({{ $m->id }}, 'critical')"
                                class="p-4 rounded-2xl bg-red-500 text-white font-black text-center shadow-lg {{ $m->stock_status == 'critical' ? 'text-lg' : 'text-sm' }}">
                            @if($m->stock_status == 'critical')🔴<br>@endif
                            AGOTADO
                        </button>
                    </div>

                    {{-- Borrar con doble confirmación --}}
                    @if($confirmingDeleteId === $m->id)
                        <div class="bg-red-500 text-white p-6 rounded-2xl space-y-4">
                            <p class="text-2xl font-black text-center">⚠️ ¡ATENCIÓN, PAQUI!</p>
                            <p class="text-xl font-bold text-center">¿Segura que quieres borrar «{{ $m->name }}»?</p>
                            <div class="grid grid-cols-2 gap-4">
                                <button wire:click="delete({{ $m->id }})"
                                        class="bg-white text-red-600 p-4 rounded-2xl font-black text-xl uppercase">
                                    ✅ SÍ
                                </button>
                                <button wire:click="cancelDelete"
                                        class="bg-white text-gray-800 p-4 rounded-2xl font-black text-xl uppercase">
                                    ❌ NO
                                </button>
                            </div>
                        </div>
                    @else
                        <button wire:click="confirmDelete({{ $m->id }})"
                                class="w-full bg-gray-200 text-gray-500 p-4 rounded-2xl font-black text-xl uppercase flex items-center justify-center gap-3">
                            <x-heroicon-o-trash class="w-6 h-6"/> BORRAR
                        </button>
                    @endif

                </div>
            @empty
                <div class="bg-white p-12 rounded-3xl shadow text-center">
                    <p class="text-3xl font-black text-gray-400 uppercase">
                        {{ $search ? 'No se encontró nada 🔍' : 'La lista está vacía 🎉' }}
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>
