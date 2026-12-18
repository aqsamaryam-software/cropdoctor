@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Soil-Based Crop Recommendation <span lang="ur" dir="rtl">| زمین کے مطابق فصل کی تجویز</span></h1>
    <p class="mt-1 text-gray-600">Choose your soil, growing season, and available water to see general crop suggestions.</p>
    <p class="mt-1 text-gray-600" lang="ur" dir="rtl">اپنی زمین، موسم اور پانی کی دستیابی منتخب کریں تاکہ فصلوں کی عمومی تجاویز دیکھی جا سکیں۔</p>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('crop-recommendation.recommend') }}" class="rounded-xl bg-white p-6 shadow">
        @csrf

        <div class="mb-4">
            <label for="soil_type" class="mb-2 block font-medium text-gray-700">Soil type <span lang="ur" dir="rtl">(مٹی کی قسم)</span></label>
            <select id="soil_type" name="soil_type" required class="w-full rounded-lg border border-gray-300 p-3">
                <option value="">Select soil type (مٹی کی قسم منتخب کریں)</option>
                <option value="sandy" data-voice-aliases="sandy|sand|ریتلی|ریت والی">Sandy (ریتلی)</option>
                <option value="clay" data-voice-aliases="clay|چکنی|چکنی مٹی">Clay (چکنی)</option>
                <option value="loamy" data-voice-aliases="loamy|loam|میرا|میرا مٹی">Loamy (میرا)</option>
                <option value="silt" data-voice-aliases="silty|silt|گاد والی|گاد">Silty (گاد والی)</option>
                <option value="sandy_loam" data-voice-aliases="sandy loam|ریتلی میرا|ریتلی اور میرا">Sandy loam (ریتلی میرا)</option>
            </select>
            @error('soil_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            <button type="button" data-voice-select="soil_type" data-voice-status="soil-voice-status" class="mt-2 rounded-lg bg-blue-50 px-3 py-2 text-sm font-medium text-blue-800 hover:bg-blue-100">🎙️ Speak soil type (مٹی کی قسم بولیں)</button>
            <p id="soil-voice-status" role="status" aria-live="polite" class="mt-1 text-sm text-gray-600"></p>
        </div>

        <div class="mb-4">
            <label for="season" class="mb-2 block font-medium text-gray-700">Growing season <span lang="ur" dir="rtl">(فصل کا موسم)</span></label>
            <select id="season" name="season" required class="w-full rounded-lg border border-gray-300 p-3">
                <option value="">Select season (موسم منتخب کریں)</option>
                <option value="cool" data-voice-aliases="cool season|cool|winter|سرد موسم|سردی">Cool season (سرد موسم)</option>
                <option value="warm" data-voice-aliases="warm season|warm|summer|گرم موسم|گرمی">Warm season (گرم موسم)</option>
                <option value="rainy" data-voice-aliases="rainy season|rainy|monsoon|بارش کا موسم|برسات">Rainy season (بارش کا موسم)</option>
            </select>
            @error('season')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            <button type="button" data-voice-select="season" data-voice-status="season-voice-status" class="mt-2 rounded-lg bg-blue-50 px-3 py-2 text-sm font-medium text-blue-800 hover:bg-blue-100">🎙️ Speak season (موسم بولیں)</button>
            <p id="season-voice-status" role="status" aria-live="polite" class="mt-1 text-sm text-gray-600"></p>
        </div>

        <div class="mb-4">
            <label for="water_availability" class="mb-2 block font-medium text-gray-700">Water availability <span lang="ur" dir="rtl">(پانی کی دستیابی)</span></label>
            <select id="water_availability" name="water_availability" required class="w-full rounded-lg border border-gray-300 p-3">
                <option value="">Select water availability (پانی کی دستیابی منتخب کریں)</option>
                <option value="low" data-voice-aliases="limited|low|less water|کم|کم پانی">Limited (کم)</option>
                <option value="medium" data-voice-aliases="moderate|medium|average|درمیانی|اوسط">Moderate (درمیانی)</option>
                <option value="high" data-voice-aliases="plentiful|high|abundant|زیادہ|زیادہ پانی">Plentiful (زیادہ)</option>
            </select>
            @error('water_availability')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            <button type="button" data-voice-select="water_availability" data-voice-status="water-voice-status" class="mt-2 rounded-lg bg-blue-50 px-3 py-2 text-sm font-medium text-blue-800 hover:bg-blue-100">🎙️ Speak water amount (پانی کی مقدار بولیں)</button>
            <p id="water-voice-status" role="status" aria-live="polite" class="mt-1 text-sm text-gray-600"></p>
        </div>

        <div class="mb-4">
            <label for="voice-language" class="mb-2 block text-sm font-medium text-gray-700">Voice language (بولنے کی زبان)</label>
            <select id="voice-language" class="w-full rounded-lg border border-gray-300 p-3">
                <option value="ur-PK">Urdu (اردو)</option>
                <option value="en-US">English</option>
            </select>
        </div>

        <p class="mb-4 text-xs leading-5 text-gray-500">Voice input uses your browser's speech recognition and may require internet and microphone permission. Your browser may process speech using its speech service.</p>
        <p class="mb-4 text-xs leading-5 text-gray-500" lang="ur" dir="rtl">آواز کی سہولت براؤزر کی اسپیچ ریکگنیشن استعمال کرتی ہے اور انٹرنیٹ و مائیک کی اجازت مانگ سکتی ہے۔ آپ کا براؤزر آواز کو اپنی اسپیچ سروس کے ذریعے پروسیس کر سکتا ہے۔</p>

        <button type="submit" class="w-full rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">Find suitable crops <span lang="ur" dir="rtl">(موزوں فصلیں تلاش کریں)</span></button>
    </form>

    <section class="rounded-xl border border-amber-200 bg-amber-50 p-6">
        <h2 class="font-semibold text-amber-900">Important <span lang="ur" dir="rtl">(اہم نوٹ)</span></h2>
        <p class="mt-2 text-sm leading-6 text-amber-900">These are general educational suggestions, not a guarantee of yield. Soil test results (including pH), local climate, variety, planting dates, and local farming advice can change what is suitable. Check with your local agriculture extension office before planting.</p>
        <p class="mt-2 text-sm leading-6 text-amber-900" lang="ur" dir="rtl">یہ صرف عمومی تعلیمی تجاویز ہیں، پیداوار کی ضمانت نہیں۔ مٹی کے ٹیسٹ (بشمول پی ایچ)، مقامی آب و ہوا، فصل کی قسم، کاشت کے وقت اور مقامی زرعی مشورے سے موزوں فصل بدل سکتی ہے۔ کاشت سے پہلے اپنے مقامی محکمۂ زراعت سے مشورہ کریں۔</p>
    </section>
</div>

@if(isset($recommendations))
    <section class="mt-8">
        <h2 class="mb-4 text-xl font-bold text-gray-800">Suggested crops <span lang="ur" dir="rtl">(تجویز کردہ فصلیں)</span></h2>
        @if($recommendations->isEmpty())
            <div class="rounded-xl bg-white p-6 text-gray-700 shadow">
                <p>No crop in this starter guide matches the selected soil. Try checking your soil type or ask a local agriculture expert for advice.</p>
                <p class="mt-2" lang="ur" dir="rtl">اس ابتدائی رہنما میں منتخب مٹی کے لیے کوئی فصل نہیں ملی۔ مٹی کی قسم دوبارہ چیک کریں یا مقامی زرعی ماہر سے مشورہ کریں۔</p>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach($recommendations as $crop)
                    <article class="rounded-xl bg-white p-6 shadow">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-green-800">{{ $crop['name'] }}</h3>
                                <p class="text-lg font-bold text-green-800" lang="ur" dir="rtl">{{ $crop['name_ur'] }}</p>
                            </div>
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">{{ $crop['match'] }}<br><span lang="ur" dir="rtl">{{ $crop['match_ur'] }}</span></span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-gray-700">{{ $crop['note'] }}</p>
                        <p class="mt-2 text-sm leading-6 text-gray-700" lang="ur" dir="rtl">{{ $crop['note_ur'] }}</p>
                        <ul class="mt-3 space-y-2 text-sm text-gray-600">
                            @foreach($crop['reasons'] as $reason)
                                <li><span>{{ $reason['en'] }}</span><br><span lang="ur" dir="rtl">{{ $reason['ur'] }}</span></li>
                            @endforeach
                        </ul>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <button type="button" data-speak-text="{{ $crop['name'] . '. ' . $crop['match'] . '. ' . $crop['note'] }}" data-speak-language="en-US" class="rounded-lg bg-green-50 px-3 py-2 text-sm text-green-800 hover:bg-green-100">🔊 Listen in English</button>
                            <button type="button" data-speak-text="{{ $crop['name_ur'] . '۔ ' . $crop['match_ur'] . '۔ ' . $crop['note_ur'] }}" data-speak-language="ur-PK" class="rounded-lg bg-green-50 px-3 py-2 text-sm text-green-800 hover:bg-green-100" lang="ur" dir="rtl">🔊 اردو میں سنیں</button>
                            <button type="button" data-stop-speaking class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700">Stop (روکیں)</button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endif
@endsection
