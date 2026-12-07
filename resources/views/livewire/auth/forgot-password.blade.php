<div class="flex min-h-screen items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">
            Forgot your password?
        </h1>

        <p class="mt-2 text-sm text-slate-600">
            Enter your email address and we'll send you a password reset link.
        </p>

        @if (session('status'))
            <div class="mt-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">
                    Email address
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                    class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                    placeholder="you@example.com"
                >
            </div>

            <button
                type="submit"
                class="flex w-full justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
            >
                Send password reset link
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Remember your password?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                Back to sign in
            </a>
        </p>
    </div>
</div>