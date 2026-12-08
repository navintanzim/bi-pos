<div class="min-h-screen bg-slate-50 p-6">
    <div class="mx-auto max-w-7xl">
        <h1 class="text-2xl font-bold text-slate-900">
            Store Dashboard
        </h1>

        <p class="mt-2 text-sm text-slate-600">
            Welcome, {{ auth()->user()->name }}!
        </p>

        <div class="mt-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800">
                Your Business
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Your business overview will appear here.
            </p>
        </div>
    </div>
</div>