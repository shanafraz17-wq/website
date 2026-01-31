<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\BreakingNews;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        return view('frontend.index');
    }

    public function show(Article $article)
    {
        $article->load('user', 'category');
        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->with('user')
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.show', compact('article', 'relatedArticles'));
    }

    public function category(Request $request, Category $category)
    {
        $sort = $request->get('sort', 'latest');
        $articlesQuery = $category->articles()->with('user');

        if ($sort === 'popular') {
            $articlesQuery->orderBy('views_count', 'desc');
        } else {
            $articlesQuery->latest();
        }

        $articles = $articlesQuery->paginate(12);

        $featuredArticle = $category->articles()->with('user')->orderBy('views_count', 'desc')->first();

        return view('frontend.category', compact('category', 'articles', 'featuredArticle', 'sort'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $categoryId = $request->input('category');
        $dateRange = $request->input('date_range');

        $articlesQuery = Article::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('content', 'like', "%{$query}%");
        });

        if ($categoryId) {
            $articlesQuery->where('category_id', $categoryId);
        }

        if ($dateRange) {
            switch ($dateRange) {
                case 'today':
                    $articlesQuery->whereDate('created_at', today());
                    break;
                case 'this_week':
                    $articlesQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $articlesQuery->whereMonth('created_at', now()->month);
                    break;
            }
        }

        $articles = $articlesQuery->with('category', 'user')
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('frontend.search', compact('articles', 'query', 'categories', 'categoryId', 'dateRange'));
    }

    public function showAmp(Article $article)
    {
        $article->load('user', 'category');
        return view('frontend.show_amp', compact('article'));
    }

    public function politics(Request $request)
    {
        $category = Category::where('slug', 'politics')->firstOrFail();
        return $this->category($request, $category);
    }

    public function tamilNadu(Request $request)
    {
        $category = Category::where('slug', 'tamil-nadu')->firstOrFail();
        return $this->category($request, $category);
    }

    public function india(Request $request)
    {
        $category = Category::where('slug', 'india')->firstOrFail();
        return $this->category($request, $category);
    }

    public function world(Request $request)
    {
        $category = Category::where('slug', 'world')->firstOrFail();
        return $this->category($request, $category);
    }

    public function sports(Request $request)
    {
        $category = Category::where('slug', 'sports')->firstOrFail();
        return $this->category($request, $category);
    }

    public function cinema(Request $request)
    {
        $category = Category::where('slug', 'cinema')->firstOrFail();
        return $this->category($request, $category);
    }

    public function technology(Request $request)
    {
        $category = Category::where('slug', 'technology')->firstOrFail();
        return $this->category($request, $category);
    }
}