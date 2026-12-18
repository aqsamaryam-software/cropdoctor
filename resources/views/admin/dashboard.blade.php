@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Administrator dashboard</h1>
    <p class="mt-1 text-gray-600">Review CropDoctor activity and manage the disease reference list.</p>
</div>

<section class="mb-8 grid gap-4 sm:grid-cols-3" aria-label="Site totals">
    <article class="rounded-xl bg-white p-5 shadow"><p class="text-sm text-gray-500">Total crop checks</p><p class="mt-2 text-3xl font-bold text-green-700">{{ $totalScans }}</p></article>
    <article class="rounded-xl bg-white p-5 shadow"><p class="text-sm text-gray-500">Farmer accounts</p><p class="mt-2 text-3xl font-bold text-green-700">{{ $totalFarmers }}</p></article>
    <article class="rounded-xl bg-white p-5 shadow"><p class="text-sm text-gray-500">Disease references</p><p class="mt-2 text-3xl font-bold text-green-700">{{ $totalDiseases }}</p></article>
</section>

<section class="mb-8 rounded-xl bg-white p-6 shadow">
    <h2 class="text-xl font-bold text-gray-800">Add disease reference</h2>
    <form method="POST" action="{{ route('diseases.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
        @csrf
        <div><label for="name" class="mb-1 block font-medium">Name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 p-3"></div>
        <div><label for="crop_type" class="mb-1 block font-medium">Crop type</label><input id="crop_type" name="crop_type" value="{{ old('crop_type') }}" required maxlength="100" class="w-full rounded-lg border border-gray-300 p-3"></div>
        <div><label for="severity" class="mb-1 block font-medium">Severity</label><select id="severity" name="severity" required class="w-full rounded-lg border border-gray-300 p-3"><option value="">Select severity</option><option value="low">Low</option><option value="medium">Medium</option><option value="high">High</option></select></div>
        <div><label for="description" class="mb-1 block font-medium">Description</label><textarea id="description" name="description" required class="w-full rounded-lg border border-gray-300 p-3">{{ old('description') }}</textarea></div>
        <div><label for="solution" class="mb-1 block font-medium">Suggested next step</label><textarea id="solution" name="solution" required class="w-full rounded-lg border border-gray-300 p-3">{{ old('solution') }}</textarea></div>
        <div><label for="prevention" class="mb-1 block font-medium">Prevention (optional)</label><textarea id="prevention" name="prevention" class="w-full rounded-lg border border-gray-300 p-3">{{ old('prevention') }}</textarea></div>
        <div class="sm:col-span-2"><button type="submit" class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">Add disease reference</button></div>
    </form>
</section>

<section class="mb-8 rounded-xl bg-white p-6 shadow">
    <h2 class="text-xl font-bold text-gray-800">Disease references</h2>
    @forelse($diseases as $disease)
        <article class="flex flex-col gap-3 border-b py-4 sm:flex-row sm:items-start sm:justify-between">
            <div><h3 class="font-semibold">{{ $disease->name }} <span class="font-normal text-gray-500">({{ ucfirst($disease->crop_type) }})</span></h3><p class="mt-1 text-sm text-gray-600">{{ $disease->description }}</p><p class="mt-1 text-sm text-gray-600">Severity: {{ ucfirst($disease->severity) }}</p></div>
            <form method="POST" action="{{ route('diseases.destroy', $disease) }}" onsubmit="return confirm('Delete this disease reference?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Delete</button></form>
        </article>
    @empty
        <p class="mt-3 text-gray-600">No disease references have been added.</p>
    @endforelse
</section>

<section class="rounded-xl bg-white p-6 shadow">
    <h2 class="text-xl font-bold text-gray-800">Recent crop checks</h2>
    @forelse($recentScans as $scan)
        <article class="flex flex-col gap-2 border-b py-4 sm:flex-row sm:items-center sm:justify-between">
            <div><p class="font-semibold">{{ $scan->disease_name }} <span class="font-normal text-gray-500">({{ ucfirst($scan->crop_type) }})</span></p><p class="text-sm text-gray-600">{{ $scan->user?->name ?? 'Deleted account' }} · {{ $scan->created_at->diffForHumans() }}</p></div>
            <span class="text-sm text-gray-600">{{ ucfirst($scan->status) }}</span>
        </article>
    @empty
        <p class="mt-3 text-gray-600">No crop checks yet.</p>
    @endforelse
</section>
@endsection