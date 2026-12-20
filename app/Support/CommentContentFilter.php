<?php

namespace App\Support;

use Illuminate\Support\Str;

class CommentContentFilter
{
    public function rejectionMessage(string $content): ?string
    {
        $normalized = $this->normalize($content);

        foreach ($this->blockedTerms() as $term) {
            $needle = $this->normalize($term);
            if ($needle === '') {
                continue;
            }

            $words = explode(' ', $needle);
            $wordPatterns = array_map(function ($word) {
                $letters = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);

                return implode('[^a-z0-9]*', array_map(fn ($letter) => preg_quote($letter, '/'), $letters));
            }, $words);
            $pattern = '/(?<![a-z0-9])'.implode('[^a-z0-9]+', $wordPatterns).'(?![a-z0-9])/u';

            if (preg_match($pattern, $normalized)) {
                return 'Yorumunuz uygun olmayan argo, hakaret veya değerleri hedef alan bir ifade içeriyor. Lütfen metni düzenleyip tekrar deneyin.';
            }
        }

        return null;
    }

    /**
     * Ek özellik #45: Config dosyasındaki sabit liste + yöneticinin panelden
     * eklediği yasaklı kelimeler (her satıra bir kelime) birleştirilir.
     */
    public function blockedTerms(): array
    {
        $panelTerms = [];
        try {
            $raw = (string) \App\Models\SiteSetting::current()->blocked_terms;
            $panelTerms = array_filter(array_map('trim', preg_split('/[\r\n,]+/u', $raw) ?: []));
        } catch (\Throwable $e) {
            // Ayar tablosu henüz yoksa yalnızca config listesi kullanılır.
        }

        return array_values(array_unique(array_merge(config('comments.blocked_terms', []), $panelTerms)));
    }

    private function normalize(string $value): string
    {
        $value = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace('/(?<=\pL)[^\pL\pN\s]+(?=\pL)/u', '', $value) ?? $value;
        $value = Str::ascii(mb_strtolower($value, 'UTF-8'));
        $value = preg_replace('/(.)\\1{2,}/u', '$1$1', $value) ?? $value;
        $value = preg_replace('/[^a-z0-9]+/u', ' ', $value) ?? $value;

        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }
}
