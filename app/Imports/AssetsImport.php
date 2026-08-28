<?php

namespace App\Imports;

use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class AssetsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    /**
     * Kolom Excel yang dibaca (heading otomatis di-slug ke snake_case):
     * "Kode Aset" -> kode_aset, "Serial Number" -> serial_number, "Nama" -> nama,
     * "Brand" -> brand, "Tipe" -> tipe, "Spesifikasi" -> spesifikasi,
     * "Status" -> status, "NIK Karyawan" -> nik_karyawan
     *
     * - Kalau "Kode Aset" diisi dan sudah ada di database -> data di-update.
     * - Kalau kosong -> dianggap aset baru, asset_code & qr_code_token
     *   otomatis digenerate (lihat Asset::booted()).
     * - "NIK Karyawan" opsional, dipakai untuk menghubungkan ke karyawan
     *   yang sudah terdaftar (harus sudah ada, tidak dibuatkan otomatis).
     */
    public function model(array $row): ?Model
    {
        $employeeId = null;
        if (!empty($row['nik_karyawan'])) {
            $employeeId = Employee::where('nik', $row['nik_karyawan'])->value('id');
        }

        $data = [
            'nama' => $row['nama'],
            'brand' => $row['brand'] ?? null,
            'tipe' => $row['tipe'] ?? null,
            'spek' => $row['spesifikasi'] ?? null,
            'status' => $row['status'] ?? 'Good Condition',
            'serial_number' => $row['serial_number'] ?? null,
            'employee_id' => $employeeId,
        ];

        if (!empty($row['kode_aset'])) {
            return Asset::updateOrCreate(['asset_code' => $row['kode_aset']], $data);
        }

        // Kalau kode aset kosong tapi serial number sudah ada di database,
        // anggap ini update data lama (bukan duplikat baru).
        if (!empty($row['serial_number'])) {
            return Asset::updateOrCreate(['serial_number' => $row['serial_number']], $data);
        }

        return new Asset($data);
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'status' => 'nullable|in:Good Condition,Need Upgrade,Break Down',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama.required' => 'Kolom Nama wajib diisi.',
            'status.in' => 'Status harus salah satu dari: Good Condition, Need Upgrade, Break Down.',
        ];
    }
}
