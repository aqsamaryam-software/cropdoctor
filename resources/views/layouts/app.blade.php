<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CropDoctor - Crop Disease Checks and Crop Suggestions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/voice-assistant.js') }}" defer></script>
</head>
<body class="bg-gray-50 min-h-screen">

    <header class="sticky top-0 z-20 border-b border-gray-100 bg-white/95 shadow-sm backdrop-blur">
        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 lg:px-8" aria-label="Main navigation">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-xl font-extrabold tracking-tight text-gray-900">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-green-700 text-2xl text-white" aria-hidden="true">🌿</span>
                <span>CropDoctor</span>
            </a>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a href="{{ route('scan.create') }}" class="rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2">+ New Scan</a>
                <a href="{{ route('crop-recommendation.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2">Crop Recommendations</a>
                <a href="{{ route('scan.history') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2">History</a>
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2" aria-label="About Aqsa Maryam">{{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-green-700 px-4 py-2 text-sm font-bold text-green-800 transition hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2">Logout</button>
                </form>
            </div>
        </nav>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

</body>
</html>
