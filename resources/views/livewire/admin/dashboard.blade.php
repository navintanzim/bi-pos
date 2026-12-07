<div class="min-h-screen p-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Admin Dashboard
            </h1>

            <p class="mt-2 text-sm text-slate-600">
                Welcome back, {{ auth()->user()->name }}.
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
            >
                Logout
            </button>
        </form>
    </div>
</div>