<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ScanController extends Controller
{
    public function dashboard()
    {
        $recentScans = Auth::user()->scans()
                        ->latest()
                        ->take(5)
                        ->get();

        $totalScans = Auth::user()->scans()->count();

        return view('farmer.dashboard', compact('recentScans', 'totalScans'));
    }

    public function create()
    {
        return view('farmer.scan');
    }

    public function diagnose(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5048',
            'crop_type' => 'required|in:tomato,potato,corn,wheat,rice,pepper,other',
        ]);

        $imagePath = $request->file('image')->store('crops', 'public');
        $fullPath  = storage_path('app/public/' . $imagePath);

        $scan = Scan::create([
            'user_id'      => Auth::id(),
            'image_path'   => $imagePath,
            'crop_type'    => $request->crop_type,
            'disease_name' => 'Analyzing...',
            'solution'     => '',
            'confidence'   => 0,
            'status'       => 'pending'
        ]);

        try {
            $result = $this->analyzeImage($fullPath, $request->crop_type);

            $scan->update([
                'disease_name' => $result['disease'],
                'solution'     => $result['solution'],
                'confidence'   => $result['confidence'],
                'status'       => 'completed'
            ]);

        } catch (Throwable $e) {
            Log::error('Crop image analysis failed.', [
                'scan_id' => $scan->id,
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            $scan->update([
                'status'       => 'failed',
                'disease_name' => 'Analysis failed',
                'solution'     => '',
            ]);
        }

        return redirect()->route('scan.result', $scan->id);
    }

    private function analyzeImage($imagePath, $cropType)
    {
        $imageInfo = getimagesize($imagePath);
        if ($imageInfo === false) {
            throw new RuntimeException('The uploaded file is not a readable image.');
        }

        $mimeType  = $imageInfo['mime'];

        if ($mimeType === 'image/png') {
            $image = imagecreatefrompng($imagePath);
        } elseif ($mimeType === 'image/jpeg') {
            $image = imagecreatefromjpeg($imagePath);
        } else {
            throw new RuntimeException('The uploaded image format is not supported.');
        }

        if ($image === false) {
            throw new RuntimeException('The uploaded image could not be decoded.');
        }

        $width       = imagesx($image);
        $height      = imagesy($image);

        // Color counters
        $brownCount  = 0;
        $yellowCount = 0;
        $blackCount  = 0;
        $greenCount  = 0;
        $darkGreen   = 0;
        $whiteCount  = 0;
        $orangeCount = 0;
        $redCount    = 0;
        $totalPixels = 0;
        $sampleRate  = 3; // sample more pixels for accuracy

        for ($x = 0; $x < $width; $x += $sampleRate) {
            for ($y = 0; $y < $height; $y += $sampleRate) {
                $rgb = imagecolorat($image, $x, $y);
                $r   = ($rgb >> 16) & 0xFF;
                $g   = ($rgb >> 8)  & 0xFF;
                $b   = $rgb & 0xFF;
                $totalPixels++;

                // Brown spots (early blight)
                if ($r > 100 && $r < 200 && $g > 50 && $g < 130 && $b < 80) {
                    $brownCount++;
                }

                // Yellow areas (virus/nutrient)
                if ($r > 150 && $g > 140 && $b < 100) {
                    $yellowCount++;
                }

                // Black/dark spots (late blight/fungal)
                if ($r < 70 && $g < 70 && $b < 70) {
                    $blackCount++;
                }

                // Healthy dark green
                if ($g > 80 && $g > $r + 20 && $g > $b + 20) {
                    $darkGreen++;
                }

                // Light green
                if ($g > 100 && $r > 80 && $b < 100 && $g > $r) {
                    $greenCount++;
                }

                // White/grey spots (powdery mildew)
                if ($r > 180 && $g > 180 && $b > 180) {
                    $whiteCount++;
                }

                // Orange spots (rust disease)
                if ($r > 180 && $g > 80 && $g < 150 && $b < 80) {
                    $orangeCount++;
                }

                // Red spots (bacterial)
                if ($r > 150 && $g < 80 && $b < 80) {
                    $redCount++;
                }
            }
        }

        imagedestroy($image);

        // Calculate percentages
        $brownPct  = ($brownCount  / $totalPixels) * 100;
        $yellowPct = ($yellowCount / $totalPixels) * 100;
        $blackPct  = ($blackCount  / $totalPixels) * 100;
        $greenPct  = ($darkGreen   / $totalPixels) * 100;
        $whitePct  = ($whiteCount  / $totalPixels) * 100;
        $orangePct = ($orangeCount / $totalPixels) * 100;
        $redPct    = ($redCount    / $totalPixels) * 100;

        return $this->detectDisease(
            $cropType,
            $brownPct,
            $yellowPct,
            $blackPct,
            $greenPct,
            $whitePct,
            $orangePct,
            $redPct
        );
    }

    private function detectDisease(
        $cropType,
        $brownPct,
        $yellowPct,
        $blackPct,
        $greenPct,
        $whitePct,
        $orangePct,
        $redPct
    ) {
        // Find dominant color
        $colors = [
            'brown'  => $brownPct,
            'yellow' => $yellowPct,
            'black'  => $blackPct,
            'white'  => $whitePct,
            'orange' => $orangePct,
            'red'    => $redPct,
        ];

        $dominant = array_keys($colors, max($colors))[0];
        $maxValue = max($colors);

        // Tomato
        if ($cropType === 'tomato') {
            if ($blackPct > 2 || $dominant === 'black') {
                return [
                    'disease'    => 'Tomato Late Blight',
                    'confidence' => min(95, 72 + $blackPct),
                    'solution'   => 'Apply metalaxyl or mancozeb fungicide immediately. Remove and destroy all infected plants. Avoid overhead irrigation and improve field drainage.'
                ];
            }
            if ($brownPct > 3 || $dominant === 'brown') {
                return [
                    'disease'    => 'Tomato Early Blight',
                    'confidence' => min(95, 70 + $brownPct),
                    'solution'   => 'Remove all infected leaves immediately. Apply chlorothalonil or mancozeb fungicide every 7 days. Ensure good air circulation around plants.'
                ];
            }
            if ($yellowPct > 5 || $dominant === 'yellow') {
                return [
                    'disease'    => 'Tomato Yellow Leaf Curl Virus',
                    'confidence' => min(95, 68 + $yellowPct),
                    'solution'   => 'No chemical cure available. Remove and destroy infected plants immediately. Control whitefly using imidacloprid insecticide.'
                ];
            }
            if ($whitePct > 10 || $dominant === 'white') {
                return [
                    'disease'    => 'Tomato Powdery Mildew',
                    'confidence' => min(95, 70 + $whitePct),
                    'solution'   => 'Apply sulfur-based fungicide or potassium bicarbonate spray. Improve air circulation. Avoid excess nitrogen fertilizer.'
                ];
            }
            if ($redPct > 3 || $dominant === 'red') {
                return [
                    'disease'    => 'Tomato Bacterial Spot',
                    'confidence' => min(95, 70 + $redPct),
                    'solution'   => 'Apply copper-based bactericide spray every 7 days. Avoid working with wet plants. Remove heavily infected leaves.'
                ];
            }
        }

        // Potato
        if ($cropType === 'potato') {
            if ($blackPct > 2 || $dominant === 'black') {
                return [
                    'disease'    => 'Potato Late Blight',
                    'confidence' => min(95, 72 + $blackPct),
                    'solution'   => 'Apply mancozeb or metalaxyl fungicide immediately. Destroy all infected plants and tubers. Do not replant potatoes in same area for 3 years.'
                ];
            }
            if ($brownPct > 3 || $dominant === 'brown') {
                return [
                    'disease'    => 'Potato Early Blight',
                    'confidence' => min(95, 70 + $brownPct),
                    'solution'   => 'Apply chlorothalonil fungicide every 7-10 days. Remove infected leaves. Avoid overhead irrigation.'
                ];
            }
            if ($yellowPct > 5 || $dominant === 'yellow') {
                return [
                    'disease'    => 'Potato Virus Y',
                    'confidence' => min(95, 68 + $yellowPct),
                    'solution'   => 'No cure available. Remove infected plants. Control aphid population. Use certified disease-free seed potatoes.'
                ];
            }
        }

        // Corn
        if ($cropType === 'corn') {
            if ($brownPct > 3 || $dominant === 'brown') {
                return [
                    'disease'    => 'Corn Northern Leaf Blight',
                    'confidence' => min(95, 70 + $brownPct),
                    'solution'   => 'Apply strobilurin or triazole fungicide. Use resistant hybrid varieties. Rotate crops and remove infected plant debris after harvest.'
                ];
            }
            if ($orangePct > 2 || $dominant === 'orange') {
                return [
                    'disease'    => 'Corn Common Rust',
                    'confidence' => min(95, 72 + $orangePct),
                    'solution'   => 'Apply fungicide at early stage. Plant rust-resistant varieties next season. Monitor crop from early growth stages.'
                ];
            }
            if ($yellowPct > 5 || $dominant === 'yellow') {
                return [
                    'disease'    => 'Corn Maize Streak Virus',
                    'confidence' => min(95, 68 + $yellowPct),
                    'solution'   => 'No cure available. Remove infected plants. Control leafhopper insects. Plant resistant varieties next season.'
                ];
            }
        }

        // Wheat
        if ($cropType === 'wheat') {
            if ($orangePct > 2 || $dominant === 'orange') {
                return [
                    'disease'    => 'Wheat Brown Rust',
                    'confidence' => min(95, 72 + $orangePct),
                    'solution'   => 'Apply propiconazole or tebuconazole fungicide immediately. Plant resistant varieties. Monitor crop from tillering stage.'
                ];
            }
            if ($yellowPct > 5 || $dominant === 'yellow') {
                return [
                    'disease'    => 'Wheat Yellow Rust',
                    'confidence' => min(95, 70 + $yellowPct),
                    'solution'   => 'Apply tebuconazole fungicide immediately. Remove infected plants. Use resistant varieties next season.'
                ];
            }
            if ($brownPct > 3 || $dominant === 'brown') {
                return [
                    'disease'    => 'Wheat Septoria Leaf Blotch',
                    'confidence' => min(95, 68 + $brownPct),
                    'solution'   => 'Apply azoxystrobin fungicide. Remove infected debris. Rotate crops. Avoid dense planting.'
                ];
            }
        }

        // Rice
        if ($cropType === 'rice') {
            if ($brownPct > 3 || $dominant === 'brown') {
                return [
                    'disease'    => 'Rice Brown Spot',
                    'confidence' => min(95, 70 + $brownPct),
                    'solution'   => 'Apply propiconazole fungicide. Improve soil nutrition especially potassium. Ensure balanced fertilizer application.'
                ];
            }
            if ($blackPct > 2 || $dominant === 'black') {
                return [
                    'disease'    => 'Rice Leaf Blast',
                    'confidence' => min(95, 72 + $blackPct),
                    'solution'   => 'Apply tricyclazole or isoprothiolane fungicide immediately. Avoid excess nitrogen. Use resistant varieties.'
                ];
            }
            if ($yellowPct > 5 || $dominant === 'yellow') {
                return [
                    'disease'    => 'Rice Tungro Virus',
                    'confidence' => min(95, 68 + $yellowPct),
                    'solution'   => 'No cure available. Remove infected plants. Control green leafhopper population. Plant resistant varieties.'
                ];
            }
        }

        // Pepper
        if ($cropType === 'pepper') {
            if ($brownPct > 3 || $dominant === 'brown') {
                return [
                    'disease'    => 'Pepper Bacterial Spot',
                    'confidence' => min(95, 70 + $brownPct),
                    'solution'   => 'Apply copper hydroxide spray every 7 days. Avoid overhead irrigation. Remove and destroy infected leaves immediately.'
                ];
            }
            if ($yellowPct > 5 || $dominant === 'yellow') {
                return [
                    'disease'    => 'Pepper Mosaic Virus',
                    'confidence' => min(95, 68 + $yellowPct),
                    'solution'   => 'No cure available. Remove infected plants. Control aphid and thrip population. Disinfect tools regularly.'
                ];
            }
        }

        // If mostly green — healthy
        if ($greenPct > 15) {
            return [
                'disease'    => 'Healthy Crop',
                'confidence' => min(95, 65 + $greenPct),
                'solution'   => 'Your ' . $cropType . ' crop looks healthy! Continue monitoring regularly and maintain proper irrigation and fertilization practices.'
            ];
        }

        // Final fallback based on dominant color
        $diseaseMap = [
            'brown'  => [
                'name'     => ucfirst($cropType) . ' Early Blight',
                'solution' => 'Apply appropriate fungicide. Remove infected leaves. Consult local agronomist for specific treatment.'
            ],
            'black'  => [
                'name'     => ucfirst($cropType) . ' Late Blight',
                'solution' => 'Apply fungicide immediately. Remove infected plants. Improve drainage and air circulation.'
            ],
            'yellow' => [
                'name'     => ucfirst($cropType) . ' Viral Disease',
                'solution' => 'Remove infected plants. Control insect vectors. Use resistant varieties next season.'
            ],
            'white'  => [
                'name'     => ucfirst($cropType) . ' Powdery Mildew',
                'solution' => 'Apply sulfur-based fungicide. Improve air circulation. Reduce humidity around plants.'
            ],
            'orange' => [
                'name'     => ucfirst($cropType) . ' Rust Disease',
                'solution' => 'Apply fungicide immediately. Use resistant varieties. Monitor crop regularly.'
            ],
            'red'    => [
                'name'     => ucfirst($cropType) . ' Bacterial Infection',
                'solution' => 'Apply copper-based bactericide. Avoid overhead watering. Remove infected plant parts.'
            ],
        ];

        if (isset($diseaseMap[$dominant])) {
            return [
                'disease'    => $diseaseMap[$dominant]['name'],
                'confidence' => min(95, 65 + $maxValue),
                'solution'   => $diseaseMap[$dominant]['solution']
            ];
        }

        return [
            'disease'    => ucfirst($cropType) . ' Disease Detected',
            'confidence' => 65,
            'solution'   => 'Disease symptoms detected in your ' . $cropType . ' crop. Please consult a local agronomist for detailed examination and proper treatment advice.'
        ];
    }

    public function result(Scan $scan)
    {
        $scan = Auth::user()->scans()->findOrFail($scan->id);

        return view('farmer.result', compact('scan'));
    }

    public function history()
    {
        $scans = Auth::user()->scans()
                    ->latest()
                    ->paginate(10);

        return view('farmer.history', compact('scans'));
    }
}