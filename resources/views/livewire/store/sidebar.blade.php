<aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white md:block">
    <div class="border-b border-slate-200 px-5 py-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
            Store Management
        </p>
    </div>

    <nav class="space-y-1 p-3">
        <a
            href="{{ route('store.dashboard') }}"
            class="flex items-center gap-3 rounded-lg bg-indigo-50 px-3 py-2.5 text-sm font-semibold text-indigo-700"
        >
            <span class="w-5 text-center">▦</span>
            Dashboard
        </a>

        @foreach ([
            ['icon' => '♙', 'label' => 'User Manage'],
            ['icon' => '⌂', 'label' => 'Outlet Setup'],
            ['icon' => '▤', 'label' => 'Product Category'],
            ['icon' => '□', 'label' => 'Product'],
            ['icon' => '🛒', 'label' => 'POS'],
            ['icon' => '▥', 'label' => 'Stock Management'],
            ['icon' => '⚙', 'label' => 'Profile & Subscription'],
        ] as $item)
            <div
                class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400"
                title="Coming soon"
            >
                <span class="w-5 text-center">{{ $item['icon'] }}</span>
                {{ $item['label'] }}
            </div>
        @endforeach
    </nav>
</aside>