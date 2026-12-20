<?php

namespace App\Http\Controllers;

use App\Models\TopicSuggestion;
use App\Notifications\SiteNotification;
use App\Support\SiteNotificationService;
use Illuminate\Http\Request;

/**
 * Ek özellik #22: Okuyucunun rota / konu önermesi.
 */
class TopicSuggestionController extends Controller
{
    public function create()
    {
        return view('topic-suggestions.create');
    }

    public function store(Request $request, SiteNotificationService $notifications)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'topic' => ['required', 'string', 'min:5', 'max:200'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'Ad soyad alanı zorunludur.',
            'email.required' => 'E-posta adresi zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi girin.',
            'topic.required' => 'Önermek istediğiniz rota veya konu başlığı zorunludur.',
            'topic.min' => 'Konu başlığı en az 5 karakter olmalıdır.',
        ]);

        $suggestion = TopicSuggestion::create([
            'user_id' => $request->user()?->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'topic' => $data['topic'],
            'message' => $data['message'] ?? null,
            'status' => 'bekliyor',
        ]);

        $notifications->notifyAdministrators(new SiteNotification(
            'Yeni rota / konu önerisi',
            $suggestion->name.' bir konu önerdi: '.$suggestion->topic,
            'message',
            '/admin/konu-onerileri',
            'bi-lightbulb'
        ));

        return redirect()->route('topic-suggestions.create')
            ->with('success', 'Rota öneriniz alındı! İnceledikten sonra yayın planımıza ekleyeceğiz.');
    }
}
