@extends('layouts.app')
@section('content')

<section class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-green-800 via-green-700 to-emerald-600 px-6 py-8 text-white shadow-xl md:px-10 md:py-10">
    <div class="pointer-events-none absolute -left-12 -top-16 h-64 w-64 rounded-full border-[28px] border-white/10"></div>
    <div class="relative grid items-center gap-8 md:grid-cols-[1.1fr_0.9fr]">
        <div class="max-w-3xl">
            <p class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-sm font-semibold text-green-50 ring-1 ring-white/20">
                <span aria-hidden="true">🌱</span> Your farm companion
            </p>
            <h1 class="text-3xl font-bold tracking-tight md:text-4xl">Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="mt-3 max-w-2xl text-base leading-7 text-green-50 md:text-lg">Check crop photos and explore general crop suggestions for your soil, season, and water availability.</p>
            <a href="{{ route('scan.create') }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 font-bold text-green-800 shadow-lg transition hover:-translate-y-0.5 hover:bg-green-50 focus:outline-none focus:ring-4 focus:ring-white/40">
                <span aria-hidden="true">🔍</span> Scan My Crop
            </a>
        </div>
        <figure class="relative">
            <img src="{{ asset('images/farmers-in-field.png') }}" alt="Local farmers inspecting a green crop field" class="aspect-[718/426] w-full rounded-2xl object-cover shadow-lg ring-1 ring-white/30">
            <figcaption class="absolute bottom-3 left-3 rounded-lg bg-black/55 px-3 py-2 text-sm font-semibold text-white">Supporting farmers, one field at a time</figcaption>
        </figure>
    </div>
</section>

<section class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-3" aria-label="Your farmer tools">
    <article class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Your activity</p>
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-green-50 text-xl" aria-hidden="true">📷</span>
        </div>
        <p class="mt-3 text-4xl font-bold text-green-700">{{ $totalScans }}</p>
        <p class="mt-1 text-gray-600">Total crop checks</p>
    </article>
    <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Easy to use</p>
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-xl" aria-hidden="true">🎙️</span>
        </div>
        <p class="mt-3 text-2xl font-bold text-blue-800">Voice support</p>
        <p class="mt-1 text-gray-600">English and Urdu</p>
    </article>
    <article class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Made for farmers</p>
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-50 text-xl" aria-hidden="true">🌾</span>
        </div>
        <p class="mt-3 text-4xl font-bold text-amber-700">2</p>
        <p class="mt-1 text-gray-600">Helpful crop tools</p>
    </article>
</section>

<a href="{{ route('crop-recommendation.index') }}" class="group mb-8 flex flex-col gap-5 rounded-2xl border border-green-100 bg-gradient-to-r from-lime-50 to-emerald-50 p-6 shadow-sm transition hover:border-green-200 hover:shadow-md sm:flex-row sm:items-center sm:justify-between md:p-8">
    <div class="flex items-start gap-4">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-2xl shadow-sm" aria-hidden="true">🌿</span>
        <div>
            <h2 class="text-xl font-bold text-green-950">Choose crops for your soil</h2>
            <p class="mt-2 max-w-2xl leading-6 text-green-800">Get general crop suggestions based on your soil, season, and water availability.</p>
        </div>
    </div>
    <span class="inline-flex shrink-0 items-center justify-center rounded-xl bg-green-700 px-5 py-3 text-center font-bold text-white transition group-hover:bg-green-800">Explore recommendations <span class="ml-2" aria-hidden="true">→</span></span>
</a>

<section class="mb-8 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm md:p-8">
    <div class="max-w-2xl">
        <p class="text-sm font-bold uppercase tracking-wide text-green-700">A simple guide</p>
        <h2 class="mt-2 text-2xl font-bold text-gray-900">Getting started is easy</h2>
        <p class="mt-2 leading-6 text-gray-600">Choose the tool that matches what you want to find out, then follow the steps on screen.</p>
    </div>
    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="rounded-xl bg-green-50 p-5">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-green-700 font-bold text-white">1</span>
            <h3 class="mt-4 font-bold text-gray-900">Check a crop photo</h3>
            <p class="mt-2 text-sm leading-6 text-gray-600">Open Scan My Crop, choose the crop type, and upload a clear leaf photo. Voice input can help select the crop.</p>
        </article>
        <article class="rounded-xl bg-blue-50 p-5">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-blue-700 font-bold text-white">2</span>
            <h3 class="mt-4 font-bold text-gray-900">Get soil-based suggestions</h3>
            <p class="mt-2 text-sm leading-6 text-gray-600">Choose your soil, season, and water availability to see general crop suggestions in English and Urdu.</p>
        </article>
        <article class="rounded-xl bg-amber-50 p-5">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-amber-600 font-bold text-white">3</span>
            <h3 class="mt-4 font-bold text-gray-900">Review and verify</h3>
            <p class="mt-2 text-sm leading-6 text-gray-600">Read or listen to the result, then confirm important crop or treatment decisions with a local agriculture expert.</p>
        </article>
    </div>
