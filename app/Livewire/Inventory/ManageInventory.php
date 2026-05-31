<?php
namespace App\Livewire\Inventory;
use Livewire\Component;
use App\Models\Material;

class ManageInventory extends Component {
    public $name = '';
    public $search = '';
    public ?int $confirmingDeleteId = null;
    public int $formKey = 0;

    public function save() {
        $this->validate(['name' => 'required|min:2']);
        Material::create(['name' => $this->name, 'stock_status' => 'good']);
        $this->reset('name');
        $this->formKey++;
    }

    public function setStatus($id, $status) {
        Material::where('id', $id)->update(['stock_status' => $status]);
    }

    public function confirmDelete($id) {
        $this->confirmingDeleteId = (int) $id;
    }

    public function cancelDelete() {
        $this->confirmingDeleteId = null;
    }

    public function delete($id) {
        if ($this->confirmingDeleteId !== (int) $id) return;
        Material::find($id)?->delete();
        $this->confirmingDeleteId = null;
    }

    public function render() {
        return view('livewire.inventory.manage-inventory', [
            'materials' => Material::when($this->search, fn($q) =>
                $q->where('name', 'like', '%' . $this->search . '%')
            )->orderBy('name')->get()
        ])->layout('layouts.app');
    }
}
