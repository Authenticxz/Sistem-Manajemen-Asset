<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection(): Enumerable
    {
        return Employee::orderBy('nama')->get();
    }

    public function headings(): array
    {
        return ['NIK', 'Nama', 'Jabatan', 'Departement', 'Nomor HP'];
    }

    public function map($employee): array
    {
        return [
            $employee->nik,
            $employee->nama,
            $employee->jabatan,
            $employee->departement,
            $employee->nomor_hp,
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
