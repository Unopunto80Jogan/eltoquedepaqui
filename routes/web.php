<?php
use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Jobs\CreateJob;
use App\Livewire\Jobs\ManageJobs;
use App\Livewire\Clients\ManageClients;
use App\Livewire\Inventory\ManageInventory;
use App\Livewire\Analytics\Analytics;

Route::get('/', function () { return redirect()->route('dashboard'); });

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/trabajos/nuevo', CreateJob::class)->name('jobs.create');
    Route::get('/trabajos', ManageJobs::class)->name('jobs.index');
    Route::get('/clientes', ManageClients::class)->name('clients.index');
    Route::get('/inventario', ManageInventory::class)->name('inventory.index');
    Route::get('/estadisticas', Analytics::class)->name('analytics');
});
require __DIR__.'/auth.php';
