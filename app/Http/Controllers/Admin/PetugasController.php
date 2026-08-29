<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * CRUD khusus data Petugas. Terpisah dari CRUD User (customer).
 */
class PetugasController extends Controller
{
    /**
     * Tampilkan daftar user dengan role "petugas" (index CRUD).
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

        return view('admin.petugas.index', [
            'petugas' => $petugas,
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan form tambah petugas baru.
     */
    public function create(): View
    {
        return view('admin.petugas.create');
    }

    /**
     * Simpan petugas baru ke database (role selalu "petugas").
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'petugas',
        ]);

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Petugas baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit petugas.
     */
    public function edit(User $petugas): View
    {
        abort_unless($petugas->role === 'petugas', 404);

        return view('admin.petugas.edit', [
            'petugas' => $petugas,
        ]);
    }

    /**
     * Perbarui data petugas.
     */
    public function update(Request $request, User $petugas): RedirectResponse
    {
        abort_unless($petugas->role === 'petugas', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($petugas->id)],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $petugas->name = $validated['name'];
        $petugas->email = $validated['email'];

        if (! empty($validated['password'])) {
            $petugas->password = Hash::make($validated['password']);
        }

        $petugas->save();

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    /**
     * Hapus petugas.
     */
    public function destroy(Request $request, User $petugas): RedirectResponse
    {
        abort_unless($petugas->role === 'petugas', 404);

        if ($petugas->id === $request->user()->id) {
            return redirect()
                ->route('admin.petugas.index')
                ->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $petugas->delete();

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Petugas berhasil dihapus.');
    }
}
