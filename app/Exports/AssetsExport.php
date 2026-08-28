<?php

namespace App\Exports;

use App\Models\Asset;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AssetsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection(): Enumerable
    {
        return Asset::with('employee')->orderBy('asset_code')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Aset', 'Serial Number', 'Nama', 'Brand', 'Tipe',
            'Spesifikasi', 'Status', 'NIK Karyawan', 'Nama Karyawan',
        ];
    }

    public function map($asset): array
    {
        return [
            $asset->asset_code,
            $asset->serial_number,
            $asset->nama,
            $asset->brand,
            $asset->tipe,
            $asset->spek,
            $asset->status,
            $asset->employee?->nik,
            $asset->employee?->nama,
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
