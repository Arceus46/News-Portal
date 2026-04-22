<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::all();
        return view('news.index', compact('news'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'category_id' => 'required',
            'detail'      => 'required',
        ]);

        // Generate ID
        $idTerakhir = News::orderBy('ID', 'desc')->first();
        if ($idTerakhir) {
            $angka = (int) substr($idTerakhir->ID, 1);
            $angka++;
            $idBaru = 'N' . str_pad($angka, 3, '0', STR_PAD_LEFT);
        } else {
            $idBaru = 'N001';
        }

        $rawDetail = $request->detail;

        // 1. Ekstrak filename dari <img> pertama SEBELUM di-strip
        $gambar = null;
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/', $rawDetail, $matches)) {
            $gambar = basename($matches[1]);
        }

        // 2. Strip SEMUA tag HTML — detail tersimpan sebagai teks bersih di DB
        $detail = trim(preg_replace('/\s+/', ' ', strip_tags($rawDetail)));

        News::create([
            'ID'          => $idBaru,
            'judul'       => $request->judul,
            'category_id' => $request->category_id,
            'detail'      => $detail,
            'gambar'      => $gambar,
        ]);

        return redirect()->route('news.index')->with('success', 'Berhasil tambah berita');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        $categories = Category::all();
        return view('news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'category_id' => 'required',
            'detail'      => 'required',
        ]);

        $news      = News::findOrFail($id);
        $rawDetail = $request->detail;

        // 1. Ekstrak filename dari <img> pertama SEBELUM di-strip
        $gambar = $news->gambar;
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/', $rawDetail, $matches)) {
            $namaFileBaru = basename($matches[1]);

            // Hapus gambar lama hanya jika:
            // - Gambar memang diganti (nama berbeda)
            // - Tidak ada berita LAIN yang masih pakai gambar lama tersebut
            if ($news->gambar && $news->gambar !== $namaFileBaru) {
                $dipakaiBeritaLain = News::where('gambar', $news->gambar)
                    ->where('ID', '!=', $news->ID)
                    ->exists();

                if (!$dipakaiBeritaLain) {
                    Storage::disk('public')->delete('doksli_gambar/' . $news->gambar);
                }
            }

            $gambar = $namaFileBaru;
        }

        // 2. Strip SEMUA tag HTML — detail tersimpan sebagai teks bersih di DB
        $detail = trim(preg_replace('/\s+/', ' ', strip_tags($rawDetail)));

        $news->update([
            'judul'       => $request->judul,
            'category_id' => $request->category_id,
            'detail'      => $detail,
            'gambar'      => $gambar,
        ]);

        return redirect()->route('news.index')->with('success', 'Berhasil update berita');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // Hapus file dari storage hanya jika tidak ada berita LAIN
        // yang masih menggunakan gambar yang sama
        if ($news->gambar) {
            $dipakaiBeritaLain = News::where('gambar', $news->gambar)
                ->where('ID', '!=', $news->ID)
                ->exists();

            if (!$dipakaiBeritaLain) {
                Storage::disk('public')->delete('doksli_gambar/' . $news->gambar);
            }
        }

        $news->delete();

        return redirect()->route('news.index')->with('success', 'Berhasil hapus berita');
    }

    /**
     * Handle upload gambar dari Summernote via AJAX.
     * Simpan ke storage/app/public/doksli_gambar/
     * Return URL agar langsung muncul di dalam editor.
     */
    public function uploadGambar(Request $request)
    {
        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $namaFile = $file->getClientOriginalName();
            $file->storeAs('doksli_gambar', $namaFile, 'public');

            return response()->json([
                'url' => Storage::url('doksli_gambar/' . $namaFile)
            ]);
        }

        return response()->json(['error' => 'File tidak ditemukan'], 400);
    }

    public function wlee()
    {
        $highlight  = News::latest()->first();
        $news       = News::where('ID', '!=', optional($highlight)->ID)->get();
        $categories = Category::all();
        return view('user.master', compact('highlight', 'news', 'categories'));
    }

    public function search(Request $request)
    {
        $keyword = trim($request->q);
        if (!$keyword) {
            return redirect()->route('home');
        }

        $news = News::where(function ($query) use ($keyword) {
            $query->where('judul', 'like', "%$keyword%")
                  ->orWhere('detail', 'like', "%$keyword%");
        })->latest()->get();

        $categories = Category::all();

        return view('user.master', [
            'highlight'  => null,
            'news'       => $news,
            'categories' => $categories,
        ]);
    }
}