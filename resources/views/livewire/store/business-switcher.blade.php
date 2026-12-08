<div>
    @if ($activeBusiness)
        <details class="group relative">
            <summary class="flex cursor-pointer list-none items-center gap-2 border-l border-slate-200 pl-4">
                <div>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $activeBusiness->name }}
                    </p>
                    <p class="text-xs text-slate-500">
                        Active Business
                    </p>
                </div>

                <svg
                    class="h-4 w-4 text-slate-500 transition group-open:rotate-180"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m19 9-7 7-7-7" />
                </svg>
            </summary>

            <div class="absolute left-0 top-full z-50 mt-3 w-64 overflow-hidden rounded-lg border border-slate-200 bg-white py-2 shadow-lg">
                <p class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Switch Business
                </p>

                @foreach ($businesses as $business)
                    <button
                        type="button"
                        wire:key="business-{{ $business->id }}"
                        @if ($business->id !== $activeBusiness->id)
                            wire:click="switchBusiness({{ $business->id }})"
                        @else
                            disabled
                        @endif
                        class="flex w-full items-center justify-between px-4 py-3 text-left text-sm transition
                            {{ $business->id === $activeBusiness->id
                                ? 'bg-indigo-50 font-semibold text-indigo-700'
                                : 'text-slate-700 hover:bg-slate-50' }}"
                    >
                        <span>{{ $business->name }}</span>

                        @if ($business->id === $activeBusiness->id)
                            <span class="text-xs">Current</span>
                        @endif
                    </button>
                @endforeach

                <div class="border-t border-slate-200 p-3">
                    <a
                        href="{{ route('store.businesses.create') }}"
                        class="flex w-full items-center justify-center gap-2 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2.5 text-sm font-semibold text-indigo-700 transition hover:border-indigo-300 hover:bg-indigo-100"
                    >
                        <span class="text-lg leading-none">+</span>
                        Add New Business
                    </a>
                </div>
            </div>
        </details>
    @endif
</div>