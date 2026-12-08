<?php

namespace App\Livewire\Store;

use App\Services\Business\BusinessOnboardingService;
use Livewire\Component;

class BusinessCreate extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $city = '';
    public string $country = 'BD';
    public string $currency = 'BDT';
    public string $timezone = 'Asia/Dhaka';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', 'size:2'],
            'currency' => ['required', 'string', 'size:3'],
            'timezone' => ['required', 'timezone'],
        ];
    }

    public function save(BusinessOnboardingService $service)
    {
        $validated = $this->validate();

        $business = $service->createBusiness(
            auth()->user(),
            $validated
        );

        session()->put('active_business_id', $business->id);

        session()->flash(
            'success',
            'Your new business has been created successfully.'
        );

        return redirect()->route('store.dashboard');
    }

    public function render()
    {
        return view('livewire.store.business-create')
            ->layout('layouts.store', [
                'title' => 'Add Business',
            ]);
    }
}