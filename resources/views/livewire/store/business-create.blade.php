<div class="mx-auto max-w-3xl p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">
            Add New Business
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Create another business under your account.
        </p>
    </div>

    <form wire:submit="save" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-slate-700">
                Business Name *
            </label>
            <input id="name" type="text" wire:model="name"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">
                    Business Email
                </label>
                <input id="email" type="email" wire:model="email"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="mb-1 block text-sm font-medium text-slate-700">
                    Phone
                </label>
                <input id="phone" type="text" wire:model="phone"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="address" class="mb-1 block text-sm font-medium text-slate-700">
                Address
            </label>
            <input id="address" type="text" wire:model="address"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="city" class="mb-1 block text-sm font-medium text-slate-700">
                    City
                </label>
                <input id="city" type="text" wire:model="city"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('city') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="country" class="mb-1 block text-sm font-medium text-slate-700">
                    Country Code
                </label>
                <input id="country" type="text" maxlength="2" wire:model="country"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('country') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="currency" class="mb-1 block text-sm font-medium text-slate-700">
                    Currency Code
                </label>
                <input id="currency" type="text" maxlength="3" wire:model="currency"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('currency') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="timezone" class="mb-1 block text-sm font-medium text-slate-700">
                    Timezone
                </label>
                <input id="timezone" type="text" wire:model="timezone"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('timezone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end border-t border-slate-200 pt-5">
            <button type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-50">
                <span wire:loading.remove wire:target="save">Create Business</span>
                <span wire:loading wire:target="save">Creating...</span>
            </button>
        </div>
    </form>
</div>