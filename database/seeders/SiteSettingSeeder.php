<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::updateOrCreate(['id' => 1], [
            'site_name' => 'Pusula Gezi',
            'tagline' => 'Şehirler, rotalar ve keşif notları',
            'site_description' => 'Türkiye ve dünyadan özgün gezi rehberleri, bütçe dostu rotalar, yerel lezzetler ve yola çıkacaklar için pratik notlar.',
            'meta_title' => 'Pusula Gezi · Şehirler, Rotalar ve Keşif Notları',
            'meta_description' => 'Kapadokya’dan Lizbon’a, Doğu Ekspresi’nden Ege kıyılarına kadar denenmiş gezi rehberleri ve rota önerileri.',
            'meta_keywords' => 'gezi blogu, seyahat rehberi, türkiye rotaları, bütçe dostu tatil, doğa kamp, pusula gezi',
            'geo_region' => 'Istanbul',
            'geo_locality' => 'İstanbul',
            'geo_country' => 'TR',
            'geo_latitude' => 41.0082000,
            'geo_longitude' => 28.9784000,
            'about_eyebrow' => 'PUSULA GEZİ HAKKINDA',
            'about_title' => 'Yola çıkmak için tek gereken iyi bir rota.',
            'about_intro' => 'Merhaba, ben M. Adem Urfalıoğlu. Pusula Gezi’de gezdiğim şehirleri, bütçe planlarını ve yolda işinize yarayacak pratik ipuçlarını paylaşıyorum.',
            'about_story_title' => 'Bu blog nasıl doğdu?',
            'about_content' => '<p><strong>Pusula Gezi</strong>, sadece turistik listeler sıralamak yerine gerçekten denenmiş yürüyüş rotalarını, mevsim önerilerini ve yerel durakları bir araya getiren bağımsız bir seyahat rehberidir.</p><p>Her yazının başında yer alan <strong>Rota Bilgi Kartı</strong> sayesinde gideceğiniz şehri, en uygun mevsimi ve tahmini bütçeyi saniyeler içinde görebilirsiniz. Beğendiğiniz yazıları <strong>Okuma Listenize</strong> kaydedebilir, yeni rota önerilerinizi <strong>Konu Öner</strong> sayfasından bana iletebilirsiniz.</p>',
            'blocked_terms' => "spam link\nbedava bonus\nyasadışı bahis",
        ]);

        SiteSetting::clearCache();
    }
}
