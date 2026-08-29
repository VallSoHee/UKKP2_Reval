<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    /**
     * Tampilkan seluruh pengaduan yang masuk dari customer.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $pengaduans = Pengaduan::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.pengaduan.index', [
            'pengaduans' => $pengaduans,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Tampilkan detail satu pengaduan.
     */
    public function show(Pengaduan $pengaduan): View
    {
        return view('petugas.pengaduan.show', [
            'pengaduan' => $pengaduan,
        ]);
    }

    /**
     * Perbarui status penanganan pengaduan.
     */
    public function update(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
        ]);

        $pengaduan->update($validated);

        return redirect()
            ->route('petugas.pengaduan.show', $pengaduan)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
