<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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

    /**
     * Show the form for creating a new resource.
     */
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

        // Handle status
        $data['status'] = $request->has('status') ? true : false;

        if ($request->hasFile('gambar')) {
            $imageName = time() . '.' . $request->gambar->extension();
            $request->gambar->move('/home/azuf2795/public_html/for-test.azurerobotic.my.id/images/berita', $imageName);
            $data['gambar'] = 'images/berita/' . $imageName;
        }

        Berita::create($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Cari berita berdasarkan ID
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

        // Handle status
        $data['status'] = $request->has('status') ? true : false;

        // Handle hapus gambar
        if ($request->has('hapus_gambar') && $berita->gambar) {
            if (file_exists('/home/azuf2795/public_html/for-test.azurerobotic.my.id/images/berita/' . $berita->gambar)) {
                unlink('/home/azuf2795/public_html/for-test.azurerobotic.my.id/images/berita/' . $berita->gambar);
            }
            $data['gambar'] = null;
        }

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($berita->gambar && file_exists('/home/lana1783/public_html/sampan.landslide.my.id/images/berita/' . $berita->gambar)) {
                unlink('/home/lana1783/public_html/sampan.landslide.my.id/images/berita/' . $berita->gambar);
            }

            $imageName = time() . '.' . $request->gambar->extension();
            $request->gambar->move('/home/lana1783/public_html/sampan.landslide.my.id/images/berita', $imageName);
            $data['gambar'] = 'images/berita/' . $imageName;
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        // Increment view count
        $berita->incrementViews();

        $berita_terkait = Berita::where('kategori', $berita->kategori)
            ->where('id', '!=', $berita->id)
            ->where('status', true)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('guest.detail', compact('berita', 'berita_terkait'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Tambahkan method edit berikut:
    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        // Hapus gambar jika ada
        if ($berita->gambar && file_exists(public_path($berita->gambar))) {
            unlink(public_path($berita->gambar));
        }

        $berita->delete();

        return redirect()->back()
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Menampilkan berita berdasarkan kategori
     */
    public function kategori($kategori)
    {
        $beritas = Berita::where('kategori', $kategori)
            ->where('status', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('berita.kategori', compact('beritas', 'kategori'));
    }
}
