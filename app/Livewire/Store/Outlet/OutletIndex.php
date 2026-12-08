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
            'phone' => ['nullable', 'string', 'max:30'],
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
        $validated = $this->validate();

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

        session()->flash('success', 'Outlet created successfully.');
    }

    public function render(
        ActiveBusinessService $activeBusinessService,
        OutletService $outletService
    ) {
        $business = $activeBusinessService->getActiveBusiness(
            auth()->user()
        );

        return view('livewire.store.outlet.outlet-index', [
            'business' => $business,
            'outlets' => $outletService->getOutlets($business),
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
    } catch (\RuntimeException $exception) {
        $this->addError('outlets', $exception->getMessage());
    }
}

}