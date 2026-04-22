<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\News;

class NewsService extends Controller
{
    public function index()
    {
        $news = News::with('category')->paginate(10);
        return response()->json([
            'message' => 'List News',
            'data'    => $news
        ]);
    }

    public function show($id)
    {
        $news = News::with('category')->find($id);
        if (!$news) {
            return response()->json(['message' => 'News not found'], 404);
        }
        return response()->json(['message' => 'Detail News', 'data' => $news]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'detail'      => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $namaFile = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->storeAs('public/news', $namaFile);
        }

        $news = News::create([
            'judul'       => $request->judul,
            'detail'      => $request->detail,
            'category_id' => $request->category_id,
            'gambar'      => $namaFile
        ]);

        return response()->json([
            'message' => 'News created successfully',
            'data'    => $news->load('category')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $news = News::find($id);
        if (!$news) {
            return response()->json(['message' => 'News not found'], 404);
        }

        $request->validate([
            'judul'       => 'required|string|max:255',
            'detail'      => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $noTextChange = $request->judul       == $news->judul
                     && $request->detail      == $news->detail
                     && $request->category_id == $news->category_id;

        if ($noTextChange && !$request->hasFile('gambar')) {
            return response()->json(['message' => 'No changes detected', 'data' => $news]);
        }

        $namaFile = $news->gambar;
        if ($request->hasFile('gambar')) {
            if ($news->gambar) {
                Storage::delete('public/news/' . $news->gambar);
            }
            $namaFile = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->storeAs('public/news', $namaFile);
        }

        $news->update([
            'judul'       => $request->judul,
            'detail'      => $request->detail,
            'category_id' => $request->category_id,
            'gambar'      => $namaFile
        ]);

        return response()->json([
            'message' => 'News updated successfully',
            'data'    => $news->load('category')
        ]);
    }

    public function destroy($id)
    {
        $news = News::find($id);
        if (!$news) {
            return response()->json(['message' => 'News not found'], 404);
        }

        if ($news->gambar) {
            Storage::delete('public/news/' . $news->gambar);
        }

        $news->delete();
        return response()->json(['message' => 'News deleted successfully']);
    }
}