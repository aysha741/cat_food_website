<x-guest-layout>
    <div class="rounded-[28px] border border-[#eadfce] bg-white/90 p-6 shadow-[0_18px_50px_rgba(54,34,22,0.08)] sm:p-8">
        <div class="mb-8">
            <span class="inline-flex rounded-full bg-[#f8ede2] px-4 py-2 text-[11px] font-extrabold uppercase tracking-[0.28em] text-[#d96f32]">Welcome Back</span>
            <h2 class="mt-5 font-display text-4xl leading-tight text-[#3f2418]">Sign in to your account.</h2>
            <p class="mt-3 max-w-lg text-sm leading-7 text-stone-500">Access your saved cart, review orders, and continue shopping with a cleaner premium store experience.</p>
        </div>

        <x-auth-session-status class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-bold text-[#3f2418]">Email Address</label>
                <x-text-input id="email" class="block w-full rounded-2xl border-[#eadfce] bg-[#fffdf9] px-4 py-3 text-sm shadow-none focus:border-[#d96f32] focus:ring-[#d96f32]" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between gap-4">
                    <label for="password" class="block text-sm font-bold text-[#3f2418]">Password</label>
                    @if (Route::has('password.request'))
                        <a class="text-sm font-semibold text-[#d96f32] transition hover:text-[#b8561f]" href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <x-text-input id="password" class="block w-full rounded-2xl border-[#eadfce] bg-[#fffdf9] px-4 py-3 text-sm shadow-none focus:border-[#d96f32] focus:ring-[#d96f32]" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
            </div>

            <label for="remember_me" class="flex items-center gap-3 rounded-2xl border border-[#eadfce] bg-[#fcf7f1] px-4 py-3 text-sm text-stone-600">
                <input id="remember_me" type="checkbox" class="rounded border-[#d8c7b0] text-[#d96f32] shadow-sm focus:ring-[#d96f32]" name="remember">
                <span>Keep me signed in on this device</span>
            </label>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-[#d96f32] to-[#eaa462] px-6 py-3.5 text-sm font-extrabold uppercase tracking-[0.18em] text-white shadow-[0_16px_34px_rgba(217,111,50,0.28)] transition hover:-translate-y-0.5">
                Log In
            </button>

            <div class="rounded-3xl border border-[#eadfce] bg-[#fffaf4] px-5 py-4 text-sm text-stone-600">
                <p class="font-semibold text-[#3f2418]">Need an account?</p>
                <p class="mt-1">Create one to place orders, manage shipping details, and access a smoother checkout flow.</p>
                <a href="{{ route('register') }}" class="mt-3 inline-flex font-bold text-[#d96f32] hover:text-[#b8561f]">Create account</a>
            </div>
        </form>
    </div>
</x-guest-layout>
