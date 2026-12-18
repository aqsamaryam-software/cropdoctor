<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CropDoctor helps farmers check crop photos and explore general soil-based crop suggestions in English and Urdu.">
    <title>CropDoctor | Practical crop tools for farmers</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-50 text-gray-900 antialiased">
    <header class="sticky top-0 z-20 border-b border-gray-100 bg-white/95 shadow-sm backdrop-blur">
        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 lg:px-8" aria-label="Main navigation">
            <a href="{{ url('/') }}" class="flex items-center gap-3 text-xl font-extrabold tracking-tight text-gray-900">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-green-700 text-2xl text-white" aria-hidden="true">🌿</span>
                <span>CropDoctor</span>
            </a>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a href="#tools" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800">Farmer tools</a>
                <a href="#how-it-works" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800">How it works</a>
                <a href="#pricing" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800">Pricing</a>
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800">About</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg border border-green-700 px-4 py-2 text-sm font-bold text-green-800 hover:bg-green-50">My dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-bold text-gray-700 hover:bg-gray-100">Sign in</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-green-800">Get started</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="relative isolate overflow-hidden bg-green-950">
            <img src="{{ asset('images/farmers-in-field.png') }}" alt="Farmers inspecting crops in a green field" class="absolute inset-0 -z-20 h-full w-full object-cover">
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/80 via-green-950/75 to-green-950/45"></div>
            <div class="mx-auto grid min-h-[620px] max-w-7xl items-center gap-12 px-5 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:px-8 lg:py-20">
                <div class="max-w-3xl text-white">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-sm font-semibold text-green-50 backdrop-blur">
                        <span aria-hidden="true">🌾</span> Practical tools for everyday farming
                    </p>
                    <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">A little more support for every growing season.</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-green-50 sm:text-xl">Check a crop photo and explore general crop suggestions based on soil, season, and available water—all in one farmer-friendly place.</p>
                    <p class="mt-3 text-base text-green-100" lang="ur" dir="rtl">فصل کی تصویر چیک کریں اور زمین، موسم اور پانی کے مطابق عمومی فصلوں کی تجاویز دیکھیں۔</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('scan.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-6 py-3.5 font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-green-500"><span aria-hidden="true">📷</span> Check a crop photo</a>
                            <a href="{{ route('crop-recommendation.index') }}" class="inline-flex items-center rounded-xl bg-white px-6 py-3.5 font-bold text-green-900 shadow-lg transition hover:-translate-y-0.5 hover:bg-green-50">Explore crop suggestions</a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-6 py-3.5 font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-green-500"><span aria-hidden="true">🌱</span> Get started</a>
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-xl bg-white px-6 py-3.5 font-bold text-green-900 shadow-lg transition hover:-translate-y-0.5 hover:bg-green-50">Sign in</a>
                        @endauth
                    </div>
                    <p class="mt-5 text-sm text-green-100">English and Urdu guidance · Voice-assisted choices</p>
                </div>

                <aside class="mx-auto w-full max-w-xl rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-black/10 sm:p-8" aria-label="CropDoctor farmer tools">
                    <div class="text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-3xl" aria-hidden="true">🌱</span>
                        <h2 class="mt-4 text-2xl font-bold text-gray-900">What would you like help with?</h2>
                        <p class="mt-2 text-gray-600">Choose a tool to get started.</p>
                    </div>
                    <div class="mt-6 space-y-3">
                        <a href="@auth{{ route('scan.create') }}@else{{ route('login') }}@endauth" class="group flex items-center gap-4 rounded-2xl border border-green-100 p-4 transition hover:border-green-300 hover:bg-green-50">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-green-100 text-2xl" aria-hidden="true">📷</span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-bold text-gray-900">Check a crop photo</span>
                                <span class="mt-1 block text-sm text-gray-600">Upload a clear photo of a crop leaf.</span>
                            </span>
                            <span class="text-xl font-bold text-green-700 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                        </a>
                        <a href="@auth{{ route('crop-recommendation.index') }}@else{{ route('login') }}@endauth" class="group flex items-center gap-4 rounded-2xl border border-amber-100 p-4 transition hover:border-amber-300 hover:bg-amber-50">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-amber-100 text-2xl" aria-hidden="true">🌾</span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-bold text-gray-900">Find crops for your soil</span>
                                <span class="mt-1 block text-sm text-gray-600">Choose soil, season, and water availability.</span>
                            </span>
                            <span class="text-xl font-bold text-amber-700 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                        </a>
                    </div>
                    <div class="mt-5 rounded-xl bg-gray-50 px-4 py-3 text-sm text-gray-600">
                        <p><span class="font-bold text-gray-800">A helpful starting point.</span> Suggestions are general guidance, not a guarantee or a substitute for local agricultural advice.</p>
                        <p class="mt-2 text-right" lang="ur" dir="rtl">یہ عمومی رہنمائی ہے، پیداوار کی ضمانت یا مقامی زرعی مشورے کا متبادل نہیں۔</p>
                    </div>
                </aside>
            </div>
        </section>

        <section id="tools" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-sm font-bold uppercase tracking-wider text-green-700">Made to be useful</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Useful tools, without the guesswork.</h2>
                <p class="mt-4 text-lg leading-7 text-gray-600">Start with the crop or field question you have today. You can use voice-assisted input in English or Urdu.</p>
            </div>
            <div class="mt-9 grid gap-5 md:grid-cols-2">
                <article class="rounded-2xl border border-green-100 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-3xl" aria-hidden="true">🔍</span>
                    <h3 class="mt-5 text-xl font-bold text-gray-900">Crop photo check</h3>
                    <p class="mt-2 leading-7 text-gray-600">Upload a crop image and select its crop type to receive a basic image-based estimate and next-step guidance.</p>
                    <a href="@auth{{ route('scan.create') }}@else{{ route('login') }}@endauth" class="mt-5 inline-flex font-bold text-green-800 hover:text-green-600">Open photo check <span class="ml-2" aria-hidden="true">→</span></a>
                </article>
                <article class="rounded-2xl border border-amber-100 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-amber-50 text-3xl" aria-hidden="true">🌱</span>
                    <h3 class="mt-5 text-xl font-bold text-gray-900">Soil-based crop suggestions</h3>
                    <p class="mt-2 leading-7 text-gray-600">Select your soil type, growing season, and water availability to see general crop options in English and Urdu.</p>
                    <a href="@auth{{ route('crop-recommendation.index') }}@else{{ route('login') }}@endauth" class="mt-5 inline-flex font-bold text-green-800 hover:text-green-600">Explore suggestions <span class="ml-2" aria-hidden="true">→</span></a>
                </article>
            </div>
        </section>

        <section id="how-it-works" class="border-y border-green-100 bg-green-50/70">
            <div class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold uppercase tracking-wider text-green-700">Simple to use</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Start with three simple steps.</h2>
                </div>
                <div class="mt-10 grid gap-5 md:grid-cols-3">
                    <article class="rounded-2xl bg-white p-6 shadow-sm">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-green-700 text-lg font-bold text-white">1</span>
                        <h3 class="mt-4 text-lg font-bold">Choose a tool</h3>
                        <p class="mt-2 leading-6 text-gray-600">Check a crop photo or get crop suggestions for your soil.</p>
                    </article>
                    <article class="rounded-2xl bg-white p-6 shadow-sm">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-green-700 text-lg font-bold text-white">2</span>
                        <h3 class="mt-4 text-lg font-bold">Add the details</h3>
                        <p class="mt-2 leading-6 text-gray-600">Upload a photo or select soil, season, and water. Voice input can help with selections.</p>
                    </article>
                    <article class="rounded-2xl bg-white p-6 shadow-sm">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-green-700 text-lg font-bold text-white">3</span>
                        <h3 class="mt-4 text-lg font-bold">Review the guidance</h3>
                        <p class="mt-2 leading-6 text-gray-600">Use the result as a starting point and verify important decisions with a local agriculture expert.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="pricing" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-bold uppercase tracking-wider text-green-700">Simple, transparent pricing</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Start free, then choose a plan.</h2>
                <p class="mt-4 text-lg leading-7 text-gray-600">Proposed pricing: your first month is free, followed by the plans below in Pakistani rupees.</p>
                <p class="mt-2 text-gray-600" lang="ur" dir="rtl">مجوزہ قیمتیں: پہلا مہینہ مفت، اس کے بعد منصوبوں کی قیمت پاکستانی روپے میں ہوگی۔</p>
            </div>

            <div class="mx-auto mt-10 grid max-w-7xl gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <article class="flex flex-col rounded-2xl border-2 border-green-600 bg-green-50 p-6 shadow-sm">
                    <span class="inline-flex w-fit rounded-full bg-green-100 px-3 py-1 text-sm font-bold text-green-800">Proposed: first month free</span>
                    <h3 class="mt-5 text-xl font-extrabold text-gray-900">Free trial</h3>
                    <p class="mt-3 flex items-baseline gap-2 text-gray-900">
                        <span class="text-3xl font-extrabold">PKR 0</span>
                        <span class="text-gray-600">/ first month</span>
                    </p>
                    <p class="mt-4 flex-1 leading-6 text-gray-600">Planned introductory offer for new users. Current project features remain free for now.</p>
                    @auth
                        <a href="{{ route('dashboard') }}" class="mt-6 inline-flex justify-center rounded-xl bg-green-700 px-4 py-3 font-bold text-white transition hover:bg-green-800">Go to dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="mt-6 inline-flex justify-center rounded-xl bg-green-700 px-4 py-3 font-bold text-white transition hover:bg-green-800">Create an account</a>
                    @endauth
                </article>
                @foreach ([
                    ['name' => 'Basic', 'price' => '500'],
                    ['name' => 'Standard', 'price' => '1,000'],
                    ['name' => 'Premium', 'price' => '2,000'],
                ] as $plan)
                    <article class="flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                        <span class="inline-flex w-fit rounded-full bg-amber-100 px-3 py-1 text-sm font-bold text-amber-800">Coming soon</span>
                        <h3 class="mt-5 text-xl font-extrabold text-gray-900">{{ $plan['name'] }}</h3>
                        <p class="mt-3 flex items-baseline gap-2 text-gray-900">
                            <span class="text-3xl font-extrabold">PKR {{ $plan['price'] }}</span>
                            <span class="text-gray-600">/ month</span>
                        </p>
                        <p class="mt-4 flex-1 leading-6 text-gray-600">Planned monthly plan. Details and sign-up will be available when paid plans launch.</p>
                    </article>
                @endforeach
            </div>
            <p class="mx-auto mt-8 max-w-3xl text-center text-sm leading-6 text-gray-500">Prices are proposed for display only. Paid subscriptions and payment processing are not enabled; current project features remain free. Crop checks and recommendations are educational starting points, not confirmed diagnoses or guaranteed farming outcomes.</p>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-14 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-gray-900 px-7 py-9 text-white md:flex-row md:items-center md:px-10">
                <div>
                    <h2 class="text-2xl font-bold">Ready to explore CropDoctor?</h2>
                    <p class="mt-2 text-gray-300">Create an account to use the farmer tools and keep track of your crop checks.</p>
                </div>
                @auth
                    <a href="{{ route('dashboard') }}" class="shrink-0 rounded-xl bg-white px-5 py-3 font-bold text-green-900 hover:bg-green-50">Go to dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="shrink-0 rounded-xl bg-green-600 px-5 py-3 font-bold text-white hover:bg-green-500">Create free account</a>
                @endauth
            </div>
        </section>
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-sm text-gray-600 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p>© {{ date('Y') }} CropDoctor. Practical crop tools for farmers.</p>
            <div class="flex gap-4">
                <a href="{{ route('about') }}" class="font-semibold hover:text-green-800">About Aqsa Maryam</a>
                <a href="https://github.com/aqsamaryam-software/Crop-Disease-Detection-Website" class="font-semibold hover:text-green-800" target="_blank" rel="noopener noreferrer">GitHub</a>
            </div>
        </div>
    </footer>
</body>
</html>
