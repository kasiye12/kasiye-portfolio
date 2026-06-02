<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::latest()->paginate(10);
        return view('admin.certifications.index', compact('certifications'));
    }

    public function create()
    {
        return view('admin.certifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'description' => 'nullable|string',
            'issue_date' => 'required|date',
            'expiry_date' => 'nullable|date',
            'credential_id' => 'nullable|string',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'verification_url' => 'nullable|url'
        ]);

        if ($request->hasFile('certificate_file')) {
            $validated['certificate_file'] = $request->file('certificate_file')->store('certificates', 'public');
        }

        Certification::create($validated);

        return redirect()->route('admin.certifications.index')->with('success', 'Certification added successfully!');
    }

    public function edit(Certification $certification)
    {
        return view('admin.certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'description' => 'nullable|string',
            'issue_date' => 'required|date',
            'expiry_date' => 'nullable|date',
            'credential_id' => 'nullable|string',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'verification_url' => 'nullable|url'
        ]);

        if ($request->hasFile('certificate_file')) {
            if ($certification->certificate_file) {
                Storage::disk('public')->delete($certification->certificate_file);
            }
            $validated['certificate_file'] = $request->file('certificate_file')->store('certificates', 'public');
        }

        $certification->update($validated);

        return redirect()->route('admin.certifications.index')->with('success', 'Certification updated successfully!');
    }

    public function destroy(Certification $certification)
    {
        if ($certification->certificate_file) {
            Storage::disk('public')->delete($certification->certificate_file);
        }
        $certification->delete();
        return redirect()->route('admin.certifications.index')->with('success', 'Certification deleted successfully!');
    }
}