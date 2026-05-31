<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">
            
            <!-- TÍTULO -->
            <div class="flex justify-between items-center px-4">
                <h1 class="text-6xl font-black text-pink-600 drop-shadow-sm">{{ config('app.name') }}</h1>
                <div class="bg-white p-6 rounded-full shadow-2xl border-4 border-pink-100">
                    <x-heroicon-s-scissors class="w-16 h-16 text-pink-500"/>
                </div>
            </div>

            <!-- BOTONES GIGANTES -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 px-4">
                <a href="#" class="bg-pink-500 text-white p-20 rounded-[4.5rem] shadow-2xl flex flex-col items-center justify-center transform active:scale-95 transition-all hover:bg-pink-600 border-b-[12px] border-pink-700">
                    <x-heroicon-o-plus-circle class="w-32 h-32 mb-6" />
                    <span class="text-5xl font-black uppercase">Nuevo Arreglo</span>
                </a>

                <a href="#" class="bg-white border-8 border-pink-100 text-pink-500 p-20 rounded-[4.5rem] shadow-xl flex flex-col items-center justify-center transform active:scale-95 transition-all hover:border-pink-300 border-b-[12px] border-pink-200">
                    <x-heroicon-o-users class="w-32 h-32 mb-6" />
                    <span class="text-5xl font-black uppercase">Mis Clientes</span>
                </a>
            </div>

            <!-- SEMÁFORO DE ESTADOS -->
            <div class="grid grid-cols-2 gap-10 px-4">
                <div class="bg-orange-500 text-white p-16 rounded-[3.5rem] shadow-2xl border-b-[10px] border-orange-700">
                    <span class="text-3xl font-bold uppercase opacity-90 tracking-widest">Para Coser</span>
                    <p class="text-[10rem] font-black leading-none mt-4">0</p>
                </div>
                <div class="bg-green-500 text-white p-16 rounded-[3.5rem] shadow-2xl border-b-[10px] border-green-700">
                    <span class="text-3xl font-bold uppercase opacity-90 tracking-widest">Para Recoger</span>
                    <p class="text-[10rem] font-black leading-none mt-4">0</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
