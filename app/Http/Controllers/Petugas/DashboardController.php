<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard petugas.
     */
    public function index(): View
    {
        return view('petugas.dashboard', [
            'totalPetugas' => User::query()->where('role', 'petugas')->count(),
            'totalCustomers' => Customer::query()->count(),
            'totalPengaduanBaru' => Pengaduan::query()->where('status', 'baru')->count(),
            'latestCustomers' => Customer::query()->latest()->take(5)->get(),
        ]);
    }
}
