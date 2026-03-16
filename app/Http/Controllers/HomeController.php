<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\MiningLocation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $locations = MiningLocation::with(['permit', 'district'])->get();
        $districts = District::orderBy('name')->get();

        $legalCount = $locations->where('status', 'legal')->count();
        $illegalCount = $locations->where('status', 'illegal')->count();

        $lastUpdated = MiningLocation::latest('updated_at')->value('updated_at');

        return view('welcome', compact(
            'locations',
            'districts',
            'legalCount',
            'illegalCount',
            'lastUpdated',
        ));
    }
}
