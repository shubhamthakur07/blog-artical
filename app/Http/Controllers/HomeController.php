<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));

        $articles = Article::with('category:id,name,slug')
            ->published()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Public/Home', [
            'articles' => $articles,
            'search' => $search,
        ]);
    }

    public function category(string $slug): Response
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $articles = Article::with('category:id,name,slug')
            ->published()
            ->where('category_id', $category->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Public/Category', [
            'category' => $category,
            'articles' => $articles,
        ]);
    }

    public function categories(): Response
    {
        $categories = Category::where('is_active', true)
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        return Inertia::render('Public/Categories', [
            'categories' => $categories,
        ]);
    }

    public function article(string $slug): Response
    {
        $article = Article::with('category:id,name,slug')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::with('category:id,name,slug')
            ->published()
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $more = Article::with('category:id,name,slug')
                ->published()
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByDesc('published_at')
                ->limit(3 - $related->count())
                ->get();
            $related = $related->concat($more);
        }

        return Inertia::render('Public/Article', [
            'article' => $article,
            'relatedArticles' => $related,
        ]);
    }

    public function page(string $slug): Response
    {
        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return Inertia::render('Public/Page', [
            'page' => $page,
            'isContactPage' => in_array($page->slug, ['contact', 'contact-us'], true),
        ]);
    }

    public function storeContact(ContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return back()->with('success', 'Thank you! Your message has been sent.');
    }
}
