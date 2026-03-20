<?php

namespace App\Http\Controllers;

use App\Models\BlockedReporter;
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
            'photo' => 'required|image|max:2048', // max 2MB
        ]);

        $ip = $request->ip();
        $contact = $validated['contact'];

        // Check if blocked
        $isBlocked = BlockedReporter::where(function ($query) use ($ip, $contact) {
            $query->where('identifier', $ip)
                ->orWhere('identifier', $contact);
        })->exists();

        if ($isBlocked) {
            return redirect()->back()->withErrors(['error' => 'Maaf, nomor kontak atau perangkat Anda telah diblokir untuk mengirim laporan karena aktivitas yang mencurigakan.']);
        }

        // Check if have in-progress (pending) report
        $hasPendingReport = Report::where('status', 'pending')
            ->where(function ($query) use ($ip, $contact) {
                $query->where('reporter_ip', $ip)
                    ->orWhere('contact', $contact);
            })->exists();

        if ($hasPendingReport) {
            return redirect()->back()->withErrors(['error' => 'Maaf, Anda masih memiliki laporan yang sedang dalam proses verifikasi. Mohon tunggu hingga laporan sebelumnya selesai diproses.']);
        }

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
            'reporter_ip' => $ip,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Laporan Anda berhasil dikirim dan akan segera kami proses.');
    }
}
