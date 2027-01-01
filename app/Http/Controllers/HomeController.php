<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Support\LocalCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    private const CACHE_TTL_SECONDS = 120;

    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));
        $pageNumber = max(1, (int) $request->query('page', 1));

        $fetchArticles = function () use ($search, $pageNumber) {
            $paginator = Article::with('category:id,name,slug')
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
                ->paginate(9, ['*'], 'page', $pageNumber)
                ->withPath('/');

            return $search !== '' ? $paginator->appends(['q' => $search]) : $paginator;
        };

        $articles = $search === ''
            ? LocalCache::store()->remember(
                'home:v' . LocalCache::contentVersion() . ":page:{$pageNumber}",
                self::CACHE_TTL_SECONDS,
                $fetchArticles
            )
            : $fetchArticles();

        return Inertia::render('Public/Home', [
            'articles' => $articles,
            'search' => $search,
        ]);
    }

    public function category(Request $request, string $slug): Response
    {
        $pageNumber = max(1, (int) $request->query('page', 1));
        $version = LocalCache::contentVersion();

        $payload = LocalCache::store()->remember(
            "category:v{$version}:{$slug}:page:{$pageNumber}",
            self::CACHE_TTL_SECONDS,
            function () use ($slug, $pageNumber): array {
                $category = Category::where('slug', $slug)
                    ->where('is_active', true)
                    ->firstOrFail();

                $articles = Article::with('category:id,name,slug')
                    ->published()
                    ->where('category_id', $category->id)
                    ->orderByDesc('published_at')
                    ->orderByDesc('id')
                    ->paginate(9, ['*'], 'page', $pageNumber)
                    ->withPath("/category/{$category->slug}");

                return [
                    'category' => $category,
                    'articles' => $articles,
                ];
            }
        );

        return Inertia::render('Public/Category', $payload);
    }

    public function categories(): Response
    {
        $version = LocalCache::contentVersion();

        $categories = LocalCache::store()->remember(
            "categories:v{$version}",
            self::CACHE_TTL_SECONDS,
            fn () => Category::where('is_active', true)
                ->withCount(['articles' => fn ($q) => $q->published()])
                ->orderBy('name')
                ->get()
        );

        return Inertia::render('Public/Categories', [
            'categories' => $categories,
        ]);
    }

    public function article(string $slug): Response
    {
        $version = LocalCache::contentVersion();

        $payload = LocalCache::store()->remember(
            "article:v{$version}:{$slug}",
            self::CACHE_TTL_SECONDS,
            function () use ($slug): array {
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

                return [
                    'article' => $article,
                    'relatedArticles' => $related,
                ];
            }
        );

        return Inertia::render('Public/Article', $payload);
    }

    public function page(string $slug): Response
    {
        $version = LocalCache::contentVersion();

        $page = LocalCache::store()->remember(
            "page:v{$version}:{$slug}",
            self::CACHE_TTL_SECONDS,
            fn () => Page::where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail()
        );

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
