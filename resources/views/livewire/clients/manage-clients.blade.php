<div class="p-6 bg-blue-50 min-h-screen pb-20">
    <div class="max-w-4xl mx-auto space-y-8">

        @if (session()->has('status'))
            <div class="bg-green-500 text-white p-6 rounded-3xl text-3xl font-black text-center animate-bounce shadow-xl">
                {{ session('status') }}
            </div>
        @endif

        @if($editingClientId)

            {{-- ====== PANTALLA DE EDICIÓN ====== --}}
            <div class="bg-white p-8 rounded-[3rem] shadow-2xl border-4 border-yellow-400">
                <h2 class="text-5xl font-black text-orange-500 mb-2 uppercase text-center">✏️ EDITANDO</h2>
                <p class="text-3xl font-black text-gray-800 text-center mb-6 uppercase">{{ $name }}</p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-2xl font-black text-gray-700 mb-2">NOMBRE</label>
                        <input type="text" wire:model="name" class="text-3xl p-6 rounded-2xl border-4 border-gray-100 w-full font-bold uppercase">
                    </div>
                    <div>
                        <label class="block text-2xl font-black text-gray-700 mb-2">TELÉFONO</label>
                        <input type="text" wire:model="phone" class="text-3xl p-6 rounded-2xl border-4 border-gray-100 w-full font-bold">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">PECHO</label>
                            <input type="text" wire:model="chest" placeholder="ej: 90" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">CINTURA</label>
                            <input type="text" wire:model="waist" placeholder="ej: 70" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">CADERA</label>
                            <input type="text" wire:model="hips" placeholder="ej: 95" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">LARGO</label>
                            <input type="text" wire:model="length" placeholder="ej: 160" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mt-8">
                    <button wire:click="save" class="w-full bg-green-500 text-white p-8 rounded-3xl text-4xl font-black uppercase shadow-xl active:scale-95 transition-all">
                        ✅ GUARDAR CAMBIOS
                    </button>
                    <button wire:click="cancelEdit" class="w-full bg-slate-500 text-white p-8 rounded-3xl text-3xl font-black uppercase shadow-xl active:scale-95 transition-all">
                        ❌ CANCELAR
                    </button>
                </div>
            </div>

        @else

            {{-- ====== PANTALLA NORMAL ====== --}}
            <a href="{{ route('dashboard') }}" class="bg-white p-4 rounded-2xl shadow font-black text-blue-600 inline-block uppercase italic tracking-tighter">⬅️ Volver al Inicio</a>

            <div class="bg-white p-8 rounded-[3rem] shadow-2xl border-4 border-blue-200">
                <h2 class="text-5xl font-black text-blue-600 mb-6 uppercase text-center">👤 Nuevo Cliente</h2>
                <div wire:key="new-client-form-{{ $formKey }}" class="space-y-4">
                    <input type="text" wire:model="name" placeholder="NOMBRE COMPLETO" class="text-3xl p-6 rounded-2xl border-4 border-gray-100 w-full font-bold uppercase">
                    <input type="text" wire:model="phone" placeholder="TELÉFONO" class="text-3xl p-6 rounded-2xl border-4 border-gray-100 w-full font-bold">

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">PECHO</label>
                            <input type="text" wire:model="chest" placeholder="ej: 90" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">CINTURA</label>
                            <input type="text" wire:model="waist" placeholder="ej: 70" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">CADERA</label>
                            <input type="text" wire:model="hips" placeholder="ej: 95" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <label class="font-black text-blue-600 block text-center text-xl mb-2">LARGO</label>
                            <input type="text" wire:model="length" placeholder="ej: 160" class="p-4 rounded-xl border-2 text-2xl text-center w-full">
                        </div>
                    </div>
                </div>
                <button wire:click="save" class="mt-8 w-full bg-blue-600 text-white p-8 rounded-3xl text-4xl font-black uppercase shadow-xl active:scale-95 transition-all">
                    ¡AÑADIR CLIENTE!
                </button>
            </div>

            <input type="text" wire:model.live="search" placeholder="🔍 BUSCAR POR NOMBRE O TELÉFONO..." class="w-full text-3xl p-8 rounded-full border-4 border-blue-200 shadow-md">

            <div class="grid gap-6">
                @foreach($clients as $client)
                    <div class="bg-white p-8 rounded-3xl shadow-lg border-l-[20px] border-blue-500">
                        <div class="mb-6">
                            <p class="text-4xl font-black text-gray-800 uppercase">{{ $client->name }}</p>
                            <p class="text-2xl text-blue-600 font-bold tracking-widest mb-4">{{ $client->phone }}</p>

                            @if($client->chest || $client->waist || $client->hips || $client->length)
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="bg-blue-50 p-3 rounded-xl text-center">
                                        <p class="text-sm font-bold text-blue-400">PECHO</p>
                                        <p class="text-xl font-black text-gray-700">{{ $client->chest ?: '—' }}</p>
                                    </div>
                                    <div class="bg-blue-50 p-3 rounded-xl text-center">
                                        <p class="text-sm font-bold text-blue-400">CINTURA</p>
                                        <p class="text-xl font-black text-gray-700">{{ $client->waist ?: '—' }}</p>
                                    </div>
                                    <div class="bg-blue-50 p-3 rounded-xl text-center">
                                        <p class="text-sm font-bold text-blue-400">CADERA</p>
                                        <p class="text-xl font-black text-gray-700">{{ $client->hips ?: '—' }}</p>
                                    </div>
                                    <div class="bg-blue-50 p-3 rounded-xl text-center">
                                        <p class="text-sm font-bold text-blue-400">LARGO</p>
                                        <p class="text-xl font-black text-gray-700">{{ $client->length ?: '—' }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <button wire:click="edit({{ $client->id }})" class="bg-yellow-400 text-white p-6 rounded-2xl shadow-md flex items-center justify-center gap-3 font-black text-2xl">
                                <x-heroicon-o-pencil class="w-8 h-8"/> EDITAR
                            </button>
                            <button onclick="confirm('¿Estás segura de borrar a {{ $client->name }}?') || event.stopImmediatePropagation()" wire:click="delete({{ $client->id }})" class="bg-red-500 text-white p-6 rounded-2xl shadow-md flex items-center justify-center gap-3 font-black text-2xl">
                                <x-heroicon-o-trash class="w-8 h-8"/> BORRAR
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

        @endif
    </div>
</div>
