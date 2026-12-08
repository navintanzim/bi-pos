<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ $title ?? 'Store' }} - {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.min.css') }}">
    @livewireStyles
    
</head>

<body class="min-h-screen bg-slate-50 font-sans antialiased">

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

            <div class="flex items-center gap-4">
                <a href="{{ route('store.dashboard') }}"
                    class="text-xl font-bold tracking-tight text-indigo-600">
                    Bi-POS
                </a>

                <div class="hidden sm:block">
                    <livewire:store.business-switcher />
                </div>

            </div>

            <div class="flex items-center gap-4">

                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-slate-500">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <div class="h-9 w-9 flex items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                        Log Out
                    </button>
                </form>

            </div>
        </div>
    </header>

    <div class="flex min-h-[calc(100vh-4rem)]">
        @include('livewire.store.sidebar')

        <main class="min-w-0 flex-1">
            {{ $slot }}
        </main>
    </div>
<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/datatables.min.js') }}"></script>
    @livewireScripts
</body>

</html>