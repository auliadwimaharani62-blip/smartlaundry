<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    /**
     * Tampilkan daftar paket laundry.
     */
    public function index(): View
    {
        $packages = Package::withCount('transactions')->orderBy('name')->get();

        return view('kasir.packages.index', compact('packages'));
    }

    /**
     * Tampilkan form tambah paket laundry.
     */
    public function create(): View
    {
        return view('kasir.packages.create');
    }

    /**
     * Simpan paket laundry baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePackage($request);

        Package::create($validated);

        return redirect()
            ->route('kasir.packages.index')
            ->with('success', 'Paket laundry baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit paket laundry.
     */
    public function edit(Package $package): View
    {
        return view('kasir.packages.edit', compact('package'));
    }

    /**
     * Perbarui data paket laundry.
     */
    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $this->validatePackage($request);

        $package->update($validated);

        return redirect()
            ->route('kasir.packages.index')
            ->with('success', "Paket \"{$package->name}\" berhasil diperbarui.");
    }

    /**
     * Hapus paket laundry jika belum memiliki transaksi.
     */
    public function destroy(Package $package): RedirectResponse
    {
        if ($package->transactions()->exists()) {
            return redirect()
                ->route('kasir.packages.index')
                ->with('error', 'Paket tidak dapat dihapus karena masih digunakan pada riwayat transaksi.');
        }

        $package->delete();

        return redirect()
            ->route('kasir.packages.index')
            ->with('success', 'Paket laundry berhasil dihapus.');
    }

    /**
     * Validasi input paket dengan pesan Bahasa Indonesia.
     */
    private function validatePackage(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'in:kg,pcs'],
            'price' => ['required', 'integer', 'min:500', 'max:10000000'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'name.required' => 'Nama paket wajib diisi.',
            'name.max' => 'Nama paket maksimal 100 karakter.',
            'unit.required' => 'Satuan paket wajib dipilih.',
            'unit.in' => 'Satuan harus berupa kg atau pcs.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.integer' => 'Harga paket harus berupa angka bulat.',
            'price.min' => 'Harga paket minimal Rp 500.',
            'estimated_days.required' => 'Estimasi pengerjaan wajib diisi.',
            'estimated_days.integer' => 'Estimasi pengerjaan harus berupa angka hari.',
            'estimated_days.min' => 'Estimasi pengerjaan minimal 1 hari.',
            'estimated_days.max' => 'Estimasi pengerjaan maksimal 30 hari.',
        ]);
    }
}
