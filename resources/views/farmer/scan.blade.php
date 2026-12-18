@extends('layouts.app')
@section('content')

<div class="max-w-xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Scan Your Crop <span lang="ur" dir="rtl">(اپنی فصل کی تصویر چیک کریں)</span></h2>
    <p class="text-gray-500 mb-6">Upload a clear photo of the crop leaf. You can use voice to select the crop type.</p>

    <div class="bg-white rounded-xl p-6 shadow">
        <form method="POST" action="{{ route('scan.diagnose') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="crop_type" class="block text-sm font-medium text-gray-700 mb-1">Crop Type <span lang="ur" dir="rtl">(فصل کی قسم)</span></label>
                <select id="crop_type" name="crop_type" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="">Select crop type (فصل منتخب کریں)</option>
                    <option value="tomato" data-voice-aliases="tomato|ٹماٹر">Tomato (ٹماٹر)</option>
                    <option value="potato" data-voice-aliases="potato|آلو">Potato (آلو)</option>
                    <option value="corn" data-voice-aliases="corn|maize|مکئی">Corn / Maize (مکئی)</option>
                    <option value="wheat" data-voice-aliases="wheat|گندم">Wheat (گندم)</option>
                    <option value="rice" data-voice-aliases="rice|چاول">Rice (چاول)</option>
                    <option value="pepper" data-voice-aliases="pepper|چلی|مرچ">Pepper (مرچ)</option>
                    <option value="other" data-voice-aliases="other|دوسری|دیگر">Other (دیگر)</option>
                </select>
                @error('crop_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <label for="voice-language" class="text-sm text-gray-700">Voice language (بولنے کی زبان):</label>
                    <select id="voice-language" class="rounded border border-gray-300 px-2 py-1 text-sm">
                        <option value="ur-PK">Urdu (اردو)</option>
                        <option value="en-US">English</option>
                    </select>
                    <button type="button" data-voice-select="crop_type" data-voice-status="crop-voice-status" class="rounded-lg bg-blue-50 px-3 py-2 text-sm font-medium text-blue-800 hover:bg-blue-100">🎙️ Speak crop (فصل کا نام بولیں)</button>
                </div>
                <p id="crop-voice-status" role="status" aria-live="polite" class="mt-2 text-sm text-gray-600"></p>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Crop Photo <span lang="ur" dir="rtl">(فصل کی تصویر)</span></label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-green-500 transition cursor-pointer" onclick="document.getElementById('imageInput').click()">
                    <input type="file" name="image" id="imageInput" accept="image/*" class="hidden" onchange="previewImage(event)" required>
                    <div id="uploadText">
                        <p class="text-4xl mb-2">📷</p>
                        <p class="text-gray-500 font-medium">Click here to upload crop photo</p>
                        <p class="text-gray-300 text-xs mt-1">JPG, PNG up to 5MB</p>
                    </div>
                    <img id="preview" alt="Selected crop photo preview" class="mx-auto mt-4 max-h-48 rounded-lg hidden">
                </div>
                @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <p class="mb-4 text-xs leading-5 text-gray-500">Voice input uses your browser's speech recognition and may require internet and microphone permission. Your browser may process speech using its speech service. It only selects the crop type; disease checking still uses the uploaded photo.</p>
            <p class="mb-4 text-xs leading-5 text-gray-500" lang="ur" dir="rtl">آواز کی سہولت براؤزر کی اسپیچ ریکگنیشن استعمال کرتی ہے اور انٹرنیٹ و مائیک کی اجازت مانگ سکتی ہے۔ براؤزر آواز کو اپنی اسپیچ سروس سے پروسیس کر سکتا ہے۔ یہ صرف فصل منتخب کرتی ہے؛ بیماری کی جانچ اپ لوڈ کی گئی تصویر سے ہوتی ہے۔</p>

            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 text-lg">🔍 Diagnose My Crop <span lang="ur" dir="rtl">(فصل کی جانچ کریں)</span></button>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const preview = document.getElementById('preview');
    const uploadText = document.getElementById('uploadText');
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');
    uploadText.classList.add('hidden');
}
</script>

@endsection
