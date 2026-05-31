<?php
namespace App\Livewire\Clients;
use Livewire\Component;
use App\Models\Client;

class ManageClients extends Component {
    public $name, $phone, $chest, $waist, $hips, $length;
    public $search = '';
    public ?int $editingClientId = null;
    public int $formKey = 0;

    public function save() {
        $this->validate([
            'name'  => 'required|min:3',
            'phone' => 'required'
        ]);

        $data = [
            'name'   => $this->name,
            'phone'  => $this->phone,
            'chest'  => $this->chest  ?: null,
            'waist'  => $this->waist  ?: null,
            'hips'   => $this->hips   ?: null,
            'length' => $this->length ?: null,
        ];

        if ($this->editingClientId) {
            $client = Client::find($this->editingClientId);
            if ($client) {
                $client->update($data);
                session()->flash('status', '¡Cliente modificado con éxito! ✅');
            }
        } else {
            Client::create($data);
            session()->flash('status', '¡Nuevo cliente guardado con éxito! ✅');
        }

        $this->reset(['name', 'phone', 'chest', 'waist', 'hips', 'length', 'editingClientId']);
        $this->formKey++;
    }

    public function edit($id) {
        $client = Client::find((int) $id);
        if (!$client) return;
        $this->editingClientId = (int) $id;
        $this->name   = $client->name;
        $this->phone  = $client->phone;
        $this->chest  = $client->chest;
        $this->waist  = $client->waist;
        $this->hips   = $client->hips;
        $this->length = $client->length;
    }

    public function cancelEdit() {
        $this->reset(['name', 'phone', 'chest', 'waist', 'hips', 'length', 'editingClientId']);
        $this->formKey++;
    }

    public function delete($id) {
        Client::find($id)?->delete();
        session()->flash('status', 'Cliente borrado correctamente. 🗑️');
    }

    public function render() {
        return view('livewire.clients.manage-clients', [
            'clients' => Client::where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('phone', 'like', '%'.$this->search.'%')
                        ->latest()->get()
        ])->layout('layouts.app');
    }
}
