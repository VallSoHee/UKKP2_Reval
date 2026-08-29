<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::query()->count(),
            'totalAdmins' => User::query()->where('role', 'admin')->count(),
            'totalMembers' => User::query()->where('role', 'user')->count(),
            'totalPetugas' => User::query()->where('role', 'petugas')->count(),
            'totalPengaduanBaru' => Pengaduan::query()->where('status', 'baru')->count(),
            'latestUsers' => User::query()->latest()->take(5)->get(),
        ]);
    }
}
