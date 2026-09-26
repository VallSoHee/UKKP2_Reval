<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    /**
     * Tampilkan daftar pengaduan milik customer yang sedang login.
     */
    public function index(Request $request): View
    {
        $pengaduans = Pengaduan::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('pengaduan.index', [
            'pengaduans' => $pengaduans,
        ]);
    }

    /**
     * Tampilkan form pengaduan baru.
     */
    public function create(Request $request): View
    {
        return view('pengaduan.create', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Simpan pengaduan baru dari customer.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'aduan' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('pengaduan', 'public');
        }

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'baru';

        Pengaduan::create($validated);

        return redirect()
            ->route('pengaduan.index')
            ->with('success', 'Pengaduan Anda berhasil dikirim. Tim kami akan segera menindaklanjuti.');
    }

    /**
     * Tampilkan detail pengaduan milik customer.
     */
    public function show(Request $request, Pengaduan $pengaduan): View
    {
        abort_unless($pengaduan->user_id === $request->user()->id, 403);

        return view('pengaduan.show', [
            'pengaduan' => $pengaduan,
        ]);
    }

    /**
     * Hapus pengaduan milik customer (hanya selama masih berstatus baru).
     */
    public function destroy(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        abort_unless($pengaduan->user_id === $request->user()->id, 403);

        if ($pengaduan->status !== 'baru') {
            return redirect()
                ->route('pengaduan.index')
                ->with('error', 'Pengaduan yang sudah diproses tidak dapat dihapus.');
        }

        $pengaduan->delete();

        return redirect()
            ->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}
