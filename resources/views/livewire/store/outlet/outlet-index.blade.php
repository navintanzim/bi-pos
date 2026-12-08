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
        @if (! $showForm)
        <button
            type="button"
            wire:click="openForm"
            class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
            + Add Outlet
        </button>
        @endif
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
                        wire:model.blur="phone"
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
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="font-semibold text-slate-900">All Outlets</h2>
            <p class="mt-1 text-sm text-slate-500">
                View and manage your business outlets.
            </p>
        </div>
@error('outlets')
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ $message }}
    </div>
@enderror
        <div wire:ignore class="overflow-x-auto">
            <table id="outlets-table" class="w-full text-left text-sm">
                <thead>
                    <tr>
                        <th>Outlet Name</th>
                        <th>Code</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Default</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    @script
    <script>
        const table = $('#outlets-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: @js(route('store.outlets.data')),
            pageLength: 10,
            order: [
                [0, 'asc']
            ],
            columns: [{
                    data: 'name',
                    name: 'name',
                    render: $.fn.dataTable.render.text()
                },
                {
                    data: 'code',
                    name: 'code',
                    render: $.fn.dataTable.render.text(),
                    defaultContent: '—',
                    render: function(data, type) {
                        return type === 'display' && !data ? '—' : data;
                    }
                },
                {
                    data: 'phone',
                    name: 'phone',
                    render: $.fn.dataTable.render.text(),
                    defaultContent: '—',
                    render: function(data, type) {
                        return type === 'display' && !data ? '—' : data;
                    }
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function(data, type) {
                        if (type !== 'display') return data;

                        return data ?
                            '<span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">Active</span>' :
                            '<span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Inactive</span>';
                    }
                },
                {
                    data: 'is_default',
                    name: 'is_default',
                    render: function(data, type) {
                        if (type !== 'display') return data;

                        return data ?
                            '<span class="text-xs font-semibold text-indigo-700">Default</span>' :
                            '—';
                    }
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }
            ],
            language: {
                emptyTable: 'No outlets found.',
                search: 'Search outlets:',
                lengthMenu: 'Show _MENU_ outlets',
                info: 'Showing _START_ to _END_ of _TOTAL_ outlets',
            }
        });

        // Refresh the table after Livewire changes an outlet.
        $wire.on('outlets-updated', () => {
            table.ajax.reload(null, false);
        });

        // Handle Edit and Delete buttons generated by Yajra.
        $('#outlets-table').on('click', 'button[data-action]', function() {
            const action = this.dataset.action;
            const outletId = Number(this.dataset.id);

            if (action === 'edit') {
                $wire.call('editOutlet', outletId);
            }

            if (action === 'delete') {
                if (confirm('Are you sure you want to delete this outlet?')) {
                    $wire.call('deleteOutlet', outletId);
                }
            }
        });
    </script>
    @endscript


</div>