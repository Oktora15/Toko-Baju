<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UmkmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Admin view to see all
        if (auth()->user()->role === 'admin') {
            $umkms = \App\Models\Umkm::with('user')->get();
            return view('admin.umkms.index', compact('umkms'));
        }
        abort(403);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Owner checks
        if (auth()->user()->umkm) {
            return redirect()->route('umkm.edit', auth()->user()->umkm);
        }
        return view('umkm.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:umkms,name',
            'address' => 'required|string',
            'contact' => 'required|string',
            'description' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_number' => 'nullable|string',
        ]);

        // Auto-format phone number to 62...
        $phone = $request->contact;
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $umkm = auth()->user()->umkm()->create([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'address' => $request->address,
            'contact' => $phone,
            'description' => $request->description,
            'bank_name' => $request->bank_name,
            'bank_number' => $request->bank_number,
        ]);

        return redirect()->route('dashboard')->with('success', 'UMKM Profile created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\Umkm $umkm)
    {
        // Public or Admin view
        return view('umkm.show', compact('umkm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Umkm $umkm)
    {
        if ($umkm->user_id !== auth()->id()) {
            abort(403);
        }
        return view('umkm.edit', compact('umkm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Umkm $umkm)
    {
        if ($umkm->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:umkms,name,' . $umkm->id,
            'address' => 'required|string',
            'contact' => 'required|string',
            'description' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_number' => 'nullable|string',
        ]);

        // Auto-format phone number
        $phone = $request->contact;
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $umkm->update([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'address' => $request->address,
            'contact' => $phone,
            'description' => $request->description,
            'bank_name' => $request->bank_name,
            'bank_number' => $request->bank_number,
        ]);

        return redirect()->route('dashboard')->with('success', 'UMKM Profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Umkm $umkm)
    {
        if (auth()->user()->role !== 'admin') { // Only admin can delete for now, or owner if we implement it
             abort(403);
        }
        $umkm->delete();
        return back()->with('success', 'UMKM deleted.');
    }
}
