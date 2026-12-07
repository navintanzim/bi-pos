<div class="min-h-screen bg-slate-50 px-4 py-12">
    <div class="mx-auto max-w-2xl">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-slate-900">
                Set Up Your Business
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Tell us a little about your business to get started with Bi-POS.
            </p>
        </div>

        <form wire:submit="save" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">
                    Business Name *
                </label>
                <input
                    id="name"
                    type="text"
                    wire:model="name"
                    placeholder="e.g. My Retail Store"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium text-slate-700">
                        Business Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        wire:model="email"
                        placeholder="business@example.com"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="mb-1 block text-sm font-medium text-slate-700">
                        Phone Number
                    </label>
                    <input
                        id="phone"
                        type="text"
                        wire:model="phone"
                        placeholder="+880..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="address" class="mb-1 block text-sm font-medium text-slate-700">
                    Business Address
                </label>
                <input
                    id="address"
                    type="text"
                    wire:model="address"
                    placeholder="Street address"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="city" class="mb-1 block text-sm font-medium text-slate-700">
                        City
                    </label>
                    <input
                        id="city"
                        type="text"
                        wire:model="city"
                        placeholder="e.g. Dhaka"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('city')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="country" class="mb-1 block text-sm font-medium text-slate-700">
                        Country Code *
                    </label>
                    <input
                        id="country"
                        type="text"
                        wire:model="country"
                        maxlength="2"
                        placeholder="BD"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm uppercase focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('country')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="currency" class="mb-1 block text-sm font-medium text-slate-700">
                        Currency Code *
                    </label>
                    <input
                        id="currency"
                        type="text"
                        wire:model="currency"
                        maxlength="3"
                        placeholder="BDT"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm uppercase focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('currency')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="timezone" class="mb-1 block text-sm font-medium text-slate-700">
                        Timezone *
                    </label>
                    <input
                        id="timezone"
                        type="text"
                        wire:model="timezone"
                        placeholder="Asia/Dhaka"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                    >
                    @error('timezone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border-t border-slate-200 pt-5">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="save">Create Business</span>
                    <span wire:loading wire:target="save">Creating Business...</span>
                </button>
            </div>
        </form>
    </div>
</div>