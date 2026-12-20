<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Ek özellik #51: Herkese açık REST API ve API dokümanı.
 */
class BlogApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Blog::with(['categories:id,name,slug', 'user:id,name'])
            ->visibleToPublic()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at');

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', '%'.$term.'%')
                    ->orWhere('destination', 'like', '%'.$term.'%')
                    ->orWhere('excerpt', 'like', '%'.$term.'%');
            });
        }

        if ($request->filled('kategori')) {
            $slug = (string) $request->query('kategori');
            $query->whereHas('categories', fn ($c) => $c->where('slug', $slug));
        }

        $blogs = $query->paginate(10);

        return response()->json([
            'site' => SiteSetting::current()->site_name,
            'total' => $blogs->total(),
            'page' => $blogs->currentPage(),
            'last_page' => $blogs->lastPage(),
            'data' => $blogs->getCollection()->map(fn (Blog $b) => [
                'id' => $b->id,
                'title' => $b->title,
                'slug' => $b->slug,
                'destination' => $b->destination,
                'best_season' => $b->best_season,
                'budget' => $b->budget,
                'reading_time_min' => $b->reading_time,
                'excerpt' => $b->excerpt,
                'cover_image' => $b->cover_image,
                'tags' => $b->tags ?? [],
                'categories' => $b->categories->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug])->values(),
                'author' => $b->user?->name,
                'views_count' => $b->views_count,
                'likes_count' => $b->likes_count,
                'shares_count' => $b->shares_count,
                'published_at' => optional($b->published_at ?? $b->created_at)->toAtomString(),
                'url' => route('blogs.show', $b->slug),
            ]),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $blog = Blog::with(['categories:id,name,slug', 'user:id,name'])
            ->visibleToPublic()
            ->where('slug', $slug)
            ->first();

        if (! $blog) {
            return response()->json(['message' => 'Yazı bulunamadı.'], 404);
        }

        return response()->json([
            'data' => [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'destination' => $blog->destination,
                'best_season' => $blog->best_season,
                'budget' => $blog->budget,
                'reading_time_min' => $blog->reading_time,
                'excerpt' => $blog->excerpt,
                'content_html' => $blog->content,
                'cover_image' => $blog->cover_image,
                'tags' => $blog->tags ?? [],
                'categories' => $blog->categories->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug])->values(),
                'author' => $blog->user?->name,
                'views_count' => $blog->views_count,
                'likes_count' => $blog->likes_count,
                'shares_count' => $blog->shares_count,
                'published_at' => optional($blog->published_at ?? $blog->created_at)->toAtomString(),
                'url' => route('blogs.show', $blog->slug),
            ],
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = Category::withCount(['blogs' => fn ($q) => $q->visibleToPublic()])
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json(['data' => $categories]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'site' => SiteSetting::current()->site_name,
            'published_blogs' => Blog::visibleToPublic()->count(),
            'categories' => Category::count(),
            'total_views' => (int) Blog::visibleToPublic()->sum('views_count'),
            'total_likes' => (int) Blog::visibleToPublic()->sum('likes_count'),
        ]);
    }

    public function docs()
    {
        $sampleBlog = Blog::visibleToPublic()->latest('published_at')->first();

        return view('api-docs', compact('sampleBlog'));
    }
}
