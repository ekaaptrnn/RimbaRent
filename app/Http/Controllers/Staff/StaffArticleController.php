<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('cari');

        $query = Article::with('author')->latest();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(15)->withQueryString();

        return view('staff.articles.index', compact('articles', 'search'));
    }

    public function create()
    {
        return view('staff.articles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|min:5|max:255',
            'excerpt' => 'required|string|min:10',
            'content' => 'required|string|min:20',
            'cover_url' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ]);

        $slug = Str::slug($data['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-" . $counter++;
        }

        $isPublished = $request->has('is_published');

        $article = Article::create([
            'id' => (string) Str::uuid(),
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'cover_url' => $data['cover_url'] ?? null,
            'author_id' => Auth::id(),
            'published_at' => $isPublished ? Carbon::now('Asia/Jakarta') : null,
        ]);

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'ARTICLE_CREATED',
            'entity' => 'Article',
            'entity_id' => $article->id,
            'detail' => "Membuat artikel: {$article->title} (" . ($isPublished ? 'Published' : 'Draft') . ").",
        ]);

        return redirect()->route('staff.articles.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        return view('staff.articles.edit', compact('article'));
    }

    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|min:5|max:255',
            'excerpt' => 'required|string|min:10',
            'content' => 'required|string|min:20',
            'cover_url' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ]);

        $isPublished = $request->has('is_published');
        $publishedAt = $article->published_at;

        if ($isPublished && !$article->published_at) {
            $publishedAt = Carbon::now('Asia/Jakarta');
        } elseif (!$isPublished) {
            $publishedAt = null;
        }

        $article->update([
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'cover_url' => $data['cover_url'] ?? null,
            'published_at' => $publishedAt,
        ]);

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'ARTICLE_UPDATED',
            'entity' => 'Article',
            'entity_id' => $article->id,
            'detail' => "Memperbarui artikel: {$article->title}.",
        ]);

        return redirect()->route('staff.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $title = $article->title;
        $article->delete();

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'ARTICLE_DELETED',
            'entity' => 'Article',
            'entity_id' => $id,
            'detail' => "Menghapus artikel: {$title}.",
        ]);

        return back()->with('success', "Artikel \"{$title}\" berhasil dihapus.");
    }
}
