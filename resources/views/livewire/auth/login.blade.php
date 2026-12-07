<div class="flex min-h-screen">
    {{-- Branding panel --}}
    <div class="hidden lg:flex lg:w-1/2 flex-col justify-between bg-slate-900 p-12 text-white">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Bi-POS</h1>
            <p class="mt-2 text-sm text-slate-400">Business Management, Simplified.</p>
        </div>

        <div class="max-w-lg">
            <h2 class="text-4xl font-bold leading-tight">
                Manage your business from one place.
            </h2>
            <p class="mt-6 text-lg leading-8 text-slate-300">
                Track sales, manage inventory, and grow your business with
                a smarter point-of-sale platform.
            </p>
        </div>

        <p class="text-sm text-slate-500">
            &copy; {{ date('Y') }} Bi-POS. All rights reserved.
        </p>
    </div>

    {{-- Login form --}}
    <div class="flex w-full items-center justify-center px-6 py-12 lg:w-1/2">
        <div class="w-full max-w-md">
            <div class="mb-10 lg:hidden">
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Bi-POS</h1>
                <p class="mt-2 text-sm text-slate-500">Business Management, Simplified.</p>
            </div>

            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900">
                    Welcome back
                </h2>
                <p class="mt-2 text-sm text-slate-600">
                    Sign in to your account to continue.
                </p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-6">
                @csrf
                @if (session('status'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
                @endif
                @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
                @endif
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">
                        Email address
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                        class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                        placeholder="you@example.com">
                    @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                        placeholder="Enter your password">
                    @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember" class="flex items-center gap-2 text-sm text-slate-600">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Remember me
                    </label>

                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                        Forgot password?
                    </a>
                </div>

                <button
                    type="submit"
                    class="flex w-full justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Sign in
                </button>
            </form>
            <div class="mt-6 text-center">
                <p class="text-sm text-slate-500">
                    Don't have an account?
                    <a href="{{ route('register') }}"
                        class="font-semibold text-indigo-600 hover:text-indigo-700">
                        Create an account
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>