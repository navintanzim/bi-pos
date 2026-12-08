<?php

namespace App\Livewire\Store\Outlet;

use App\Services\Business\ActiveBusinessService;
use App\Services\Business\OutletService;
use Illuminate\Validation\Rule;
use Livewire\Component;

class OutletIndex extends Component
{
    public bool $showForm = false;
    public ?int $editingOutletId = null;
    public string $name = '';
    public string $code = '';
    public string $phone = '';
    public string $address = '';
    public bool $is_default = false;

    protected function rules(): array
    {
        $business = app(ActiveBusinessService::class)
            ->getActiveBusiness(auth()->user());
        abort_if(! $business, 403, 'No active business selected.');
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('outlets', 'code')
                    ->where('business_id', $business->id)
                    ->ignore($this->editingOutletId),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^\+?[0-9][0-9\s().-]*$/',
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'is_default' => ['boolean'],
        ];
    }

    public function openForm(): void
    {
        $this->resetValidation();
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->reset([
            'name',
            'code',
            'phone',
            'address',
            'is_default',
            'editingOutletId',
            'showForm',
        ]);

        $this->resetValidation();
    }

    public function save(
        ActiveBusinessService $activeBusinessService,
        OutletService $outletService
    ) {
        $this->phone = trim($this->phone);

        $validated = $this->validate();

        $validated['phone'] = $validated['phone'] ?: null;

        $business = $activeBusinessService->getActiveBusiness(
            auth()->user()
        );

        if ($this->editingOutletId) {
            $outlet = $business->outlets()
                ->findOrFail($this->editingOutletId);

            $outletService->updateOutlet($business, $outlet, $validated);

            session()->flash('success', 'Outlet updated successfully.');
        } else {
            $outletService->createOutlet($business, $validated);

            session()->flash('success', 'Outlet created successfully.');
        }

        $this->closeForm();
        $this->dispatch('outlets-updated');
    }

   
public function render(
    ActiveBusinessService $activeBusinessService
) {
    $business = $activeBusinessService->getActiveBusiness(
        auth()->user()
    );

    return view('livewire.store.outlet.outlet-index', [
        'business' => $business,
    ])->layout('layouts.store', [
        'title' => 'Outlet Setup',
        'activeBusiness' => $business,
    ]);
}


    public function editOutlet(
    int $outletId,
    ActiveBusinessService $activeBusinessService
): void {
    $business = $activeBusinessService->getActiveBusiness(
        auth()->user()
    );

    $outlet = $business->outlets()->findOrFail($outletId);

    $this->editingOutletId = $outlet->id;
    $this->name = $outlet->name;
    $this->code = $outlet->code ?? '';
    $this->phone = $outlet->phone ?? '';
    $this->address = $outlet->address ?? '';
    $this->is_default = $outlet->is_default;

    $this->resetValidation();
    $this->showForm = true;
}

public function deleteOutlet(
    int $outletId,
    ActiveBusinessService $activeBusinessService,
    OutletService $outletService
): void {
    $business = $activeBusinessService->getActiveBusiness(
        auth()->user()
    );

    $outlet = $business->outlets()->findOrFail($outletId);

    try {
        $outletService->deleteOutlet($business, $outlet);

        session()->flash('success', 'Outlet deleted successfully.');
        $this->dispatch('outlets-updated');
    } catch (\RuntimeException $exception) {
        $this->addError('outlets', $exception->getMessage());
    }
}

protected function messages(): array
{
    return [
        'phone.regex' => 'Please enter a valid phone number. Letters are not allowed.',
    ];
}

}