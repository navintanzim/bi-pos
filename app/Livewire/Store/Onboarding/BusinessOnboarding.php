<?php

namespace App\Livewire\Store\Onboarding;

use App\Services\Business\BusinessOnboardingService;
use Illuminate\Validation\Rule;
use Livewire\Component;

class BusinessOnboarding extends Component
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

        session()->flash('success', 'Your business has been created successfully.');

        return redirect()->route('store.dashboard');
    }

    public function render()
    {
        return view('livewire.store.onboarding.business-onboarding')
            ->layout('layouts.auth', ['title' => 'Set Up Your Business']);
    }
}