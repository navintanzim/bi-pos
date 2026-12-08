<div class="mx-auto max-w-7xl p-6">

    {{-- Page Header --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Outlet Setup
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage outlets for {{ $business->name }}.
            </p>
        </div>

        <button
            type="button"
            wire:click="openForm"
            class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
            + Add Outlet
        </button>
    </div>

    {{-- Success Message --}}
    @if (session()->has('success'))
    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
    @endif

    {{-- Add Outlet Form --}}
    @if ($showForm)
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">
                {{ $editingOutletId ? 'Edit Outlet' : 'Add New Outlet' }}
            </h2>

            <button
                type="button"
                wire:click="closeForm"
                class="text-slate-400 transition hover:text-slate-700">
                ✕
            </button>
        </div>

        <form wire:submit="save" class="space-y-5">

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">
                    Outlet Name *
                </label>
                <input
                    type="text"
                    wire:model="name"
                    placeholder="e.g. Main Branch"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        Outlet Code
                    </label>
                    <input
                        type="text"
                        wire:model="code"
                        placeholder="e.g. MAIN-01"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        Phone
                    </label>
                    <input
                        type="text"
                        wire:model="phone"
                        placeholder="Outlet phone number"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">
                    Address
                </label>
                <textarea
                    wire:model="address"
                    rows="3"
                    placeholder="Outlet address"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                @error('address')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input
                    type="checkbox"
                    wire:model="is_default"
                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                Set as default outlet
            </label>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
                <button
                    type="button"
                    wire:click="closeForm"
                    class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </button>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ $editingOutletId ? 'Update Outlet' : 'Save Outlet' }}</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Outlet Listing --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-900">
                All Outlets
            </h2>
        </div>

        @if ($outlets->isEmpty())
        <div class="px-6 py-12 text-center">
            <p class="text-sm font-medium text-slate-700">
                No outlets found.
            </p>
            <p class="mt-1 text-sm text-slate-500">
                Add your first outlet to get started.
            </p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Outlet Name</th>
                        <th class="px-6 py-3 font-semibold">Code</th>
                        <th class="px-6 py-3 font-semibold">Phone</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold">Default</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($outlets as $outlet)
                    <tr wire:key="outlet-{{ $outlet->id }}">
                        <td class="px-6 py-4 font-medium text-slate-800">
                            {{ $outlet->name }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $outlet->code ?: '—' }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $outlet->phone ?: '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $outlet->is_active ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $outlet->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if ($outlet->is_default)
                            <span class="text-xs font-semibold text-indigo-700">
                                Default
                            </span>
                            @else
                            <span class="text-slate-400">—</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-sm">
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    wire:click="editOutlet({{ $outlet->id }})"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:border-indigo-300 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.862 4.487l1.687-1.688a2.25 2.25 0 013.182 3.182l-10.5 10.5a4.5 4.5 0 01-1.897 1.13L6 18l.389-3.334a4.5 4.5 0 011.13-1.897l9.343-9.342z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 7.5l-3-3" />
                                    </svg>
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    wire:click="deleteOutlet({{ $outlet->id }})"
                                    wire:confirm="Are you sure you want to delete this outlet?"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16" />
                                    </svg>
                                    Delete
                                </button>
                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>