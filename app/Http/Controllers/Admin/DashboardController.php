<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_articles' => Article::count(),
                'published_articles' => Article::where('status', 'published')->count(),
                'draft_articles' => Article::where('status', 'draft')->count(),
                'categories_count' => Category::count(),
                'pages_count' => Page::count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recentArticles' => Article::with('category:id,name')
                ->latest()
                ->limit(5)
                ->get(['id', 'category_id', 'title', 'slug', 'status', 'published_at', 'created_at']),
            'recentMessages' => ContactMessage::latest()
                ->limit(5)
                ->get(['id', 'name', 'email', 'subject', 'is_read', 'created_at']),
        ]);
    }
}
