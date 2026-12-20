<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\PageVisit;
use App\Models\SiteSetting;
use App\Models\BlogComment;
use App\Support\BlogHtml;
use App\Support\BlogPageCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('categories')->visibleToPublic()->orderByDesc('published_at')->orderByDesc('created_at')->take(6)->get();
        $featuredBlog = $blogs->first();
        $stats = [
            'blogs' => Blog::visibleToPublic()->count(),
            'categories' => Category::count(),
            'destinations' => Blog::visibleToPublic()->whereNotNull('destination')->distinct('destination')->count('destination'),
            'views' => (int) Blog::visibleToPublic()->sum('views_count'),
        ];

        return view('anasayfa', compact('blogs', 'featuredBlog', 'stats'));
    }

    public function list(Request $request)
    {
        $query = Blog::with('categories')->visibleToPublic()->orderByDesc('published_at')->orderByDesc('created_at');

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($sub) use ($term) {
                $sub->where('title', 'like', '%'.$term.'%')
                    ->orWhere('destination', 'like', '%'.$term.'%')
                    ->orWhere('excerpt', 'like', '%'.$term.'%')
                    ->orWhere('content', 'like', '%'.$term.'%');
            });
        }

        if ($request->filled('kategori')) {
            $category = $request->query('kategori');
            $query->whereHas('categories', function ($categories) use ($category) {
                $categories->where('slug', $category)->orWhere('name', $category);
            });
        }

        if ($request->filled('etiket')) {
            $tag = (string) $request->query('etiket');
            if (DB::connection()->getDriverName() === 'sqlite') {
                $query->where('tags', 'like', '%'.substr(json_encode($tag), 1, -1).'%');
            } else {
                $query->whereJsonContains('tags', $tag);
            }
        }

        if ($request->filled('yil')) {
            $year = (int) $request->query('yil');
            $query->whereYear(DB::raw('COALESCE(published_at, created_at)'), $year);
            if ($request->filled('ay')) {
                $month = (int) $request->query('ay');
                $query->whereMonth(DB::raw('COALESCE(published_at, created_at)'), $month);
            }
        }

        $blogs = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('blogs._list-items', compact('blogs'))->render(),
                'next_page_url' => $blogs->nextPageUrl(),
            ]);
        }

        return view('blogyazilari', array_merge(
            ['blogs' => $blogs],
            $this->sidebarData()
        ));
    }

    public function show(string $slug)
    {
        $blog = BlogPageCache::findPublished($slug);
        abort_unless($blog, 404);

        $blog->views_count = BlogPageCache::changeCounter($blog->id, 'views_count');
        $commentCount = BlogComment::visible()->where('blog_id', $blog->id)->count();
        $comments = BlogComment::visible()
            ->where('blog_id', $blog->id)
            ->whereNull('parent_id')
            ->withCount(['likes', 'dislikes', 'replies'])
            ->with(['user', 'reactions'])
            ->latest()
            ->paginate(15);
        $commentsNextUrl = $comments->hasMorePages()
            ? route('blogs.comments.index', ['slug' => $blog->slug, 'page' => 2])
            : null;
        $canonical = route('blogs.show', $blog->slug);
        $description = $blog->meta_description
            ?: ($blog->excerpt ?: Str::limit(preg_replace('/\s+/', ' ', strip_tags($blog->content)), 160));
        $image = $blog->cover_image
            ? (filter_var($blog->cover_image, FILTER_VALIDATE_URL) ? $blog->cover_image : url($blog->cover_image))
            : null;
        $publishedAt = ($blog->published_at ?? $blog->created_at)->toAtomString();
        $articleSchema = [
            '@type' => 'BlogPosting',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonical],
            'headline' => $blog->title,
            'description' => $description,
            'datePublished' => $publishedAt,
            'dateModified' => $blog->updated_at->toAtomString(),
            'author' => $blog->user
                ? ['@type' => 'Person', 'name' => $blog->user->name]
                : ['@type' => 'Organization', 'name' => SiteSetting::current()->site_name],
            'publisher' => ['@type' => 'Organization', 'name' => SiteSetting::current()->site_name],
            'inLanguage' => 'tr-TR',
            'isAccessibleForFree' => true,
            'articleSection' => $blog->categories->pluck('name')->values()->all(),
            'keywords' => array_values(array_unique(array_merge(
                $blog->tags ?? [],
                $blog->categories->pluck('name')->all()
            ))),
        ];
        if ($image) {
            $articleSchema['image'] = [$image];
        }

        $seo = [
            'title' => $blog->meta_title ?: $blog->title,
            'description' => $description,
            'canonical' => $canonical,
            'image' => $image,
            'published_at' => $publishedAt,
            'modified_at' => $blog->updated_at->toAtomString(),
            'schema' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    $articleSchema,
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Anasayfa', 'item' => url('/')],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog yazıları', 'item' => route('blogs.index')],
                            ['@type' => 'ListItem', 'position' => 3, 'name' => $blog->title, 'item' => $canonical],
                        ],
                    ],
                ],
            ],
        ];

        $isSaved = auth()->check()
            ? auth()->user()->readingList()->where('blog_id', $blog->id)->exists()
            : false;

        return view('blogdetay', array_merge(
            [
                'blog' => $blog,
                'comments' => $comments,
                'commentCount' => $commentCount,
                'commentsNextUrl' => $commentsNextUrl,
                'seo' => $seo,
                'isSaved' => $isSaved,
                'currentReaction' => request()->session()->get('blog_reactions.'.$blog->id),
            ],
            $this->sidebarData()
        ));
    }

    /**
     * Ek özellik #12: Canlı arama önerileri (yazarken JSON öneri döner).
     */
    public function searchSuggestions(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        if (mb_strlen($term) < 2) {
            return response()->json(['items' => []]);
        }

        $items = Blog::visibleToPublic()
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', '%'.$term.'%')
                    ->orWhere('destination', 'like', '%'.$term.'%')
                    ->orWhere('excerpt', 'like', '%'.$term.'%');
            })
            ->orderByDesc('views_count')
            ->take(6)
            ->get(['id', 'title', 'slug', 'destination', 'content'])
            ->map(fn (Blog $b) => [
                'title' => $b->title,
                'destination' => $b->destination,
                'reading_time' => $b->reading_time,
                'url' => route('blogs.show', $b->slug),
            ]);

        return response()->json(['items' => $items]);
    }

    /**
     * Ek özellik #53: Sosyal medya paylaşım sayacını artırır.
     */
    public function share(string $slug): JsonResponse
    {
        $blog = Blog::visibleToPublic()->where('slug', $slug)->first();
        abort_unless($blog, 404);

        $blog->increment('shares_count');
        BlogPageCache::forgetSlug($slug);

        return response()->json(['shares_count' => $blog->fresh()->shares_count]);
    }

    public function react(Request $request, string $slug)
    {
        $data = $request->validate(['reaction' => ['required', 'in:like,dislike']]);
        $blog = BlogPageCache::findPublished($slug);
        abort_unless($blog, 404);

        $next = $data['reaction'];
        $previous = $request->session()->get('blog_reactions.'.$blog->id);
        $counter = $next === 'like' ? 'likes_count' : 'dislikes_count';

        if ($previous !== $next) {
            if (in_array($previous, ['like', 'dislike'], true)) {
                BlogPageCache::changeCounter($blog->id, $previous === 'like' ? 'likes_count' : 'dislikes_count', -1);
            }
            BlogPageCache::changeCounter($blog->id, $counter);
            $request->session()->put('blog_reactions.'.$blog->id, $next);
        }

        return redirect()->route('blogs.show', $slug)->with('reaction_saved', true);
    }

    private function sidebarData(): array
    {
        $publishedBlogs = Blog::visibleToPublic();

        $categories = Category::whereHas('blogs', function ($blogs) {
            $blogs->visibleToPublic();
        })->orderBy('name')->get();

        $tagCounts = [];
        foreach ((clone $publishedBlogs)->get(['tags']) as $b) {
            foreach (($b->tags ?? []) as $t) {
                $t = trim((string) $t);
                if ($t !== '') {
                    $tagCounts[$t] = ($tagCounts[$t] ?? 0) + 1;
                }
            }
        }
        arsort($tagCounts);
        $tags = collect(array_keys($tagCounts))->sort()->values();
        $maxTagCount = max(1, count($tagCounts) ? max($tagCounts) : 1);
        $tagCloud = collect($tagCounts)->map(function ($count, $name) use ($maxTagCount) {
            $weight = $maxTagCount === 1 ? 2 : (int) ceil(($count / $maxTagCount) * 4);

            return ['name' => $name, 'count' => $count, 'weight' => $weight];
        })->values();

        // Ek özellik #14: Yıl / Ay arşivi
        $turkishMonths = [
            1 => 'Ocak', 2 => 'Şubat', 3 => 'Mart', 4 => 'Nisan',
            5 => 'Mayıs', 6 => 'Haziran', 7 => 'Temmuz', 8 => 'Ağustos',
            9 => 'Eylül', 10 => 'Ekim', 11 => 'Kasım', 12 => 'Aralık',
        ];
        $archives = (clone $publishedBlogs)
            ->get(['published_at', 'created_at'])
            ->map(fn (Blog $b) => $b->published_at ?? $b->created_at)
            ->filter()
            ->groupBy(fn ($dt) => $dt->format('Y-m'))
            ->map(function ($items, $ym) use ($turkishMonths) {
                [$y, $m] = array_map('intval', explode('-', $ym));

                return [
                    'year' => $y,
                    'month' => $m,
                    'label' => ($turkishMonths[$m] ?? $m).' '.$y,
                    'count' => $items->count(),
                ];
            })
            ->sortKeysDesc()
            ->values();

        // Ek özellik #15: Trend yazılar (son 7 gün sayfa ziyaretine göre)
        $trendingIds = PageVisit::whereNotNull('blog_id')
            ->where('visited_at', '>=', now()->subDays(7))
            ->select('blog_id', DB::raw('COUNT(*) as visit_total'))
            ->groupBy('blog_id')
            ->orderByDesc('visit_total')
            ->take(5)
            ->pluck('visit_total', 'blog_id');

        if ($trendingIds->isNotEmpty()) {
            $trendingBlogs = Blog::visibleToPublic()
                ->whereIn('id', $trendingIds->keys())
                ->get()
                ->sortByDesc(fn (Blog $b) => $trendingIds[$b->id] ?? 0)
                ->values();
            foreach ($trendingBlogs as $tb) {
                $tb->recent_visits = (int) ($trendingIds[$tb->id] ?? 0);
            }
        } else {
            $trendingBlogs = (clone $publishedBlogs)->orderByDesc('views_count')->take(5)->get();
        }

        $mostReadBlogs = (clone $publishedBlogs)
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $latestBlogs = (clone $publishedBlogs)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return compact('categories', 'tags', 'tagCloud', 'archives', 'trendingBlogs', 'mostReadBlogs', 'latestBlogs');
    }
}
