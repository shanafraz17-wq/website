<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BreakingNews;
use Illuminate\Http\Request;

class BreakingNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $breakingNews = BreakingNews::latest()->get();
        return view('admin.breaking-news.index', compact('breakingNews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.breaking-news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);

        BreakingNews::create($request->all());

        return redirect()->route('admin.breaking-news.index')->with('success', 'Breaking news created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BreakingNews $breakingNews)
    {
        return view('admin.breaking-news.show', compact('breakingNews'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BreakingNews $breakingNews)
    {
        $allBreakingNews = BreakingNews::latest()->get();
        return view('admin.breaking-news.index', ['newsItem' => $breakingNews, 'allBreakingNews' => $allBreakingNews]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BreakingNews $breakingNews)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);

        $breakingNews->update($request->all());

        return redirect()->route('admin.breaking-news.index')->with('success', 'Breaking news updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BreakingNews $breakingNews)
    {
        $breakingNews->delete();

        return redirect()->route('admin.breaking-news.index')->with('success', 'Breaking news deleted successfully.');
    }
}