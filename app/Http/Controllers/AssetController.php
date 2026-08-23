<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $assets = Asset::with('employee')
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('asset_code', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        $employees = Employee::orderBy('nama')->get();

        return view('assets.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number',
            'nama' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'spek' => 'nullable|string',
            'status' => 'required|in:Good Condition,Need Upgrade,Break Down',
            'employee_id' => 'nullable|exists:employees,id',
            'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // dokumen BA Serah Terima, maks 5MB
        ]);

        if ($request->hasFile('dokumen')) {
            $validated['dokumen'] = $request->file('dokumen')->store('dokumen-asset', 'public');
        }

        // asset_code dan qr_code_token otomatis dibuat lewat Model::booted()
        $asset = Asset::create($validated);

        return redirect()->route('assets.show', $asset)
            ->with('success', 'Aset berhasil didaftarkan dengan kode ' . $asset->asset_code . '.');
    }

    public function show(Asset $asset)
    {
        $asset->load('employee');

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $employees = Employee::orderBy('nama')->get();

        return view('assets.edit', compact('asset', 'employees'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number,' . $asset->id,
            'nama' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'spek' => 'nullable|string',
            'status' => 'required|in:Good Condition,Need Upgrade,Break Down',
            'employee_id' => 'nullable|exists:employees,id',
            'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('dokumen')) {
            // hapus dokumen lama kalau ada, lalu simpan yang baru
            if ($asset->dokumen) {
                Storage::disk('public')->delete($asset->dokumen);
            }
            $validated['dokumen'] = $request->file('dokumen')->store('dokumen-asset', 'public');
        }

        $asset->update($validated);

        return redirect()->route('assets.show', $asset)
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        if ($asset->dokumen) {
            Storage::disk('public')->delete($asset->dokumen);
        }

        $asset->delete();

        return redirect()->route('assets.index')
            ->with('success', 'Aset berhasil dihapus.');
    }
}
