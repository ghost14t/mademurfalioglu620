<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BlogComment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function mine(Request $request)
    {
        return $this->commentsFor($request->user(), true);
    }

    public function show(User $user)
    {
        return $this->commentsFor($user, (int) auth()->id() === (int) $user->id);
    }

    /**
     * Ek özellik #47: Kullanıcı kendi verilerini JSON olarak indirir (KVKK hakkı).
     */
    public function exportData(Request $request)
    {
        $user = $request->user();
        $payload = [
            'exported_at' => now()->toAtomString(),
            'account' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'created_at' => $user->created_at?->toAtomString(),
                'last_login_at' => $user->last_login_at?->toAtomString(),
            ],
            'reading_list' => $user->readingList()->get(['blogs.id', 'blogs.title', 'blogs.slug'])->toArray(),
            'comments' => $user->blogComments()->with('blog:id,title,slug')->get(['id', 'blog_id', 'body', 'status', 'created_at'])->toArray(),
        ];

        $filename = 'verilerim-'.$user->id.'-'.now()->format('Y-m-d').'.json';

        return response(
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]
        );
    }

    /**
     * Ek özellik #47: Kullanıcı şifresini doğrulayarak hesabını kalıcı olarak siler.
     */
    public function destroyAccount(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Hesabınızı silmek için mevcut şifrenizi girmeniz gerekir.',
        ]);

        $user = $request->user();
        if (! Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['password' => 'Girdiğiniz şifre hatalı.']);
        }

        if ($user->role === 'yönetici' && User::where('role', 'yönetici')->count() <= 1) {
            return back()->withErrors(['password' => 'Sistemdeki son yönetici hesabı silinemez.']);
        }

        ActivityLog::record('sildi', $user, $user->name.' kendi hesabını kalıcı olarak sildi.');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $user->delete();

        return redirect('/')->with('status', 'Hesabınız ve ilişkili verileriniz başarıyla silindi.');
    }

    private function commentsFor(User $user, bool $isOwner)
    {
        $comments = BlogComment::with('blog:id,title,slug')
            ->where('user_id', $user->id)
            ->when(! $isOwner, fn ($query) => $query->where('status', 'visible'))
            ->whereHas('blog', fn ($query) => $query->visibleToPublic())
            ->latest()
            ->paginate(20);

        $savedCount = $isOwner ? $user->readingList()->count() : 0;

        return view('profile.show', compact('user', 'comments', 'isOwner', 'savedCount'));
    }
}
