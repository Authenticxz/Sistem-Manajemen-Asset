<?php

namespace App\Http\Controllers;

use App\Exports\EmployeesExport;
use App\Imports\EmployeesImport;
use App\Models\Employee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('departement', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:50|unique:employees,nik',
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'departement' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        $employee->load('assets');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:50|unique:employees,nik,' . $employee->id,
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'departement' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        // Cegah hapus karyawan yang masih memegang aset
        if ($employee->assets()->exists()) {
            return redirect()->route('employees.index')
                ->with('error', 'Karyawan ini masih memegang aset, lepaskan aset terlebih dahulu.');
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }

    /**
     * Download data karyawan sebagai file Excel.
     */
    public function export()
    {
        return Excel::download(new EmployeesExport, 'data-karyawan-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Upload file Excel untuk import/update data karyawan secara massal.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new EmployeesImport;
        $import->import($request->file('file'));

        if ($import->failures()->isNotEmpty()) {
            $pesan = $import->failures()->take(5)->map(function ($failure) {
                return 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            })->implode(' | ');

            return redirect()->route('employees.index')
                ->with('error', 'Sebagian baris gagal diimport (' . $import->failures()->count() . ' baris). ' . $pesan);
        }

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil diimport.');
    }
}
