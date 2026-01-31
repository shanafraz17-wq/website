<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['category', 'user']);

        // Filtering
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('author')) {
            $query->where('user_id', $request->author);
        }

        $articles = $query->latest()->paginate(15);
        $categories = Category::all();
        $authors = User::whereHas('role', function ($q) {
            $q->whereIn('name', ['Admin', 'Editor']);
        })->get();

        return view('admin.articles.index', compact('articles', 'categories', 'authors'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.articles.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:articles',
            'content' => 'required|string',
            'image' => 'nullable|image',
            'status' => 'required|in:published,draft,scheduled',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'scheduled_at' => 'nullable|date',
            'is_breaking' => 'boolean',
            'homepage_priority' => 'nullable|integer|min:1|max:10',
            'is_editors_pick' => 'boolean',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $data = $request->except(['_token', 'tags', 'image']);
        $data['user_id'] = Auth::id();
        $data['slug'] = Str::slug($request->title);


        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $article = Article::create($data);

        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.articles.edit', compact('article', 'categories', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('articles')->ignore($article->id)],
            'content' => 'required|string',
            'image' => 'nullable|image',
            'status' => 'required|in:published,draft,scheduled',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'scheduled_at' => 'nullable|date',
            'is_breaking' => 'boolean',
            'homepage_priority' => 'nullable|integer|min:1|max:10',
            'is_editors_pick' => 'boolean',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $data = $request->except(['_token', 'tags', 'image']);
        $data['is_breaking'] = $request->has('is_breaking');
        $data['is_editors_pick'] = $request->has('is_editors_pick');

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            $data['image'] = $request->file('image')->store('images', 'public');
        }

            $article->update($data);
            
            if ($request->has('tags')) {
                $article->tags()->sync($request->tags);
            }
        }

        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Article deleted successfully.');
    }
}