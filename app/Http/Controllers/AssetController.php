<?php

namespace App\Http\Controllers;

use App\Exports\AssetsExport;
use App\Imports\AssetsImport;
use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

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

        $file = $request->file('dokumen');
        unset($validated['dokumen']);

        // asset_code dan qr_code_token otomatis dibuat lewat Model::booted()
        $asset = Asset::create($validated);

        if ($file) {
            // Simpan dengan nama file ASLI (tidak di-hash), ditaruh di folder per-ID
            // aset supaya kalau ada 2 aset upload file dengan nama sama, tidak tabrakan.
            $path = $file->storeAs('dokumen-asset/' . $asset->id, $file->getClientOriginalName(), 'public');
            $asset->update(['dokumen' => $path]);
        }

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
            // hapus dokumen lama kalau ada, lalu simpan yang baru dengan nama ASLI
            if ($asset->dokumen) {
                Storage::disk('public')->delete($asset->dokumen);
            }
            $file = $request->file('dokumen');
            $validated['dokumen'] = $file->storeAs('dokumen-asset/' . $asset->id, $file->getClientOriginalName(), 'public');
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

    /**
     * Halaman label QR code yang siap dicetak (satu aset).
     */
    public function printQr(Asset $asset)
    {
        return view('assets.print-qr', compact('asset'));
    }

    /**
     * Halaman cetak QR untuk banyak aset sekaligus (mode label sheet).
     *
     * Sengaja dibatasi per halaman (default 24) karena tiap QR code adalah
     * SVG dengan ratusan elemen vektor - kalau dirender ratusan sekaligus,
     * browser (terutama saat print preview) bisa jadi berat/not responding.
     *
     * Contoh pemakaian:
     *  /assets/print-qr             -> 24 label pertama
     *  /assets/print-qr?page=2      -> 24 label berikutnya
     *  /assets/print-qr?per_page=48 -> ubah jumlah per halaman
     *  /assets/print-qr?ids=1,2,3   -> cetak aset tertentu saja (tanpa batas, karena biasanya sedikit)
     */
    public function printQrBulk(Request $request)
    {
        $query = Asset::query()->orderBy('asset_code');

        if ($request->filled('ids')) {
            $ids = explode(',', $request->input('ids'));
            $assets = $query->whereIn('id', $ids)->get();

            return view('assets.print-qr-bulk', [
                'assets' => $assets,
                'paginated' => false,
            ]);
        }

        $perPage = min((int) $request->input('per_page', 24), 60); // dikunci maksimal 60/halaman
        $assets = $query->paginate($perPage)->withQueryString();

        return view('assets.print-qr-bulk', [
            'assets' => $assets,
            'paginated' => true,
        ]);
    }

    /**
     * Download data aset sebagai file Excel.
     */
    public function export()
    {
        return Excel::download(new AssetsExport, 'data-aset-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Upload file Excel untuk import/update data aset secara massal.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new AssetsImport;
        $import->import($request->file('file'));

        if ($import->failures()->isNotEmpty()) {
            $pesan = $import->failures()->take(5)->map(function ($failure) {
                return 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            })->implode(' | ');

            return redirect()->route('assets.index')
                ->with('error', 'Sebagian baris gagal diimport (' . $import->failures()->count() . ' baris). ' . $pesan);
        }

        return redirect()->route('assets.index')
            ->with('success', 'Data aset berhasil diimport.');
    }
}
