@extends('layouts.app')
@section('content')

<div class="max-w-xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Diagnosis Result <span lang="ur" dir="rtl">(تشخیص کا نتیجہ)</span></h2>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Uploaded crop" class="w-full h-56 object-cover">

        <div class="p-6">
            @if($scan->status === 'completed')
                <div class="mb-4 p-4 bg-red-50 rounded-lg">
                    <p class="text-xs text-gray-400 uppercase mb-1">Detected Disease (شناخت شدہ بیماری)</p>
                    <p class="text-xl font-bold text-red-600">{{ $scan->disease_name }}</p>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-gray-400 uppercase mb-2">Detection score (جانچ کا اسکور)</p>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="bg-green-500 h-4 rounded-full text-center" style="width: {{ $scan->confidence }}%"></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ $scan->confidence }}% match (مطابقت)</p>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-gray-400 uppercase mb-1">Crop Type (فصل کی قسم)</p>
                    <p class="text-gray-700 capitalize font-medium">{{ $scan->crop_type }}</p>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <p class="text-xs text-gray-400 uppercase mb-2">✅ Suggested next step (تجویز کردہ حل)</p>
                    <p class="text-gray-700 leading-relaxed">{{ $scan->solution }}</p>
                </div>

                <div class="mb-4 flex flex-wrap gap-2">
                    <button type="button" data-speak-text="{{ 'Detected disease: ' . $scan->disease_name . '. Crop: ' . $scan->crop_type . '. Suggested next step: ' . $scan->solution }}" data-speak-language="en-US" class="rounded-lg bg-blue-50 px-4 py-2 text-sm font-medium text-blue-800 hover:bg-blue-100">🔊 Listen to result (English)</button>
                    <button type="button" data-stop-speaking class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700">Stop</button>
                </div>
                <p class="mb-4 text-xs leading-5 text-gray-500">This is a basic image-based estimate, not an AI model or a confirmed diagnosis. Ask a local agriculture expert before treatment.</p>
                <p class="mb-4 text-xs leading-5 text-gray-500" lang="ur" dir="rtl">یہ تصویر کی بنیاد پر ایک ابتدائی اندازہ ہے، AI ماڈل یا حتمی تشخیص نہیں۔ علاج سے پہلے مقامی زرعی ماہر سے مشورہ کریں۔</p>
            @elseif($scan->status === 'pending')
                <div class="text-center py-6">
                    <p class="text-4xl mb-3">⏳</p>
                    <p class="text-yellow-600 font-medium text-lg">Still checking your crop... (فصل کی جانچ جاری ہے)</p>
                    <p class="text-gray-400 text-sm mt-2">Please refresh the page in a few seconds (چند سیکنڈ بعد صفحہ تازہ کریں)</p>
                </div>
            @else
                <div class="text-center py-6">
                    <p class="text-4xl mb-3">❌</p>
                    <p class="text-red-500 font-medium text-lg">Diagnosis failed (جانچ ناکام ہوئی)</p>
                    <p class="text-gray-400 text-sm mt-2">Please try a clear JPG or PNG crop photo. (فصل کی صاف JPG یا PNG تصویر کے ساتھ دوبارہ کوشش کریں۔)</p>
                </div>
            @endif

            <div class="flex gap-3 mt-6">
                <a href="{{ route('scan.create') }}" class="flex-1 bg-green-600 text-white py-3 rounded-lg text-center font-medium hover:bg-green-700">🔍 Scan Again (دوبارہ تصویر دیں)</a>
                <a href="{{ route('scan.history') }}" class="flex-1 border border-gray-300 text-gray-600 py-3 rounded-lg text-center font-medium hover:bg-gray-50">📋 View History (پچھلی جانچ)</a>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="text-green-600 text-sm hover:underline">← Back to Dashboard (واپس ڈیش بورڈ پر)</a>
            </div>
        </div>
    </div>
</div>
@endsection
