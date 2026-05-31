<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">
        <div class="flex justify-between items-center px-4">
            <h1 class="text-6xl font-black text-pink-600 italic tracking-tighter">{{ config('app.name') }}</h1>
            <x-heroicon-s-scissors class="w-16 h-16 text-pink-500 bg-white p-4 rounded-full shadow-xl border-4 border-pink-100"/>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 px-4">
            <!-- BOTONES SUPERIORES -->
            <a href="{{ route('jobs.create') }}" class="bg-pink-500 text-white p-16 rounded-[4.5rem] shadow-2xl flex flex-col items-center justify-center transform active:scale-95 transition-all border-b-[12px] border-pink-700">
                <x-heroicon-o-plus-circle class="w-32 h-32 mb-4" />
                <span class="text-5xl font-black uppercase tracking-tighter">Nuevo Arreglo</span>
            </a>
            <a href="{{ route('clients.index') }}" class="bg-white border-8 border-pink-100 text-pink-500 p-16 rounded-[4.5rem] shadow-xl flex flex-col items-center justify-center transform active:scale-95 transition-all border-b-[12px] border-pink-200">
                <x-heroicon-o-users class="w-32 h-32 mb-4" />
                <span class="text-5xl font-black uppercase tracking-tighter">Mis Clientes</span>
            </a>
        </div>

        <!-- ACCESO A TRABAJOS E INVENTARIO -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 px-4">
            <a href="{{ route('jobs.index') }}" class="bg-orange-500 text-white p-12 rounded-[3.5rem] shadow-2xl border-b-[10px] border-orange-700 flex flex-col items-center">
                <span class="text-3xl font-black uppercase opacity-90 tracking-tighter italic">Ver Arreglos</span>
                <p class="text-[8rem] font-black leading-none mt-4 tracking-tighter">{{ $pendientes }}</p>
            </a>
            <a href="{{ route('inventory.index') }}" class="bg-green-500 text-white p-12 rounded-[3.5rem] shadow-2xl border-b-[10px] border-green-700 flex flex-col items-center">
                <span class="text-3xl font-black uppercase opacity-90 tracking-tighter italic">Lo que falta</span>
                <x-heroicon-o-archive-box class="w-32 h-32 mt-4"/>
            </a>
        </div>

        <!-- BOTÓN MI NEGOCIO (ANALÍTICAS) -->
        <div class="px-4">
            <a href="{{ route('analytics') }}" style="background:#6366f1;border-bottom:10px solid #4338ca" class="text-white p-12 rounded-[3.5rem] shadow-2xl flex flex-col items-center active:scale-95 transition-all">
                <x-heroicon-o-chart-bar class="w-32 h-32 mb-4"/>
                <span class="text-5xl font-black uppercase tracking-tighter">MI NEGOCIO</span>
            </a>
        </div>

    </div>
</div>
