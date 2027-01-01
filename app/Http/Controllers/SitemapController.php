<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Page;
use App\Support\LocalCache;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $version = LocalCache::contentVersion();

        $xml = LocalCache::store()->remember("sitemap:v{$version}", 300, function (): string {
            $articles = Article::published()
                ->orderByDesc('published_at')
                ->get(['slug', 'updated_at', 'published_at']);

            $categories = Category::where('is_active', true)
                ->get(['slug', 'updated_at']);

            $pages = Page::where('is_active', true)
                ->get(['slug', 'updated_at']);

            return view('sitemap', compact('articles', 'categories', 'pages'))->render();
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
