<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\SiteSetting;
use Illuminate\Http\Response;

/**
 * Ek özellik #49: RSS 2.0 beslemesi.
 */
class RssController extends Controller
{
    public function index(): Response
    {
        $settings = SiteSetting::current();
        $blogs = Blog::with(['categories', 'user'])
            ->visibleToPublic()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(20)
            ->get();

        return response()
            ->view('rss', compact('settings', 'blogs'))
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
