<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Featured Blogs
        |--------------------------------------------------------------------------
        */

        $featuredBlogs = Blog::with(['category', 'author'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Recent Blogs
        |--------------------------------------------------------------------------
        */

        $featuredIds = $featuredBlogs->pluck('id');

        $recentBlogs = Blog::with(['category', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->when($featuredIds->isNotEmpty(), function ($query) use ($featuredIds) {
                $query->whereNotIn('id', $featuredIds);
            })
            ->latest('published_at')
            ->take(6)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | More Blogs
        |--------------------------------------------------------------------------
        */

        $excludedIds = $featuredIds
            ->merge($recentBlogs->pluck('id'))
            ->unique();

        $moreBlogs = Blog::with(['category', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            // ->when($excludedIds->isNotEmpty(), function ($query) use ($excludedIds) {
            //     $query->whereNotIn('id', $excludedIds);
            // })
            ->latest('published_at')
            ->take(6)
            ->get();


        return view('blog', compact(
            'featuredBlogs',
            'recentBlogs',
            'moreBlogs'
        ));
    }

    public function show($slug)
    {
        /*
        |--------------------------------------------------------------------------
        | Current Blog
        |--------------------------------------------------------------------------
        */

        $blog = Blog::with(['category', 'author'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Reading Time
        |--------------------------------------------------------------------------
        */

        $wordCount = str_word_count(
            strip_tags($blog->content ?? '')
        );

        $readingTime = max(1, ceil($wordCount / 200));


        /*
        |--------------------------------------------------------------------------
        | Recent Blogs Sidebar
        |--------------------------------------------------------------------------
        */

        $recentBlogs = Blog::with(['category', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | More Blogs
        |--------------------------------------------------------------------------
        */

        $moreBlogs = Blog::with(['category', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(6)
            ->get();


        return view('blog-single', compact(
            'blog',
            'recentBlogs',
            'moreBlogs',
            'readingTime'
        ));
    }
}
