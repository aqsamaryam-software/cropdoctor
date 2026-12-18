@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Scan History <span lang="ur" dir="rtl">(فصل کی جانچ کی تاریخ)</span></h1>
    <p class="mt-1 text-gray-600">Review your previous crop photo checks.</p>
    <p class="mt-1 text-gray-600" lang="ur" dir="rtl">اپنی فصل کی پچھلی تصویری جانچ کے نتائج دیکھیں۔</p>
</div>

@if($scans->isEmpty())
    <section class="rounded-xl bg-white p-8 text-center shadow">
        <p class="text-4xl" aria-hidden="true">🌱</p>
        <h2 class="mt-3 text-xl font-semibold text-gray-800">No scans yet <span lang="ur" dir="rtl">(ابھی کوئی جانچ نہیں ہوئی)</span></h2>
        <p class="mt-2 text-gray-600">Your crop checks will appear here after you upload a photo.</p>
        <p class="mt-1 text-gray-600" lang="ur" dir="rtl">تصویر اپ لوڈ کرنے کے بعد آپ کی فصل کی جانچ یہاں دکھائی دے گی۔</p>
        <a href="{{ route('scan.create') }}" class="mt-5 inline-block rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">Start a crop check (فصل کی جانچ شروع کریں)</a>
    </section>
@else
    <div class="space-y-4">
        @foreach($scans as $scan)
            <article class="flex flex-col gap-4 rounded-xl bg-white p-5 shadow sm:flex-row sm:items-center">
                <img src="{{ asset('storage/' . $scan->image_path) }}" alt="{{ ucfirst($scan->crop_type) }} scan photo" class="h-24 w-full rounded-lg object-cover sm:w-32">

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-semibold text-gray-800">{{ $scan->disease_name }}</h2>
                        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $scan->status === 'completed' ? 'bg-green-100 text-green-800' : ($scan->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($scan->status) }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-gray-600">Crop: <span class="capitalize">{{ $scan->crop_type }}</span></p>
                    <p class="mt-1 text-sm text-gray-500">{{ $scan->created_at->format('M j, Y g:i A') }}</p>
                    @if($scan->status === 'completed')
                        <p class="mt-1 text-sm text-gray-600">Detection score: {{ $scan->confidence }}%</p>
                    @endif
                </div>

                <a href="{{ route('scan.result', $scan->id) }}" class="inline-block rounded-lg border border-green-700 px-4 py-2 text-center text-sm font-medium text-green-800 hover:bg-green-50">View result (نتیجہ دیکھیں)</a>
            </article>
        @endforeach
    </div>

    @if($scans->hasPages())
        <div class="mt-6">{{ $scans->links() }}</div>
    @endif
@endif
@endsection
