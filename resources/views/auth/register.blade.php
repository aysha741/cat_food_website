<x-guest-layout>
    <div class="rounded-[28px] border border-[#eadfce] bg-white/90 p-6 shadow-[0_18px_50px_rgba(54,34,22,0.08)] sm:p-8">
        <div class="mb-8">
            <span class="inline-flex rounded-full bg-[#f8ede2] px-4 py-2 text-[11px] font-extrabold uppercase tracking-[0.28em] text-[#d96f32]">Create Account</span>
            <h2 class="mt-5 font-display text-4xl leading-tight text-[#3f2418]">Join the Purrfect Bites store.</h2>
            <p class="mt-3 max-w-lg text-sm leading-7 text-stone-500">Create your customer profile to save details, place orders faster, and manage every refill from one place.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-bold text-[#3f2418]">Full Name</label>
                <x-text-input id="name" class="block w-full rounded-2xl border-[#eadfce] bg-[#fffdf9] px-4 py-3 text-sm shadow-none focus:border-[#d96f32] focus:ring-[#d96f32]" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-bold text-[#3f2418]">Email Address</label>
                <x-text-input id="email" class="block w-full rounded-2xl border-[#eadfce] bg-[#fffdf9] px-4 py-3 text-sm shadow-none focus:border-[#d96f32] focus:ring-[#d96f32]" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-2 block text-sm font-bold text-[#3f2418]">Password</label>
                    <x-text-input id="password" class="block w-full rounded-2xl border-[#eadfce] bg-[#fffdf9] px-4 py-3 text-sm shadow-none focus:border-[#d96f32] focus:ring-[#d96f32]" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-bold text-[#3f2418]">Confirm Password</label>
                    <x-text-input id="password_confirmation" class="block w-full rounded-2xl border-[#eadfce] bg-[#fffdf9] px-4 py-3 text-sm shadow-none focus:border-[#d96f32] focus:ring-[#d96f32]" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
                </div>
            </div>

            <div class="rounded-3xl border border-[#eadfce] bg-[#fffaf4] px-5 py-4 text-sm leading-7 text-stone-600">
                <p class="font-semibold text-[#3f2418]">What you get</p>
                <ul class="mt-2 space-y-1">
                    <li>Faster checkout for future orders</li>
                    <li>Access to cart and order history</li>
                    <li>A smoother shopping flow across the store</li>
                </ul>
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-[#d96f32] to-[#eaa462] px-6 py-3.5 text-sm font-extrabold uppercase tracking-[0.18em] text-white shadow-[0_16px_34px_rgba(217,111,50,0.28)] transition hover:-translate-y-0.5">
                Create Account
            </button>

            <div class="text-center text-sm text-stone-600">
                Already have an account?
                <a class="font-bold text-[#d96f32] hover:text-[#b8561f]" href="{{ route('login') }}">
                    Sign in
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
