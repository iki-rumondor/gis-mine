<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Information;
use App\Models\MiningLocation;
use App\Models\Zone;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $locations = MiningLocation::with(['permit', 'district'])->get();
        $districts = District::orderBy('name')->get();
        $informations = Information::where('is_active', true)->latest()->get();

        $legalCount = $locations->where('status', 'legal')->count();
        $illegalCount = $locations->where('status', 'illegal')->count();

        $lastUpdated = MiningLocation::latest('updated_at')->value('updated_at');

        $zones = Zone::with('zoneType')
            ->where('visible_on_public', true)
            ->get()
            ->map(function (Zone $zone) {
                return [
                    'id' => $zone->id,
                    'zone_type_id' => $zone->zone_type_id,
                    'name' => $zone->name,
                    'type' => $zone->zoneType?->name ?? 'Tanpa Jenis',
                    'type_description' => $zone->zoneType?->description ?? null,
                    'color' => $zone->color,
                    'opacity' => $zone->opacity,
                    'geojson' => $zone->resolvedGeoJson(),
                ];
            })
            ->filter(fn ($z) => ! empty($z['geojson']))
            ->values();

        return view('welcome', compact(
            'locations',
            'districts',
            'legalCount',
            'illegalCount',
            'lastUpdated',
            'zones',
            'informations',
        ));
    }
}
