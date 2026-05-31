<?php
namespace App\Livewire\Jobs;
use Livewire\Component;
use App\Models\Job;
use App\Models\Client;
use Livewire\WithFileUploads;

class CreateJob extends Component {
    use WithFileUploads;

    public $client_id = '';

    public array $items = [
        ['title' => '', 'price' => '', 'delivery_date' => '']
    ];
    public array $photos = [];

    public function addItem() {
        $this->items[] = ['title' => '', 'price' => '', 'delivery_date' => ''];
    }

    public function removeItem(int $index) {
        if (count($this->items) <= 1) return;
        array_splice($this->items, $index, 1);
        if (isset($this->photos[$index])) {
            array_splice($this->photos, $index, 1);
        }
    }

    public function save() {
        $this->validate([
            'client_id'         => 'required',
            'items.*.title'     => 'required|min:3',
            'items.*.price'     => 'required|numeric',
        ], [
            'client_id.required'         => 'Elige un cliente',
            'items.*.title.required'     => 'Escribe qué hay que hacer',
            'items.*.title.min'          => 'Mínimo 3 caracteres',
            'items.*.price.required'     => 'Escribe el precio',
            'items.*.price.numeric'      => 'El precio debe ser un número',
        ]);

        $count = count($this->items);

        foreach ($this->items as $index => $item) {
            $job = Job::create([
                'client_id'     => $this->client_id,
                'title'         => $item['title'],
                'status'        => 'pending',
                'price'         => $item['price'],
                'delivery_date' => $item['delivery_date'] ?: null,
            ]);

            if (isset($this->photos[$index]) && $this->photos[$index]) {
                $job->addMedia($this->photos[$index]->getRealPath())
                    ->toMediaCollection('photos');
            }
        }

        $msg = $count === 1 ? '¡Arreglo apuntado! ✅' : "¡{$count} arreglos apuntados! ✅";
        return redirect()->route('dashboard')->with('status', $msg);
    }

    public function render() {
        return view('livewire.jobs.create-job', [
            'clients' => Client::orderBy('name')->get()
        ])->layout('layouts.app');
    }
}
