<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\Category;
use App\Models\SiteSetting;
use App\Models\TopicSuggestion;
use App\Models\User;
use App\Models\WebBanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Ek özellik #56: Yönergedeki tüm temel ve ek özellikleri doğrulayan kapsamlı Feature testleri.
 */
class PusulaGeziTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::create([
            'site_name' => 'Pusula Gezi',
            'tagline' => 'Şehirler, rotalar ve keşif notları',
            'blocked_terms' => "yasakreklam\nspam link",
        ]);
        SiteSetting::clearCache();
    }

    public function test_public_and_seo_pages_load_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Pusula Gezi');
        $this->get('/blog-yazilarim')->assertOk();
        $this->get('/hakkimda')->assertOk();
        $this->get('/iletisim')->assertOk();
        $this->get('/konu-oner')->assertOk();
        $this->get('/kvkk')->assertOk();
        $this->get('/api-dokumani')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    }

    public function test_auth_register_login_and_logout_work_with_local_test_domain(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Test Okur',
            'email' => 'yeni@pusulagezi.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => 'yeni@pusulagezi.test',
            'password' => 'password123',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
    }

    public function test_blog_detail_travel_card_reading_time_reactions_and_share_counter(): void
    {
        $blog = Blog::create([
            'title' => 'Kapadokya Test Rehberi',
            'slug' => 'kapadokya-test-rehberi',
            'destination' => 'Nevşehir, Türkiye',
            'best_season' => 'İlkbahar',
            'budget' => '5.000 TL',
            'content' => '<h2>Giriş</h2><p>'.str_repeat('Kapadokya güzel bir rotadır. ', 50).'</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blogs.show', $blog->slug))
            ->assertOk()
            ->assertSee('Kapadokya Test Rehberi')
            ->assertSee('Nevşehir, Türkiye')
            ->assertSee('5.000 TL');

        $this->post(route('blogs.reaction', $blog->slug), ['reaction' => 'like'])
            ->assertRedirect(route('blogs.show', $blog->slug));

        $this->postJson(route('blogs.share', $blog->slug))
            ->assertOk()
            ->assertJson(['shares_count' => 1]);
    }

    public function test_live_search_filters_archive_rss_and_rest_api(): void
    {
        $cat = Category::create(['name' => 'Türkiye Rotaları', 'slug' => 'turkiye-rotalari']);
        $blog = Blog::create([
            'title' => 'Kaş ve Kekova Rehberi',
            'slug' => 'kas-ve-kekova-rehberi',
            'destination' => 'Antalya',
            'tags' => ['Kaş', 'Akdeniz'],
            'content' => '<p>Turkuaz koylar.</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
        $blog->categories()->attach($cat);

        $this->getJson(route('blogs.search-suggestions', ['q' => 'Kaş']))
            ->assertOk()
            ->assertJsonPath('items.0.title', 'Kaş ve Kekova Rehberi');

        $this->get(route('blogs.index', ['kategori' => 'turkiye-rotalari']))->assertOk()->assertSee('Kaş ve Kekova Rehberi');
        $this->get(route('blogs.index', ['etiket' => 'Kaş']))->assertOk()->assertSee('Kaş ve Kekova Rehberi');
        $this->get(route('blogs.index', ['yil' => now()->year, 'ay' => now()->month]))->assertOk()->assertSee('Kaş ve Kekova Rehberi');

        $this->get('/rss.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->assertSee('Kaş ve Kekova Rehberi', false);

        $this->getJson('/api/v1/blogs')->assertOk()->assertJsonPath('data.0.slug', 'kas-ve-kekova-rehberi');
        $this->getJson('/api/v1/blogs/kas-ve-kekova-rehberi')->assertOk()->assertJsonPath('data.destination', 'Antalya');
        $this->getJson('/api/v1/categories')->assertOk()->assertJsonPath('data.0.slug', 'turkiye-rotalari');
        $this->getJson('/api/v1/stats')->assertOk()->assertJsonPath('published_blogs', 1);
    }

    public function test_reading_list_and_profile_data_export_and_account_deletion(): void
    {
        $user = User::factory()->create([
            'role' => 'kullanıcı',
            'password' => Hash::make('secret123'),
        ]);
        $blog = Blog::create([
            'title' => 'Prag Rehberi',
            'slug' => 'prag-rehberi',
            'content' => '<p>İçerik</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($user)
            ->postJson(route('reading-list.toggle', $blog))
            ->assertOk()
            ->assertJson(['saved' => true]);

        $this->actingAs($user)
            ->get(route('reading-list.index'))
            ->assertOk()
            ->assertSee('Prag Rehberi');

        $this->actingAs($user)
            ->get(route('profile.export'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json; charset=UTF-8');

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'secret123'])
            ->assertRedirect('/');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_comments_and_panel_blocked_words_filter(): void
    {
        $user = User::factory()->create(['role' => 'kullanıcı']);
        $blog = Blog::create([
            'title' => 'Mardin Rehberi',
            'slug' => 'mardin-rehberi',
            'content' => '<p>Taş sokaklar.</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        // Panelden tanımlanan yasaklı kelime engellenmeli (#45)
        $this->actingAs($user)
            ->post(route('blogs.comments.store', $blog->slug), ['body' => 'Bu bir yasakreklam yorumudur'])
            ->assertRedirect();
        $this->assertDatabaseCount('blog_comments', 0);

        // Temiz yorum kaydedilmeli
        $this->actingAs($user)
            ->post(route('blogs.comments.store', $blog->slug), ['body' => 'Harika bir gezi rehberi olmuş!'])
            ->assertRedirect();
        $this->assertDatabaseHas('blog_comments', ['body' => 'Harika bir gezi rehberi olmuş!']);
    }

    public function test_contact_form_and_topic_suggestion_and_admin_features(): void
    {
        // İletişim formu
        $this->post(route('contact-messages.store'), [
            'name' => 'Ayşe Kaya',
            'email' => 'ayse@example.com',
            'message' => 'Merhaba, güzel bir gezi sitesi olmuş.',
        ])->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['email' => 'ayse@example.com']);

        // Konu önerisi (#22)
        $this->post(route('topic-suggestions.store'), [
            'name' => 'Ali Veli',
            'email' => 'ali@example.com',
            'topic' => 'Safranbolu 2 Günlük Gezi',
            'message' => 'Tarihi konaklar hakkında bilgi.',
        ])->assertRedirect(route('topic-suggestions.create'));
        $suggestion = TopicSuggestion::first();
        $this->assertNotNull($suggestion);

        // Rol kontrolü
        $reader = User::factory()->create(['role' => 'kullanıcı']);
        $admin = User::factory()->create(['role' => 'yönetici']);

        $this->actingAs($reader)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.blogs.export-csv'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.export-csv'))->assertOk();
        $this->actingAs($admin)->get(route('admin.activity-logs.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.database.backup'))->assertOk();
        $this->actingAs($admin)->get(route('admin.maintenance.index'))->assertOk();

        // Konu önerisini kabul et
        $this->actingAs($admin)
            ->patch(route('admin.topic-suggestions.status', $suggestion), ['status' => 'kabul'])
            ->assertRedirect();
        $this->assertDatabaseHas('topic_suggestions', ['id' => $suggestion->id, 'status' => 'kabul']);

        // Push / Web Üst Bant bildirimi gönder
        $this->actingAs($admin)
            ->post(route('admin.notifications.send'), [
                'title' => 'Yeni Rota Yayında',
                'message' => 'Kapadokya rehberi güncellendi.',
                'category' => 'blog',
                'audience' => 'all',
                'channel' => 'both',
                'icon' => 'bi-bell',
                'banner_active' => '1',
            ])->assertRedirect();
        $this->assertDatabaseHas('web_banners', ['title' => 'Yeni Rota Yayında']);
        $this->assertGreaterThan(0, ActivityLog::count());
    }
}
