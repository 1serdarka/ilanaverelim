<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['category', 'user'])
                    ->published();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%')
                  ->orWhere('excerpt', 'like', '%' . $search . '%');
            });
        }

        $posts = $query->latest('published_at')->paginate(12)->withQueryString();
        $categories = Category::withCount('listings')->get();

        return view('blog.index', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::with(['category', 'user'])
                   ->published()
                   ->where('slug', $slug)
                   ->firstOrFail();
        
        $post->increment('view_count');
        
        $relatedPosts = Post::published()
                           ->where('category_id', $post->category_id)
                           ->where('id', '!=', $post->id)
                           ->latest('published_at')
                           ->take(4)
                           ->get();
        
        $categories = Category::withCount('listings')->get();

        return view('blog.show', compact('post', 'relatedPosts', 'categories'));
    }
}
