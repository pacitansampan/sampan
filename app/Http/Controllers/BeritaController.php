<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::where('status', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('guest.home', compact('beritas'));
    }

    public function indexAdmin()
    {
        $beritas = Berita::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi_singkat' => 'required',
            'isi_berita' => 'required',
            'kategori' => 'required',
            'author' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only([
            'judul',
            'deskripsi_singkat',
            'isi_berita',
            'kategori',
            'author'
        ]);
        $data['status'] = $request->has('status');

        // Upload ke Cloudinary (langsung pakai new Cloudinary)
        if ($request->hasFile('gambar')) {
            $cloudinary = new Cloudinary();

            $uploaded = $cloudinary->uploadApi()->upload(
                $request->file('gambar')->getRealPath(),
                ['folder' => 'berita']
            );

            $data['gambar'] = $uploaded['secure_url'];
        }

        Berita::create($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi_singkat' => 'required',
            'isi_berita' => 'required',
            'kategori' => 'required',
            'author' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only([
            'judul',
            'deskripsi_singkat',
            'isi_berita',
            'kategori',
            'author'
        ]);
        $data['status'] = $request->has('status');

        if ($request->hasFile('gambar')) {
            $cloudinary = new Cloudinary();

            // Hapus gambar lama (kalau bisa tebak public_id dari URL)
            if ($berita->gambar) {
                // Ambil public_id dari URL Cloudinary
                $publicId = basename(parse_url($berita->gambar, PHP_URL_PATH), '.' . pathinfo($berita->gambar, PATHINFO_EXTENSION));
                $cloudinary->uploadApi()->destroy('berita/' . $publicId);
            }

            // Upload gambar baru
            $uploaded = $cloudinary->uploadApi()->upload(
                $request->file('gambar')->getRealPath(),
                ['folder' => 'berita']
            );

            $data['gambar'] = $uploaded['secure_url'];
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $cloudinary = new Cloudinary();

        // Hapus dari Cloudinary (tebak public_id dari URL)
        if ($berita->gambar) {
            $publicId = basename(parse_url($berita->gambar, PHP_URL_PATH), '.' . pathinfo($berita->gambar, PATHINFO_EXTENSION));
            $cloudinary->uploadApi()->destroy('berita/' . $publicId);
        }

        $berita->delete();

        return redirect()->back()
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $berita->incrementViews();

        $berita_terkait = Berita::where('kategori', $berita->kategori)
            ->where('id', '!=', $berita->id)
            ->where('status', true)
            ->latest()
            ->take(3)
            ->get();

        return view('guest.detail', compact('berita', 'berita_terkait'));
    }

    public function kategori($kategori)
    {
        $beritas = Berita::where('kategori', $kategori)
            ->where('status', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('berita.kategori', compact('beritas', 'kategori'));
    }
}
