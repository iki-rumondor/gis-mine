<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\MiningLocation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $districtId = $request->query('district_id');

        $query = MiningLocation::with(['permit', 'district']);

        if ($districtId) {
            $query->where('district_id', $districtId);
        }

        $locations = $query->get();
        $districts = District::orderBy('name')->get();

        return view('welcome', compact('locations', 'districts', 'districtId'));
    }
}
