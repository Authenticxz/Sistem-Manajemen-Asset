<?php

namespace App\Imports;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EmployeesImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    /**
     * Kolom Excel dibaca dari heading row, otomatis di-slug jadi snake_case:
     * "NIK" -> nik, "Nama" -> nama, "Jabatan" -> jabatan,
     * "Departement" -> departement, "Nomor HP" -> nomor_hp
     *
     * Kalau NIK sudah ada di database, datanya di-update (bukan duplikat).
     */
    public function model(array $row): ?Model
    {
        return Employee::updateOrCreate(
            ['nik' => $row['nik']],
            [
                'nama' => $row['nama'],
                'jabatan' => $row['jabatan'] ?? null,
                'departement' => $row['departement'] ?? null,
                'nomor_hp' => $row['nomor_hp'] ?? null,
            ]
        );
    }

    public function rules(): array
    {
        return [
            'nik' => 'required',
            'nama' => 'required|string|max:255',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nik.required' => 'Kolom NIK wajib diisi.',
            'nama.required' => 'Kolom Nama wajib diisi.',
        ];
    }
}
