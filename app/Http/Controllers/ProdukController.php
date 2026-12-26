<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private function cekAdmin()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/produk')->with('error', 'Akses khusus admin.');
        }

        return null;
    }

    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('jenis')) {
            $query->where('jenis_buket', $request->jenis);
        }

        $produks = $query->orderByDesc('id_produk')->get();
        $jenisList = Produk::select('jenis_buket')->distinct()->pluck('jenis_buket');

        return view('produk.index', compact('produks', 'jenisList'));
    }

    public function create()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        return view('produk.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'jenis_buket' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|string|max:255',
        ]);

        $validated['gambar'] = $validated['gambar'] ?: 'BungaMawar.jpg';

        Produk::create($validated);

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $produk = Produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'jenis_buket' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|string|max:255',
        ]);

        $validated['gambar'] = $validated['gambar'] ?: $produk->gambar;

        $produk->update($validated);

        return redirect('/produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect('/produk')->with('success', 'Produk berhasil dihapus.');
    }

    public function katalog(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('q')) {
            $query->where('nama_produk', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_buket', $request->jenis);
        }

        if ($request->boolean('tersedia')) {
            $query->where('stok', '>', 0);
        }

        $produks = $query->orderByDesc('id_produk')->get();
        $jenisList = Produk::select('jenis_buket')->distinct()->pluck('jenis_buket');

        return view('katalog.index', compact('produks', 'jenisList'));
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return view('katalog.show', compact('produk'));
    }
}