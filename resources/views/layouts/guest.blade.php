<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Purrfect Bites') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Manrope', 'sans-serif'],
                            display: ['Fraunces', 'serif'],
                        },
                        colors: {
                            biscuit: '#f7f2eb',
                            clay: '#d96f32',
                            bark: '#3f2418',
                            moss: '#809671',
                            sand: '#eadfce',
                        },
                        boxShadow: {
                            warm: '0 24px 70px rgba(54, 34, 22, 0.16)',
                        },
                    },
                },
            };
        </script>
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(244,216,182,0.7),_transparent_28%),linear-gradient(180deg,_#fffdf9_0%,_#f7f2eb_42%,_#f1e7da_100%)] font-sans text-stone-900 antialiased">
        <div class="min-h-screen p-4 sm:p-6 lg:p-8">
            <div class="mx-auto grid min-h-[calc(100vh-2rem)] max-w-7xl overflow-hidden rounded-[32px] border border-white/60 bg-white/70 shadow-warm backdrop-blur md:grid-cols-[1.05fr_0.95fr]">
                <section class="relative hidden overflow-hidden bg-[#2f1d14] px-10 py-12 text-white md:flex md:flex-col md:justify-between lg:px-14">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(217,111,50,0.24),_transparent_35%),linear-gradient(180deg,_rgba(255,255,255,0.03),_transparent)]"></div>
                    <div class="relative">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-[#d96f32] to-[#efb06f] text-base font-extrabold shadow-lg">PB</span>
                            <span class="flex flex-col">
                                <span class="text-lg font-extrabold tracking-tight">Purrfect Bites</span>
                                <span class="text-[11px] uppercase tracking-[0.32em] text-white/65">Premium Cat Food</span>
                            </span>
                        </a>
                    </div>

                    <div class="relative max-w-xl">
                        <span class="mb-5 inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.28em] text-white/75">Member Access</span>
                        <h1 class="font-display text-5xl leading-[1.05] text-white lg:text-6xl">Healthier meals. Smoother ordering. A storefront cat parents trust.</h1>
                        <p class="mt-6 max-w-lg text-base leading-8 text-white/72">Access your account to track orders, manage your cart, and keep every refill simple. Admin users can also control products, categories, and checkout operations.</p>

                        <div class="mt-8 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl border border-white/10 bg-white/10 p-4">
                                <p class="text-2xl font-extrabold">24h</p>
                                <p class="mt-1 text-sm text-white/68">Fast dispatch rhythm</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/10 p-4">
                                <p class="text-2xl font-extrabold">4.9/5</p>
                                <p class="mt-1 text-sm text-white/68">Shopper satisfaction</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/10 p-4">
                                <p class="text-2xl font-extrabold">100%</p>
                                <p class="mt-1 text-sm text-white/68">Cat-focused formulas</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative grid gap-3">
                        <div class="rounded-3xl border border-white/10 bg-white/10 px-5 py-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-white/55">Trusted by pet parents</p>
                            <p class="mt-2 text-sm leading-7 text-white/78">Premium dry meals, wet food, and treats arranged in a cleaner e-commerce flow with admin-ready control.</p>
                        </div>
                    </div>
                </section>

                <section class="flex items-center justify-center px-5 py-8 sm:px-8 lg:px-12">
                    <div class="w-full max-w-xl">
                        <div class="mb-8 md:hidden">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-[#d96f32] to-[#efb06f] text-sm font-extrabold text-white shadow-lg">PB</span>
                                <span class="flex flex-col">
                                    <span class="text-base font-extrabold tracking-tight text-[#3f2418]">Purrfect Bites</span>
                                    <span class="text-[11px] uppercase tracking-[0.28em] text-stone-500">Premium Cat Food</span>
                                </span>
                            </a>
                        </div>
                        {{ $slot }}
                    </div>
                </section>
            </div>
        </div>
    </body>
</html>
