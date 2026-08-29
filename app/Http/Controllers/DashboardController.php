<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Arahkan user ke dashboard sesuai role masing-masing.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isPetugas()) {
            return redirect()->route('petugas.dashboard');
        }

        return view('dashboard.user', [
            'user' => $user,
        ]);
    }
}
