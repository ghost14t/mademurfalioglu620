<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

/**
 * Ek özellik #6: Okuma listesi / yer imi (yazıyı kaydetme).
 */
class ReadingListController extends Controller
{
    public function index(Request $request)
    {
        $blogs = $request->user()
            ->readingList()
            ->with('categories')
            ->visibleToPublic()
            ->orderByDesc('reading_list_items.created_at')
            ->paginate(12);

        return view('reading-list.index', compact('blogs'));
    }

    public function toggle(Request $request, Blog $blog)
    {
        $user = $request->user();
        $exists = $user->readingList()->where('blog_id', $blog->id)->exists();

        if ($exists) {
            $user->readingList()->detach($blog->id);
            $saved = false;
            $message = 'Yazı okuma listenizden çıkarıldı.';
        } else {
            $user->readingList()->attach($blog->id);
            $saved = true;
            $message = 'Yazı okuma listenize kaydedildi.';
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'saved' => $saved,
                'message' => $message,
                'count' => $user->readingList()->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}
