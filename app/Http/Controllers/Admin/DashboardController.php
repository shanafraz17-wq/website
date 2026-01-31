<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\BreakingNews;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArticles = Article::count();
        $liveArticles = Article::where('status', 'published')->count();
        $draftArticles = Article::where('status', 'draft')->count();
        $scheduledArticles = Article::where('status', 'scheduled')->count();
        $activeBreakingNews = BreakingNews::where('status', 'active')->count();
        $totalViewsToday = DB::table('article_views')->whereDate('viewed_at', today())->count();

        $viewsOverTime = DB::table('article_views')
            ->select(DB::raw('DATE(viewed_at) as date'), DB::raw('count(*) as views'))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->limit(7)
            ->get();

        $categoryPerformance = Category::withCount('articles')
            ->orderBy('articles_count', 'desc')
            ->limit(5)
            ->get();

        $editorActivity = User::withCount('articles')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', ['Admin', 'Editor']);
            })
            ->orderBy('articles_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalArticles',
            'liveArticles',
            'draftArticles',
            'scheduledArticles',
            'activeBreakingNews',
            'totalViewsToday',
            'viewsOverTime',
            'categoryPerformance',
            'editorActivity'
        ));
    }
}