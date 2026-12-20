<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TopicSuggestion;
use Illuminate\Http\Request;

/**
 * Ek özellik #22: Okuyucu konu önerilerinin admin panelde yönetimi.
 */
class TopicSuggestionController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['yönetici', 'editör'], true), 403);

        $suggestions = TopicSuggestion::with('user')->latest()->paginate(20);

        return view('admin.topic-suggestions.index', compact('suggestions'));
    }

    public function updateStatus(Request $request, TopicSuggestion $suggestion)
    {
        abort_unless(in_array(auth()->user()->role, ['yönetici', 'editör'], true), 403);

        $data = $request->validate([
            'status' => ['required', 'in:bekliyor,kabul,ret'],
        ]);

        $suggestion->update(['status' => $data['status']]);
        ActivityLog::record('güncelledi', $suggestion, 'Konu önerisi durumunu "'.$data['status'].'" yaptı: '.$suggestion->topic);

        return back()->with('success', 'Öneri durumu güncellendi.');
    }

    public function destroy(TopicSuggestion $suggestion)
    {
        abort_unless(auth()->user()->role === 'yönetici', 403);

        $topic = $suggestion->topic;
        $suggestion->delete();
        ActivityLog::record('sildi', null, 'Konu önerisini sildi: '.$topic);

        return back()->with('success', 'Konu önerisi silindi.');
    }
}
