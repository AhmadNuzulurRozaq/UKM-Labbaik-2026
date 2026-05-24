<?php

namespace App\Http\Controllers;

use App\Models\Articles;
use App\Models\Categories;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with a list of articles, category filters, and search.
     */
    public function index(Request $request)
    {
        $search = $request->input('q');
        $categorySlug = $request->input('category');

        $query = Articles::with(['user', 'category'])
            ->where('status', 'published')
            ->latest();

        // Handle Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Handle Category Filter
        if ($categorySlug) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $articles = $query->paginate(6)->withQueryString();
        $categories = Categories::withCount(['article' => function ($q) {
            $q->where('status', 'published');
        }])->get();

        // Get popular articles for sidebar
        $popularArticles = Articles::where('status', 'published')
            ->orderBy('view_count', 'desc')
            ->limit(4)
            ->get();

        $selectedCategory = $categorySlug ? Categories::where('slug', $categorySlug)->first() : null;

        return view('welcome', compact('articles', 'categories', 'popularArticles', 'selectedCategory', 'search'));
    }

    /**
     * Display a specific article's details.
     */
    public function show($slug)
    {
        $article = Articles::with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment view count
        $article->increment('view_count');

        // Fetch related articles (same category, excluding current one)
        $relatedArticles = Articles::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->where('status', 'published')
            ->latest()
            ->limit(3)
            ->get();

        // Fetch all categories for standard sidebar
        $categories = Categories::withCount(['article' => function ($q) {
            $q->where('status', 'published');
        }])->get();

        return view('articles.detail', compact('article', 'relatedArticles', 'categories'));
    }
}
