<?php

namespace App\Livewire\Store;

use App\Services\Business\ActiveBusinessService;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(ActiveBusinessService $activeBusinessService)
    {
        $activeBusiness = $activeBusinessService->getActiveBusiness(
            auth()->user()
        );

        return view('livewire.store.dashboard', [
            'activeBusiness' => $activeBusiness,
        ])->layout('layouts.store', [
            'title' => 'Store Dashboard',
            'activeBusiness' => $activeBusiness,
        ]);
    }
}