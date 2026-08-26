<?php

namespace App\Http\Controllers;

use App\Models\Asset;

class PublicAssetController extends Controller
{
    /**
     * Halaman publik yang terbuka saat QR code aset discan.
     * Tidak perlu login - siapa pun yang scan bisa lihat & memverifikasi aset ini terdaftar.
     */
    public function show(string $token)
    {
        $asset = Asset::with('employee')
            ->where('qr_code_token', $token)
            ->firstOrFail();

        return view('public.asset', compact('asset'));
    }
}
