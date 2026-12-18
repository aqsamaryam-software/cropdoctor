<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Aqsa Maryam | CropDoctor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <nav class="bg-green-700 px-6 py-4 text-white shadow">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold">🌿 CropDoctor</a>
            <a href="{{ route('dashboard') }}" class="rounded bg-green-900 px-4 py-2 text-sm">Back to dashboard</a>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-10">
        <section class="rounded-2xl bg-white p-8 shadow md:p-12">
            <p class="font-semibold uppercase tracking-wide text-green-700">About the creator</p>
            <h1 class="mt-3 text-3xl font-bold md:text-4xl">Aqsa Maryam</h1>
            <p class="mt-4 max-w-3xl text-lg leading-8 text-gray-600">
                Aqsa Maryam is a Software Engineering student at Ghazi University and a web developer who enjoys turning ideas into practical digital experiences.
            </p>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <article class="rounded-xl bg-green-50 p-6">
                    <h2 class="text-xl font-semibold text-green-900">Development</h2>
                    <p class="mt-2 leading-7 text-green-900">She is building web applications with Laravel, PHP, Blade, and responsive front-end technologies.</p>
                </article>
                <article class="rounded-xl bg-blue-50 p-6">
                    <h2 class="text-xl font-semibold text-blue-900">Areas of interest</h2>
                    <p class="mt-2 leading-7 text-blue-900">Her learning interests also include cybersecurity, prompt engineering, digital marketing, and communication.</p>
                </article>
            </div>

            <section class="mt-10">
                <h2 class="text-2xl font-bold">Selected projects</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    <article class="rounded-xl border border-gray-200 p-5">
                        <h3 class="font-semibold">Crop Disease Detection</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-600">A Laravel web app for crop photo checks and soil-based crop suggestions.</p>
                        <a class="mt-4 inline-block text-sm font-semibold text-green-700 underline" href="https://github.com/aqsamaryam-software/Crop-Disease-Detection-Website" target="_blank" rel="noopener noreferrer">View project on GitHub</a>
                    </article>
                    <article class="rounded-xl border border-gray-200 p-5">
                        <h3 class="font-semibold">Ecommerce Shop Website</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-600">A Laravel shop project with an admin panel for products and orders.</p>
                        <a class="mt-4 inline-block text-sm font-semibold text-green-700 underline" href="https://github.com/aqsamaryam-software/-Ecommerce-Shop-Website" target="_blank" rel="noopener noreferrer">View project on GitHub</a>
                    </article>
                    <article class="rounded-xl border border-gray-200 p-5">
                        <h3 class="font-semibold">Mutton Shop Website</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-600">A practice web application for developing backend and product-flow skills.</p>
                        <a class="mt-4 inline-block text-sm font-semibold text-green-700 underline" href="https://github.com/aqsamaryam-software/Khalid-mizail-Mutton-Shop-Website" target="_blank" rel="noopener noreferrer">View project on GitHub</a>
                    </article>
                </div>
            </section>

            <div class="mt-10 flex flex-wrap gap-3">
                <a href="https://aqsamaryam.me/" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">Visit portfolio</a>
                <a href="https://github.com/aqsamaryam-software" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-gray-300 px-5 py-3 font-semibold text-gray-700 hover:bg-gray-50">GitHub profile</a>
            </div>
        </section>
    </main>
</body>
</html>
