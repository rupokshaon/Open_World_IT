<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;
use App\Models\Blog;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [];

        // 🔹 Static Pages
        $staticPages = [
            '',
            'about',
            'pricing',
            'events',
            'technology',
            'privacy',
            'contact',
            'blogs',
        ];

        foreach ($staticPages as $page) {
            $urls[] = [
                'loc' => URL::to($page),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // 🔹 Dynamic Service Pages
        $servicePages = [
            'ai-software-dev',
            'backend-dev',
            'digital-market',
            'full-stack-dev',
            'it-consult',
            'logo-design',
            'seo',
            'software-dev',
            'video-edit',
            'web-design',
            'web-dev',
            'worepress', // matches the route in routes/web.php
        ];

        foreach ($servicePages as $service) {
            $urls[] = [
                'loc' => URL::to("services/{$service}"),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // 🔹 Dynamic Blogs (from database)
        $blogs = Blog::select('slug', 'updated_at')->latest('updated_at')->get();
        foreach ($blogs as $blog) {
            $urls[] = [
                'loc' => URL::to("blogs/{$blog->slug}"),
                'changefreq' => 'daily',
                'priority' => '0.9',
                'lastmod' => optional($blog->updated_at)->toAtomString(),
            ];
        }

        // 🔹 Generate XML Response
        $content = view('sitemap', compact('urls'));
        return response($content, 200)->header('Content-Type', 'application/xml');
    }
}
