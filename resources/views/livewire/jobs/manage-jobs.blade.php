<div class="p-6 bg-slate-100 min-h-screen pb-24">
    <div class="max-w-4xl mx-auto space-y-8">

        <div class="flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="bg-white p-4 rounded-2xl shadow font-black text-pink-600">VOLVER</a>
            <h2 class="text-4xl font-black text-slate-800 uppercase italic tracking-tighter">Mis Arreglos</h2>
        </div>

        @if (session()->has('deleted'))
            <div class="bg-red-500 text-white p-6 rounded-3xl text-3xl font-black text-center shadow-xl">
                {{ session('deleted') }}
            </div>
        @endif

        <div class="grid grid-cols-3 gap-2">
            <button wire:click="$set('status', 'pending')"
                    class="p-3 rounded-3xl font-black text-sm {{ $status == 'pending' ? 'bg-orange-500 text-white shadow-xl' : 'bg-white text-orange-500' }}">
                PENDIENTES
            </button>
            <button wire:click="$set('status', 'ready')"
                    class="p-3 rounded-3xl font-black text-sm {{ $status == 'ready' ? 'bg-green-500 text-white shadow-xl' : 'bg-white text-green-500' }}">
                LISTOS
            </button>
            <button wire:click="$set('status', 'delivered')"
                    class="p-3 rounded-3xl font-black text-sm {{ $status == 'delivered' ? 'bg-slate-500 text-white shadow-xl' : 'bg-white text-slate-500' }}">
                ENTREGADOS
            </button>
        </div>

        <div class="space-y-6">
            @forelse($jobs as $job)
                <div wire:key="job-{{ $job->id }}"
                     class="bg-white p-8 rounded-[3rem] shadow-xl border-l-[20px] {{ $job->status == 'pending' ? 'border-orange-500' : ($job->status == 'ready' ? 'border-green-500' : 'border-gray-400') }}">

                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <p class="text-4xl font-black text-pink-600 mb-1">{{ $job->client->name }}</p>
                            <p class="text-2xl font-bold text-slate-600 italic tracking-tighter">{{ $job->title }}</p>
                            @if($job->delivery_date)
                                <p class="text-xl text-gray-400 font-bold mt-1">📅 {{ \Carbon\Carbon::parse($job->delivery_date)->format('d/m/Y') }}</p>
                            @endif
                        </div>
                        <p class="text-5xl font-black text-slate-800 tracking-tighter">{{ number_format($job->price, 2) }}€</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3">

                        @if($status == 'pending')

                            <button wire:click="changeStatus({{ $job->id }}, 'ready')"
                                    wire:confirm="¿Vas a marcar «{{ $job->title }}» como LISTO. ¿Estás segura?"
                                    class="bg-green-500 text-white p-8 rounded-3xl text-3xl font-black shadow-lg uppercase">
                                ✅ ¡YA ESTÁ LISTO!
                            </button>

                            @if($confirmingDeleteId === $job->id)
                                <div class="bg-red-500 text-white p-6 rounded-3xl space-y-4">
                                    <p class="text-2xl font-black text-center">⚠️ ¡ATENCIÓN!</p>
                                    <p class="text-xl font-bold text-center">Si borras «{{ $job->title }}» NO podrás recuperarlo. ¿Estás completamente segura?</p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button wire:click="deleteJob({{ $job->id }})"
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
                                <button wire:click="confirmDelete({{ $job->id }})"
                                        class="bg-red-500 text-white p-6 rounded-3xl text-2xl font-black shadow-lg uppercase flex items-center justify-center gap-3">
                                    <x-heroicon-o-trash class="w-8 h-8"/> BORRAR ARREGLO
                                </button>
                            @endif

                        @elseif($status == 'ready')

                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $job->client->phone) }}?text=Hola+{{ urlencode($job->client->name) }},+ya+puedes+pasar+a+recoger+tu+arreglo:+{{ urlencode($job->title) }}"
                               target="_blank"
                               class="bg-emerald-500 text-white p-8 rounded-3xl text-3xl font-black shadow-lg uppercase text-center flex items-center justify-center gap-4">
                                <x-heroicon-s-chat-bubble-left-right class="w-10 h-10"/> AVISAR WHATSAPP
                            </a>
                            <button wire:click="changeStatus({{ $job->id }}, 'delivered')"
                                    wire:confirm="¿Vas a marcar «{{ $job->title }}» como ENTREGADO. ¿Estás segura?"
                                    class="bg-slate-700 text-white p-8 rounded-3xl text-3xl font-black shadow-lg uppercase">
                                📦 MARCAR COMO ENTREGADO
                            </button>
                            <button wire:click="changeStatus({{ $job->id }}, 'pending')"
                                    wire:confirm="¿Vas a volver «{{ $job->title }}» a PENDIENTE. ¿Estás segura?"
                                    class="bg-orange-500 text-white p-6 rounded-3xl text-2xl font-black shadow-lg uppercase">
                                ↩️ VOLVER A PENDIENTE
                            </button>

                        @elseif($status == 'delivered')

                            <button wire:click="changeStatus({{ $job->id }}, 'ready')"
                                    wire:confirm="¿Vas a volver «{{ $job->title }}» a LISTO. ¿Estás segura?"
                                    class="bg-green-500 text-white p-6 rounded-3xl text-2xl font-black shadow-lg uppercase">
                                ↩️ VOLVER A LISTO
                            </button>
                            <button wire:click="changeStatus({{ $job->id }}, 'pending')"
                                    wire:confirm="¿Vas a volver «{{ $job->title }}» a PENDIENTE. ¿Estás segura?"
                                    class="bg-orange-500 text-white p-6 rounded-3xl text-2xl font-black shadow-lg uppercase">
                                ↩️ VOLVER A PENDIENTE
                            </button>

                            @if($confirmingDeleteId === $job->id)
                                <div class="bg-red-500 text-white p-6 rounded-3xl space-y-4">
                                    <p class="text-2xl font-black text-center">⚠️ ¡ATENCIÓN!</p>
                                    <p class="text-xl font-bold text-center">Si borras «{{ $job->title }}» NO podrás recuperarlo. ¿Estás completamente segura?</p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button wire:click="deleteJob({{ $job->id }})"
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
                                <button wire:click="confirmDelete({{ $job->id }})"
                                        class="bg-red-500 text-white p-6 rounded-3xl text-2xl font-black shadow-lg uppercase flex items-center justify-center gap-3">
                                    <x-heroicon-o-trash class="w-8 h-8"/> BORRAR ARREGLO
                                </button>
                            @endif

                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white p-12 rounded-[3rem] shadow text-center">
                    <p class="text-3xl font-black text-gray-400 uppercase">No hay arreglos aquí</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
