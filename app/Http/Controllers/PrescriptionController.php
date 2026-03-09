<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Prescription;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Auth::user()
            ->prescriptions()
            ->latest()
            ->get();

        return view('user.resep', compact('prescriptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:webp,jpg,jpeg,png,pdf|max:5120',
        ]);

        if (!$request->hasFile('file')) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        $path = $request->file('file')->store('prescriptions', 'public');

        Prescription::create([
            'user_id' => Auth::id(),  
            'file_path' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Resep berhasil diupload!');
    }
}