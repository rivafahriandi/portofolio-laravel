<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('user')->latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'image'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'content' => ['required', 'string'],
            'status'  => ['required', 'in:draft,published'],
        ], [
            'title.required'   => 'Judul wajib diisi.',
            'image.image'      => 'File harus berupa gambar.',
            'image.mimes'      => 'Format gambar: jpeg, png, jpg, gif, webp.',
            'image.max'        => 'Ukuran gambar maksimal 2MB.',
            'content.required' => 'Konten wajib diisi.',
            'status.required'  => 'Status wajib dipilih.',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);
        $data['user_id'] = auth()->id();

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'image'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'content' => ['required', 'string'],
            'status'  => ['required', 'in:draft,published'],
        ], [
            'title.required'   => 'Judul wajib diisi.',
            'image.image'      => 'File harus berupa gambar.',
            'image.mimes'      => 'Format gambar: jpeg, png, jpg, gif, webp.',
            'image.max'        => 'Ukuran gambar maksimal 2MB.',
            'content.required' => 'Konten wajib diisi.',
            'status.required'  => 'Status wajib dipilih.',
        ]);

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);

        if ($data['status'] === 'published' && !$article->published_at) {
            $data['published_at'] = now();
        } elseif ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
