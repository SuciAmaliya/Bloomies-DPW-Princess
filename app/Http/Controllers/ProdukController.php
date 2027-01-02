<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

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

    private function pesanValidasi(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.string' => 'Nama produk harus berupa teks.',
            'nama_produk.max' => 'Nama produk maksimal 100 karakter.',
            'jenis_buket.required' => 'Jenis buket wajib diisi.',
            'jenis_buket.string' => 'Jenis buket harus berupa teks.',
            'jenis_buket.max' => 'Jenis buket maksimal 50 karakter.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat tanpa titik atau koma.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
            'gambar.string' => 'Nama file gambar harus berupa teks.',
            'gambar.max' => 'Nama file gambar maksimal 255 karakter.',
        ];
    }

    private function getDaftarGambar(): array
    {
        $imagesPath = public_path('images');

        if (!File::isDirectory($imagesPath)) {
            return [];
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        return collect(File::files($imagesPath))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), $allowedExtensions, true))
            ->map(fn ($file) => $file->getFilename())
            ->sort()
            ->values()
            ->all();
    }

    private function getJenisList()
    {
        return Produk::select('jenis_buket')
            ->whereNotNull('jenis_buket')
            ->where('jenis_buket', '!=', '')
            ->distinct()
            ->orderBy('jenis_buket')
            ->pluck('jenis_buket');
    }

    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('jenis')) {
            $query->where('jenis_buket', $request->jenis);
        }

        $produks = $query->orderByDesc('id_produk')->get();
        $jenisList = $this->getJenisList();

        return view('produk.index', compact('produks', 'jenisList'));
    }

    public function katalog(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('jenis')) {
            $query->where('jenis_buket', $request->jenis);
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama_produk', 'like', "%{$keyword}%")
                    ->orWhere('jenis_buket', 'like', "%{$keyword}%")
                    ->orWhere('keterangan', 'like', "%{$keyword}%");
            });
        }

        $produks = $query->orderByDesc('id_produk')
            ->paginate(12)
            ->withQueryString();

        $jenisList = $this->getJenisList();

        return view('katalog.index', compact('produks', 'jenisList'));
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        $produkTerkait = Produk::where('id_produk', '!=', $produk->id_produk)
            ->when($produk->jenis_buket, fn ($q) => $q->where('jenis_buket', $produk->jenis_buket))
            ->orderByDesc('id_produk')
            ->take(4)
            ->get();

        return view('katalog.show', compact('produk', 'produkTerkait'));
    }

    public function create()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $daftarGambar = $this->getDaftarGambar();
        $jenisList = $this->getJenisList();

        return view('produk.create', compact('daftarGambar', 'jenisList'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'jenis_buket' => 'nullable|string|max:50',
            'harga' => 'required|integer|min:0',
            'stok' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
            'gambar' => 'nullable|string|max:255',
        ], $this->pesanValidasi());

        $jenis = trim((string) ($validated['jenis_buket'] ?? ''));
        $validated['jenis_buket'] = $jenis !== '' ? $jenis : null;
        $validated['stok'] = $validated['stok'] ?? 0;
        $validated['keterangan'] = trim((string) ($validated['keterangan'] ?? '')) ?: null;
        $validated['gambar'] = trim((string) ($validated['gambar'] ?? '')) ?: null;

        Produk::create($validated);

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $produk = Produk::findOrFail($id);
        $daftarGambar = $this->getDaftarGambar();
        $jenisList = $this->getJenisList();

        return view('produk.edit', compact('produk', 'daftarGambar', 'jenisList'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'jenis_buket' => 'nullable|string|max:50',
            'harga' => 'required|integer|min:0',
            'stok' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
            'gambar' => 'nullable|string|max:255',
        ], $this->pesanValidasi());

        $jenis = trim((string) ($validated['jenis_buket'] ?? ''));
        $validated['jenis_buket'] = $jenis !== '' ? $jenis : null;
        $validated['stok'] = $validated['stok'] ?? $produk->stok;
        $validated['keterangan'] = array_key_exists('keterangan', $validated)
            ? (trim((string) $validated['keterangan']) ?: null)
            : $produk->keterangan;
        $validated['gambar'] = array_key_exists('gambar', $validated)
            ? (trim((string) $validated['gambar']) ?: null)
            : $produk->gambar;

        $produk->update($validated);

        return redirect('/produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function updateKeterangan(Request $request, $id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'keterangan' => 'nullable|string|max:255',
        ], $this->pesanValidasi());

        $produk->update([
            'keterangan' => trim((string) ($validated['keterangan'] ?? '')) ?: null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'keterangan' => $produk->keterangan,
            ]);
        }

        return redirect('/produk')->with('success', 'Keterangan produk diperbarui.');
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
}