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
        | SEO (title, description, tags, canonical, sharing image)
        |--------------------------------------------------------------------------
        | Read from the hidden note at the top of the content (app/Support/BlogSeo.php),
        | then removed from the content shown on the page (not saved).
        */

        $seo = \App\Support\BlogSeo::forPage($blog);
        $blog->setAttribute('content', \App\Support\BlogSeo::strip($blog->content));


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
            'seo',
            'blog',
            'recentBlogs',
            'moreBlogs',
            'readingTime'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Blog Sitemap (/sitemap-blog.xml)
    |--------------------------------------------------------------------------
    | Lists the blog page and every published post for Google. New posts appear
    | automatically. The main /sitemap.xml (public/sitemap.xml) is unchanged.
    */

    public function sitemap()
    {
        $blogs = Blog::where('status', 'published')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->get(['slug', 'updated_at', 'published_at']);

        $base = 'https://bookorapublishing.com';
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $latest = $blogs->max('updated_at');
        $xml .= '  <url><loc>' . $base . '/blog</loc>'
            . ($latest ? '<lastmod>' . $latest->toAtomString() . '</lastmod>' : '')
            . '</url>' . "\n";

        foreach ($blogs as $blog) {
            $date = $blog->updated_at ?? $blog->published_at;
            $xml .= '  <url><loc>' . e($base . '/blog/' . $blog->slug) . '</loc>'
                . ($date ? '<lastmod>' . $date->toAtomString() . '</lastmod>' : '')
                . '</url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
