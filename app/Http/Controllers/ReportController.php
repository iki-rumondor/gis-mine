<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reporter_name' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'required|string',
            'photo' => 'nullable|image|max:2048', // max 2MB
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        Report::create([
            'reporter_name' => $validated['reporter_name'],
            'contact' => $validated['contact'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Laporan Anda berhasil dikirim dan akan segera kami proses.');
    }
}
