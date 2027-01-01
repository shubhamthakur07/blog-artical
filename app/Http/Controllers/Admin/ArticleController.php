<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Services\ImageUploadService;
use App\Support\GeneratesUniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class ArticleController extends Controller
{
    use GeneratesUniqueSlug;

    public function __construct(
        private readonly ImageUploadService $imageUpload
    ) {
    }

    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $articles = Article::with('category:id,name')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Admin/Articles/Index', [
            'articles' => $articles,
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Articles/Form', [
            'article' => null,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['featured_image', 'remove_featured_image']);
        $data['slug'] = $this->generateUniqueSlug(Article::class, ($data['slug'] ?? null) ?: $data['title']);

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            try {
                $data['featured_image'] = $this->imageUpload->upload($request->file('featured_image'), 'articles');
            } catch (Throwable $e) {
                return back()->withInput()->withErrors(['featured_image' => $e->getMessage()]);
            }
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article created successfully.');
    }

    public function edit(Article $article): Response
    {
        return Inertia::render('Admin/Articles/Form', [
            'article' => $article,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->safe()->except(['featured_image', 'remove_featured_image']);
        $data['slug'] = $this->generateUniqueSlug(
            Article::class,
            ($data['slug'] ?? null) ?: $data['title'],
            $article->id
        );

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = $article->published_at ?? now();
        }

        if ($request->boolean('remove_featured_image') && $article->featured_image) {
            $this->imageUpload->delete($article->featured_image);
            $data['featured_image'] = null;
        }

        if ($request->hasFile('featured_image')) {
            try {
                $newImage = $this->imageUpload->upload($request->file('featured_image'), 'articles');
            } catch (Throwable $e) {
                return back()->withInput()->withErrors(['featured_image' => $e->getMessage()]);
            }

            if ($article->featured_image) {
                $this->imageUpload->delete($article->featured_image);
            }
            $data['featured_image'] = $newImage;
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->featured_image) {
            $this->imageUpload->delete($article->featured_image);
        }

        $article->delete();

        return back()->with('success', 'Article deleted.');
    }
}
