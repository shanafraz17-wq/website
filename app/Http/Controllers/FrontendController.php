<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\BreakingNews;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class FrontendController extends Controller
{
    public function index()
    {
        $article = new Article();
        $article->title = 'This is a sample article';
        $article->slug = 'this-is-a-sample-article';
        $article->content = 'This is the content of the sample article. It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using, making it look like readable English.';
        $article->status = 'published';
        $article->scheduled_at = null;
        $article->is_breaking = false;
        $article->priority = 0;
        $article->created_at = now();

        $user = new \App\Models\User();
        $user->name = 'John Doe';
        $article->setRelation('user', $user);

        $category = new \App\Models\Category();
        $category->name = 'Technology';
        $category->slug = 'technology';
        $article->setRelation('category', $category);

        $articles = collect([$article]);

        $breakingNews = new BreakingNews();
        $breakingNews->title = 'This is a breaking news item.';
        $breakingNews->link = '#';

        $breakingNews = collect([$breakingNews]);

        return view('frontend.index', compact('articles', 'breakingNews'));
    }

    public function show($slug)
    {
        $article = new Article();
        $article->title = 'This is a sample article';
        $article->slug = 'this-is-a-sample-article';
        $article->content = 'This is the full content of the sample article. It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).';
        $article->status = 'published';
        $article->scheduled_at = null;
        $article->is_breaking = false;
        $article->priority = 0;
        $article->created_at = now();

        $user = new \App\Models\User();
        $user->name = 'Jane Doe';
        $user->email = 'jane.doe@example.com';
        $article->setRelation('user', $user);

        $category = new \App\Models\Category();
        $category->name = 'Technology';
        $category->slug = 'technology';
        $article->setRelation('category', $category);

        $comment = new Comment();
        $comment->content = 'This is a sample comment.';
        $comment->created_at = now();
        $commentUser = new \App\Models\User();
        $commentUser->name = 'John Doe';
        $commentUser->email = 'john.doe@example.com';
        $comment->setRelation('user', $commentUser);

        $article->setRelation('comments', collect([$comment]));

        $relatedArticle = new Article();
        $relatedArticle->title = 'This is a related article';
        $relatedArticle->slug = 'this-is-a-related-article';
        $relatedArticles = collect([$relatedArticle]);

        return view('frontend.show', compact('article', 'relatedArticles'));
    }

    public function category(Request $request, $categorySlug)
    {
        $sort = $request->get('sort', 'latest');

        $category = new Category();
        $category->name = ucwords(str_replace('-', ' ', $categorySlug));
        $category->slug = $categorySlug;

        $article = new Article();
        $article->title = 'This is a sample article in the ' . $category->name . ' category';
        $article->slug = 'this-is-a-sample-article-in-the-' . $categorySlug . '-category';
        $article->content = 'This is the content of the sample article.';
        $article->created_at = now();

        $user = new \App\Models\User();
        $user->name = 'John Doe';
        $article->setRelation('user', $user);

        $article->setRelation('category', $category);

        $articles = new LengthAwarePaginator(collect([$article]), 1, 1, 1);

        $featuredArticle = $article;

        return view('frontend.category', compact('category', 'articles', 'featuredArticle', 'sort'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query', 'sample');
        $categoryId = $request->input('category');
        $dateRange = $request->input('date_range');

        $article = new Article();
        $article->title = 'This is a sample search result';
        $article->slug = 'this-is-a-sample-search-result';
        $article->content = 'This is the content of the sample search result.';
        $article->created_at = now();

        $user = new \App\Models\User();
        $user->name = 'John Doe';
        $article->setRelation('user', $user);

        $category = new \App\Models\Category();
        $category->name = 'Technology';
        $category->slug = 'technology';
        $article->setRelation('category', $category);

        $articles = new LengthAwarePaginator(collect([$article]), 1, 1, 1);

        $categories = collect([$category]);

        return view('frontend.search', compact('articles', 'query', 'categories', 'categoryId', 'dateRange'));
    }

    public function showAmp(Article $article)
    {
        $article->load('user', 'category');
        return view('frontend.show_amp', compact('article'));
    }

    public function politics(Request $request)
    {
        return $this->category($request, 'politics');
    }

    public function tamilNadu(Request $request)
    {
        return $this->category($request, 'tamil-nadu');
    }

    public function india(Request $request)
    {
        return $this->category($request, 'india');
    }

    public function world(Request $request)
    {
        return $this->category($request, 'world');
    }

    public function sports(Request $request)
    {
        return $this.category($request, 'sports');
    }

    public function cinema(Request $request)
    {
        return $this->category($request, 'cinema');
    }

    public function technology(Request $request)
    {
        return $this->category($request, 'technology');
    }
}