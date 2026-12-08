<?php

namespace App\Livewire\Store;

use App\Services\Business\ActiveBusinessService;
use Livewire\Component;

class BusinessSwitcher extends Component
{
    public function switchBusiness(
        int $businessId,
        ActiveBusinessService $activeBusinessService
    ) {
        $activeBusinessService->switchBusiness(
            auth()->user(),
            $businessId
        );

        return redirect()->route('store.dashboard');
    }

    public function render(ActiveBusinessService $activeBusinessService)
    {
        return view('livewire.store.business-switcher', [
            'businesses' => $activeBusinessService->getUserBusinesses(
                auth()->user()
            ),
            'activeBusiness' => $activeBusinessService->getActiveBusiness(
                auth()->user()
            ),
        ]);
    }
}