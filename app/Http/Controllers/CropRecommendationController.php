<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CropRecommendationController extends Controller
{
    private const SOILS = [
        'sandy' => 'Sandy',
        'clay' => 'Clay',
        'loamy' => 'Loamy',
        'silt' => 'Silty',
        'sandy_loam' => 'Sandy loam',
    ];

    private const SEASONS = [
        'cool' => 'Cool season',
        'warm' => 'Warm season',
        'rainy' => 'Rainy season',
    ];

    private const WATER_LEVELS = [
        'low' => 'Limited',
        'medium' => 'Moderate',
        'high' => 'Plentiful',
    ];

    private const CROPS = [
        [
            'name' => 'Wheat',
            'name_ur' => 'گندم',
            'soils' => ['loamy', 'clay', 'silt'],
            'seasons' => ['cool'],
            'water' => 'medium',
            'note' => 'Usually grows well in fertile, well-drained soil. Avoid waterlogging.',
            'note_ur' => 'عموماً زرخیز اور اچھی نکاسی والی زمین میں بہتر اگتی ہے۔ زمین میں پانی کھڑا نہ ہونے دیں۔',
        ],
        [
            'name' => 'Rice',
            'name_ur' => 'چاول',
            'soils' => ['clay', 'loamy'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'high',
            'note' => 'Needs reliable water and a warm growing period; check local water availability.',
            'note_ur' => 'اسے مسلسل پانی اور گرم موسم درکار ہوتا ہے؛ اپنے علاقے میں پانی کی دستیابی ضرور دیکھیں۔',
        ],
        [
            'name' => 'Maize (corn)',
            'name_ur' => 'مکئی',
            'soils' => ['loamy', 'sandy_loam', 'silt'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'medium',
            'note' => 'Prefers fertile, well-drained soil and regular moisture.',
            'note_ur' => 'زرخیز، اچھی نکاسی والی زمین اور باقاعدہ نمی میں بہتر اگتی ہے۔',
        ],
        [
            'name' => 'Cotton',
            'name_ur' => 'کپاس',
            'soils' => ['loamy', 'clay', 'sandy_loam'],
            'seasons' => ['warm'],
            'water' => 'medium',
            'note' => 'Needs a long, warm frost-free period; local climate and water rules are important.',
            'note_ur' => 'اسے طویل گرم اور پالا سے پاک موسم درکار ہوتا ہے؛ مقامی آب و ہوا اور پانی کے حالات اہم ہیں۔',
        ],
        [
            'name' => 'Chickpea',
            'name_ur' => 'چنا',
            'soils' => ['sandy_loam', 'loamy'],
            'seasons' => ['cool'],
            'water' => 'low',
            'note' => 'Often suits well-drained soils and lower-water conditions; avoid waterlogged fields.',
            'note_ur' => 'عموماً اچھی نکاسی والی اور کم پانی کی زمین کے لیے موزوں ہے؛ کھیت میں پانی کھڑا نہ ہونے دیں۔',
        ],
        [
            'name' => 'Potato',
            'name_ur' => 'آلو',
            'soils' => ['sandy_loam', 'loamy'],
            'seasons' => ['cool'],
            'water' => 'medium',
            'note' => 'Prefers loose, well-drained soil and cool growing conditions.',
            'note_ur' => 'نرم، اچھی نکاسی والی زمین اور ٹھنڈے موسم میں بہتر اگتا ہے۔',
        ],
        [
            'name' => 'Millet',
            'name_ur' => 'باجرہ',
            'soils' => ['sandy', 'sandy_loam', 'loamy'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'low',
            'note' => 'Some millet varieties tolerate heat and limited water; select a locally suitable variety.',
            'note_ur' => 'باجرہ کی بعض اقسام گرمی اور کم پانی برداشت کرتی ہیں؛ اپنے علاقے کے لیے موزوں قسم منتخب کریں۔',
        ],
        [
            'name' => 'Mung bean',
            'name_ur' => 'مونگ',
            'soils' => ['sandy_loam', 'loamy', 'silt'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'low',
            'note' => 'Usually prefers warm weather and well-drained soil; avoid standing water.',
            'note_ur' => 'عموماً گرم موسم اور اچھی نکاسی والی زمین میں بہتر اگتی ہے؛ پانی کھڑا نہ ہونے دیں۔',
        ],
    ];

    public function index()
    {
        return view('farmer.crop-recommendation', [
            'soils' => self::SOILS,
            'seasons' => self::SEASONS,
            'waterLevels' => self::WATER_LEVELS,
        ]);
    }

    public function recommend(Request $request)
    {
        $inputs = $request->validate([
            'soil_type' => ['required', 'in:' . implode(',', array_keys(self::SOILS))],
            'season' => ['required', 'in:' . implode(',', array_keys(self::SEASONS))],
            'water_availability' => ['required', 'in:' . implode(',', array_keys(self::WATER_LEVELS))],
        ]);

        $recommendations = collect(self::CROPS)
            ->filter(fn (array $crop) => in_array($inputs['soil_type'], $crop['soils'], true))
            ->map(function (array $crop) use ($inputs) {
                $score = 3;
                $reasons = [['en' => 'Soil type is a general match.', 'ur' => 'مٹی کی قسم عمومی طور پر موزوں ہے۔']];

                if (in_array($inputs['season'], $crop['seasons'], true)) {
                    $score += 2;
                    $reasons[] = ['en' => 'Season is a general match.', 'ur' => 'موسم عمومی طور پر موزوں ہے۔'];
                }

                if ($inputs['water_availability'] === $crop['water']) {
                    $score++;
                    $reasons[] = ['en' => 'Water availability is a general match.', 'ur' => 'پانی کی دستیابی عمومی طور پر موزوں ہے۔'];
                }

                $crop['score'] = $score;
                $crop['reasons'] = $reasons;
                $crop['match'] = $score >= 5 ? 'Good match' : 'Possible match';
                $crop['match_ur'] = $score >= 5 ? 'اچھی مطابقت' : 'ممکنہ مطابقت';

                return $crop;
            })
            ->sortByDesc('score')
            ->take(4)
            ->values();

        return view('farmer.crop-recommendation', [
            'soils' => self::SOILS,
            'seasons' => self::SEASONS,
            'waterLevels' => self::WATER_LEVELS,
            'inputs' => $inputs,
            'recommendations' => $recommendations,
        ]);
    }
}
