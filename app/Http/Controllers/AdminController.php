<?php

namespace App\Http\Controllers;

use App\Models\Articles;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard with statistics and recent activity.
     */
    public function dashboard()
    {
        $articleCount = Articles::count();
        $categoryCount = Categories::count();
        $totalViews = Articles::sum('view_count');
        
        $recentArticles = Articles::with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('articleCount', 'categoryCount', 'totalViews', 'recentArticles'));
    }

    /*
    |--------------------------------------------------------------------------
    | ARTICLE MANAGEMENT (CRUD)
    |--------------------------------------------------------------------------
    */

    /**
     * Display a list of all articles.
     */
    public function manageArticle()
    {
        $articles = Articles::with(['category', 'user'])->latest()->get();
        $countArticle = Articles::count();
        $categories = Categories::all();
        
        return view('admin.manageArticle', compact('articles', 'categories', 'countArticle'));
    }

    /**
     * Show the form to create a new article.
     */
    public function addArticle()
    {
        $categories = Categories::all();
        return view('admin.addArticle', compact('categories'));
    }

    /**
     * Store a newly created article.
     */
    public function storeArticle(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $fileName = null;
        if ($request->hasFile('image')) {
            $fileName = $request->file('image')->store('articles', 'public');
        }

        // Handle Slug uniqueness
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Articles::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Articles::create([
            'article_code' => Str::random(10),
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'content' => $request->content,
            'image' => $fileName,
            'status' => $request->status,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.manageArticle')->with('status', 'Artikel berhasil ditambahkan!');
    }

    /**
     * Show the form to edit an existing article.
     */
    public function editArticle($id)
    {
        $article = Articles::findOrFail($id);
        $categories = Categories::all();
        
        return view('admin.editArticle', compact('article', 'categories'));
    }

    /**
     * Update the specified article.
     */
    public function updateArticle(Request $request, $id)
    {
        $article = Articles::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $fileName = $article->image;
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
            }
            $fileName = $request->file('image')->store('articles', 'public');
        }

        // Regenerate slug if title changes
        $slug = $article->slug;
        if ($article->title !== $request->title) {
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $count = 1;
            while (Articles::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
        }

        $article->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'content' => $request->content,
            'image' => $fileName,
            'status' => $request->status,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.manageArticle')->with('status', 'Artikel berhasil diperbarui!');
    }

    /**
     * Delete the specified article.
     */
    public function deleteArticle($id)
    {
        $article = Articles::findOrFail($id);

        // Delete image from disk
        if ($article->image && Storage::disk('public')->exists($article->image)) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('admin.manageArticle')->with('status', 'Artikel berhasil dihapus!');
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORY MANAGEMENT (CRUD)
    |--------------------------------------------------------------------------
    */

    /**
     * Display all categories.
     */
    public function manageCategory()
    {
        $categories = Categories::withCount('article')->get();
        return view('admin.manageCategory', compact('categories'));
    }

    /**
     * Store a newly created category.
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Categories::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Categories::create([
            'name' => $request->name,
            'description' => $request->description,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.manageCategory')->with('status', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Show the form to edit an existing category.
     */
    public function editCategory($id)
    {
        $category = Categories::findOrFail($id);
        return view('admin.editCategory', compact('category'));
    }

    /**
     * Update the specified category.
     */
    public function updateCategory(Request $request, $id)
    {
        $category = Categories::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $slug = $category->slug;
        if ($category->name !== $request->name) {
            $slug = Str::slug($request->name);
            $originalSlug = $slug;
            $count = 1;
            while (Categories::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
        }

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.manageCategory')->with('status', 'Kategori berhasil diperbarui!');
    }

    /**
     * Delete the specified category.
     */
    public function deleteCategory($id)
    {
        $category = Categories::findOrFail($id);
        
        // Find and delete all articles' images under this category first
        $articles = Articles::where('category_id', $category->id)->get();
        foreach ($articles as $article) {
            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
            }
        }

        // Delete category (articles will cascade delete based on migration constraint)
        $category->delete();

        return redirect()->route('admin.manageCategory')->with('status', 'Kategori berhasil dihapus beserta seluruh artikel di dalamnya!');
    }
}
