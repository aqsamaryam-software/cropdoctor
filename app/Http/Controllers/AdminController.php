<?php
namespace App\Http\Controllers;

use App\Models\Scan;
use App\Models\User;
use App\Models\Disease;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalScans    = Scan::count();
        $totalFarmers  = User::where('role', 'farmer')->count();
        $totalDiseases = Disease::count();
        $recentScans   = Scan::with('user')->latest()->take(10)->get();
        $diseases      = Disease::latest()->get();

        return view('admin.dashboard', compact(
            'totalScans', 'totalFarmers', 'totalDiseases', 'recentScans', 'diseases'
        ));
    }

    public function store(Request $request)
    {
        Disease::create($request->validate([
            'name'        => 'required|string|max:255',
            'crop_type'   => 'required|string|max:100',
            'description' => 'required|string',
            'solution'    => 'required|string',
            'severity'    => 'required|in:low,medium,high',
            'prevention'  => 'nullable|string',
        ]));

        return back()->with('success', 'Disease added successfully!');
    }

    public function destroy(Disease $disease)
    {
        $disease->delete();
        return back()->with('success', 'Disease deleted!');
    }
}