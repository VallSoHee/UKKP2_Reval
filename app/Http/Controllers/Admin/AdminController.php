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
 * CRUD khusus data Admin. Terpisah dari CRUD User (customer) dan CRUD Petugas.
 */
class AdminController extends Controller
{
    /**
     * Tampilkan daftar user dengan role "admin" (index CRUD).
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $admins = User::query()
            ->where('role', 'admin')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.admins.index', [
            'admins' => $admins,
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan form tambah admin baru.
     */
    public function create(): View
    {
        return view('admin.admins.create');
    }

    /**
     * Simpan admin baru ke database (role selalu "admin").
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
            'role' => 'admin',
        ]);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Admin baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit admin.
     */
    public function edit(User $admin): View
    {
        abort_unless($admin->role === 'admin', 404);

        return view('admin.admins.edit', [
            'admin' => $admin,
        ]);
    }

    /**
     * Perbarui data admin.
     */
    public function update(Request $request, User $admin): RedirectResponse
    {
        abort_unless($admin->role === 'admin', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if (! empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    /**
     * Hapus admin.
     */
    public function destroy(Request $request, User $admin): RedirectResponse
    {
        abort_unless($admin->role === 'admin', 404);

        if ($admin->id === $request->user()->id) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if (User::where('role', 'admin')->count() <= 1) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Tidak bisa menghapus admin terakhir. Minimal harus ada 1 akun admin.');
        }

        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Admin berhasil dihapus.');
    }
}
