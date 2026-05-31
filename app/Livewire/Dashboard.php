<?php
namespace App\Livewire;
use Livewire\Component;
use App\Models\Job;
class Dashboard extends Component {
    public function render() {
        return view('livewire.dashboard', [
            'pendientes' => Job::where('status', 'pending')->count(),
            'listos' => Job::where('status', 'ready')->count(),
        ])->layout('layouts.app');
    }
}
