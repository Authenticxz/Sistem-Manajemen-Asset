<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::count();
        $goodCondition = Asset::where('status', 'Good Condition')->count();
        $needUpgrade = Asset::where('status', 'Need Upgrade')->count();
        $breakDown = Asset::where('status', 'Break Down')->count();
        $totalEmployees = Employee::count();
        $noDocument = Asset::whereNull('dokumen')->count();

        $assetsByDepartment = Asset::query()
            ->join('employees', 'assets.employee_id', '=', 'employees.id')
            ->selectRaw("COALESCE(employees.departement, 'Lainnya') as departement, count(*) as total")
            ->groupBy('departement')
            ->orderByDesc('total')
            ->pluck('total', 'departement');

        $latestAssets = Asset::with('employee')->latest()->take(6)->get();

        return view('dashboard', compact(
            'totalAssets',
            'goodCondition',
            'needUpgrade',
            'breakDown',
            'totalEmployees',
            'noDocument',
            'assetsByDepartment',
            'latestAssets'
        ));
    }
}
