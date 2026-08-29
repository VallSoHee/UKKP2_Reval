<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetugasUserController extends Controller
{
    /**
     * Tampilkan daftar sesama petugas (read only).
     *
     * Sengaja hanya method index() -- tidak ada create/store/edit/update/destroy
     * karena petugas hanya boleh melihat data petugas, tidak boleh mengubahnya.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $petugas = User::query()
            ->where('role', 'petugas')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.petugas.index', [
            'petugasList' => $petugas,
            'search' => $search,
        ]);
    }
}
