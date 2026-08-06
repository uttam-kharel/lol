<?php

namespace App\Livewire\Opd;

use App\Models\FollowUp;
use App\Models\Patient;
use App\Services\FollowUpService;
use Livewire\Component;

class FollowUpManager extends Component
{
    public $tab = 'pending'; // pending | overdue | completed | all
    public $search = '';

    public function setTab($tab)
    {
        $this->tab = in_array($tab, ['pending', 'overdue', 'completed', 'all']) ? $tab : 'pending';
    }

    public function markCompleted($id)
    {
        $followUp = FollowUp::findOrFail($id);
        app(FollowUpService::class)->complete($followUp);
        $this->dispatch('show-toast', type: 'success', message: 'Follow-up marked as completed.');
    }

    public function cancel($id)
    {
        FollowUp::findOrFail($id)->update(['status' => FollowUp::STATUS_CANCELLED]);
        $this->dispatch('show-toast', type: 'warning', message: 'Follow-up cancelled.');
    }

    public function render()
    {
        $query = FollowUp::with(['patient', 'doctor'])
            ->when($this->search, fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('name', 'ilike', "%{$this->search}%")->orWhere('uhid', 'ilike', "%{$this->search}%")));

        switch ($this->tab) {
            case 'overdue':
                $query->overdue();
                break;
            case 'completed':
                $query->where('status', FollowUp::STATUS_COMPLETED);
                break;
            case 'all':
                break;
            default:
                $query->pending();
        }

        $followUps = $query->orderBy('due_date')->get();

        return view('livewire.opd.follow-up-manager', [
            'followUps' => $followUps,
            'counts' => [
                'pending' => FollowUp::pending()->count(),
                'overdue' => FollowUp::overdue()->count(),
                'completed' => FollowUp::where('status', FollowUp::STATUS_COMPLETED)->count(),
                'all' => FollowUp::count(),
            ],
        ]);
    }
}