</section>

<section class="mb-8 grid gap-6 md:grid-cols-2">
    <article class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm md:p-7">
        <div class="flex items-center gap-3">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-green-50 text-xl" aria-hidden="true">📸</span>
            <h2 class="text-xl font-bold text-gray-900">Tips for a clearer crop photo</h2>
        </div>
        <ul class="mt-5 space-y-3 text-sm leading-6 text-gray-600">
            <li class="flex gap-3"><span class="font-bold text-green-700">✓</span><span>Take the photo in good natural light.</span></li>
            <li class="flex gap-3"><span class="font-bold text-green-700">✓</span><span>Focus on one affected leaf and keep it steady.</span></li>
            <li class="flex gap-3"><span class="font-bold text-green-700">✓</span><span>Keep the leaf and its visible symptoms in the frame.</span></li>
            <li class="flex gap-3"><span class="font-bold text-green-700">✓</span><span>Choose the correct crop type before uploading.</span></li>
        </ul>
        <a href="{{ route('scan.create') }}" class="mt-5 inline-flex rounded-lg bg-green-700 px-4 py-2 font-semibold text-white transition hover:bg-green-800">Upload a crop photo</a>
    </article>

    <article class="rounded-2xl border border-amber-200 bg-amber-50 p-6 shadow-sm md:p-7">
        <div class="flex items-center gap-3">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-white text-xl" aria-hidden="true">🌦️</span>
            <h2 class="text-xl font-bold text-amber-950">A helpful reminder</h2>
        </div>
        <p class="mt-4 leading-7 text-amber-950">Crop suitability depends on more than soil type. Local weather, soil test results, crop variety, planting time, and available water can all affect the outcome.</p>
        <p class="mt-3 leading-7 text-amber-950" lang="ur" dir="rtl">فصل کی موزونیت صرف مٹی کی قسم پر منحصر نہیں ہوتی۔ مقامی موسم، مٹی کے ٹیسٹ، فصل کی قسم، کاشت کا وقت اور پانی کی دستیابی بھی نتیجے پر اثر انداز ہوتے ہیں۔</p>
        <a href="{{ route('crop-recommendation.index') }}" class="mt-5 inline-flex rounded-lg border border-amber-700 px-4 py-2 font-semibold text-amber-900 transition hover:bg-amber-100">Explore crop suggestions</a>
    </article>
</section>

<section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-5 md:px-7">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Recent crop checks</h2>
            <p class="mt-1 text-sm text-gray-500">A quick look at your latest activity</p>
        </div>
        @if($recentScans->count() > 0)
            <a href="{{ route('scan.history') }}" class="rounded-lg px-3 py-2 text-sm font-bold text-green-800 transition hover:bg-green-50">View all history <span aria-hidden="true">→</span></a>
        @endif
    </div>

    @if($recentScans->count() > 0)
        <div class="divide-y divide-gray-100 px-6 md:px-7">
            @foreach($recentScans as $scan)
                <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Scanned crop" class="h-14 w-14 shrink-0 rounded-xl object-cover ring-1 ring-gray-200">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-gray-900">{{ $scan->disease_name }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ ucfirst($scan->crop_type) }} <span aria-hidden="true">·</span> {{ $scan->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full px-3 py-1 text-xs font-bold {{ $scan->status === 'completed' ? 'bg-green-50 text-green-800' : ($scan->status === 'pending' ? 'bg-amber-50 text-amber-800' : 'bg-red-50 text-red-800') }}">
                        <span class="h-2 w-2 rounded-full {{ $scan->status === 'completed' ? 'bg-green-500' : ($scan->status === 'pending' ? 'bg-amber-500' : 'bg-red-500') }}" aria-hidden="true"></span>
                        {{ ucfirst($scan->status) }}
                    </span>
                </div>
            @endforeach
        </div>
    @else
        <div class="px-6 py-10 text-center md:px-7">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-2xl" aria-hidden="true">🌱</span>
            <h3 class="mt-4 font-bold text-gray-900">No crop checks yet</h3>
            <p class="mt-1 text-sm text-gray-500">Upload your first crop photo to get started.</p>
            <a href="{{ route('scan.create') }}" class="mt-4 inline-flex rounded-lg bg-green-700 px-4 py-2 font-semibold text-white transition hover:bg-green-800">Start your first scan</a>
        </div>
    @endif
</section>

@endsection
