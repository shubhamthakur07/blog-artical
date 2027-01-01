<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $counts = DB::selectOne(
            "SELECT
                (SELECT COUNT(*) FROM articles) AS total_articles,
                (SELECT COUNT(*) FROM articles WHERE status = 'published') AS published_articles,
                (SELECT COUNT(*) FROM articles WHERE status = 'draft') AS draft_articles,
                (SELECT COUNT(*) FROM categories) AS categories_count,
                (SELECT COUNT(*) FROM pages) AS pages_count,
                (SELECT COUNT(*) FROM contact_messages WHERE is_read = false) AS unread_messages"
        );

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_articles' => (int) ($counts->total_articles ?? 0),
                'published_articles' => (int) ($counts->published_articles ?? 0),
                'draft_articles' => (int) ($counts->draft_articles ?? 0),
                'categories_count' => (int) ($counts->categories_count ?? 0),
                'pages_count' => (int) ($counts->pages_count ?? 0),
                'unread_messages' => (int) ($counts->unread_messages ?? 0),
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
