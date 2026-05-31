<?php
namespace App\Livewire\Jobs;
use Livewire\Component;
use App\Models\Job;

class ManageJobs extends Component {
    public $status = 'pending';
    public $confirmingDeleteId = null;

    public function changeStatus($id, $newStatus) {
        $job = Job::find($id);
        if (!$job) return;

        $updates = ['status' => $newStatus];

        if ($newStatus === 'ready') {
            $updates['ready_at'] = now();
        } elseif ($newStatus === 'delivered') {
            $updates['delivered_at'] = now();
            if (!$job->ready_at) {
                $updates['ready_at'] = now();
            }
        } elseif ($newStatus === 'pending') {
            $updates['ready_at'] = null;
            $updates['delivered_at'] = null;
        } elseif ($newStatus === 'sewing') {
            $updates['delivered_at'] = null;
        }

        $job->update($updates);
    }

    public function updatedStatus() {
        $this->confirmingDeleteId = null;
    }

    public function confirmDelete($id) {
        $this->confirmingDeleteId = (int) $id;
    }

    public function cancelDelete() {
        $this->confirmingDeleteId = null;
    }

    public function deleteJob($id) {
        if ($this->confirmingDeleteId !== (int) $id) return;
        Job::find($id)?->delete();
        $this->confirmingDeleteId = null;
        session()->flash('deleted', 'Arreglo borrado correctamente. 🗑️');
    }

    public function render() {
        return view('livewire.jobs.manage-jobs', [
            'jobs' => Job::with('client')->where('status', $this->status)->latest()->get()
        ])->layout('layouts.app');
    }
}
