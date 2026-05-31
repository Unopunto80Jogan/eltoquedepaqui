<div class="p-6 bg-pink-50 min-h-screen pb-10">
    <div class="max-w-4xl mx-auto space-y-6">

        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-4 bg-white text-pink-600 px-8 py-4 rounded-3xl font-black text-2xl shadow-md border-2 border-pink-200">
            <x-heroicon-o-arrow-left class="w-8 h-8"/> VOLVER AL INICIO
        </a>

        <h1 class="text-5xl font-black text-pink-600 uppercase text-center tracking-tight">Nuevo Arreglo</h1>

        <form wire:submit.prevent="save" class="space-y-6">

            {{-- ===== SELECTOR DE CLIENTE (una sola vez) ===== --}}
            <div class="bg-white p-8 rounded-[3rem] shadow-2xl border-4 border-pink-300">
                <label class="block text-3xl font-black text-pink-600 mb-4">👤 ¿PARA QUIÉN ES?</label>
                <select wire:model="client_id" class="w-full text-2xl p-6 rounded-2xl border-4 border-gray-100">
                    <option value="">Pulsa para elegir cliente...</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                    @endforeach
                </select>
                @error('client_id')
                    <p class="text-red-600 text-xl font-bold mt-2">⚠️ {{ $message }}</p>
                @enderror
            </div>

            {{-- ===== ARREGLOS ===== --}}
            @foreach($items as $index => $item)
                <div wire:key="item-{{ $index }}" class="bg-white p-8 rounded-[3rem] shadow-2xl border-4 border-pink-100">

                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-4xl font-black text-pink-600 uppercase">✂️ Arreglo {{ $index + 1 }}</h2>
                        @if(count($items) > 1)
                            <button type="button" wire:click="removeItem({{ $index }})"
                                    class="bg-red-500 text-white p-4 rounded-2xl font-black text-xl flex items-center gap-2">
                                <x-heroicon-o-trash class="w-7 h-7"/> QUITAR
                            </button>
                        @endif
                    </div>

                    <div class="space-y-6">

                        {{-- Descripción --}}
                        <div>
                            <label class="block text-2xl font-bold text-gray-700 mb-2">¿Qué hay que hacer?</label>
                            <input type="text" wire:model="items.{{ $index }}.title"
                                   placeholder="Ej: Subir bajos"
                                   class="w-full text-3xl p-6 rounded-2xl border-4 border-gray-100">
                            @error('items.' . $index . '.title')
                                <p class="text-red-600 text-xl font-bold mt-2">⚠️ {{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Precio y Fecha --}}
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-2xl font-bold text-gray-700 mb-2">Precio (€)</label>
                                <input type="number" step="0.01" wire:model="items.{{ $index }}.price"
                                       class="w-full text-5xl font-black p-6 rounded-2xl border-4 border-gray-100 text-pink-600">
                                @error('items.' . $index . '.price')
                                    <p class="text-red-600 text-xl font-bold mt-2">⚠️ {{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-2xl font-bold text-gray-700 mb-2">Fecha entrega</label>
                                <input type="date" wire:model="items.{{ $index }}.delivery_date"
                                       class="w-full text-2xl p-6 rounded-2xl border-4 border-gray-100">
                            </div>
                        </div>

                        {{-- Foto --}}
                        <div class="bg-pink-50 p-8 rounded-3xl border-4 border-dashed border-pink-200">
                            <p class="text-3xl font-black text-pink-700 mb-4 flex items-center gap-3">
                                <x-heroicon-s-camera class="w-10 h-10"/> HACER FOTO
                            </p>
                            <label class="flex flex-col items-center justify-center w-full bg-pink-100 p-10 rounded-2xl border-4 border-pink-300 font-bold text-xl text-pink-700 text-center gap-3">
                                📷 SELECCIONAR ARCHIVO
                                <input type="file" wire:model="photos.{{ $index }}"
                                       accept="image/*" capture="environment" class="hidden">
                            </label>
                            @if(isset($photos[$index]) && $photos[$index])
                                <p class="text-xl font-bold text-pink-700 text-center p-4">✅ Foto seleccionada</p>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach

            {{-- Botón añadir otro arreglo --}}
            <button type="button" wire:click="addItem"
                    class="w-full bg-pink-500 text-white p-8 rounded-3xl text-3xl font-black shadow-xl active:scale-95 transition-all flex items-center justify-center gap-4">
                ➕ AÑADIR OTRO ARREGLO
            </button>

            {{-- Botón guardar --}}
            <button type="submit"
                    class="w-full bg-green-500 text-white p-10 rounded-[2.5rem] text-4xl font-black shadow-xl active:scale-95 transition-all uppercase italic tracking-tighter">
                @if(count($items) === 1)
                    ¡GUARDAR TRABAJO!
                @else
                    ¡GUARDAR {{ count($items) }} ARREGLOS!
                @endif
            </button>

        </form>
    </div>
</div>
