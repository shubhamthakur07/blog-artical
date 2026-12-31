<?php

namespace Tests\Feature;

use App\Models\AdSlot;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MagazineAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_homepage_loads_with_seeded_articles_and_shared_props(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Public/Home')
            ->has('articles.data', 6)
            ->has('site_settings.site_name')
            ->has('menu_items', 4)
        );
    }

    public function test_public_article_category_and_static_page_routes_work(): void
    {
        $article = Article::published()->firstOrFail();
        $category = Category::where('is_active', true)->firstOrFail();

        $this->get('/article/' . $article->slug)->assertStatus(200);
        $this->get('/category/' . $category->slug)->assertStatus(200);
        $this->get('/categories')->assertStatus(200);
        $this->get('/about-us')->assertStatus(200);
        $this->get('/contact-us')->assertStatus(200);
        $this->get('/?q=Focaccia')->assertStatus(200);
    }

    public function test_sitemap_xml_is_generated_dynamically(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $response->assertSee('<urlset', false);
        $response->assertSee('/article/roasted-garlic-herb-focaccia-bread', false);
    }

    public function test_contact_form_saves_message_to_database(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Recipe Question',
            'message' => 'Can I substitute whole wheat flour in the focaccia?',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'jane@example.com',
            'subject' => 'Recipe Question',
            'is_read' => false,
        ]);
    }

    public function test_admin_panel_requires_admin_user(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)->get('/admin')->assertStatus(403);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function test_admin_can_manage_all_resources(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $category = Category::firstOrFail();

        // Articles create + update + delete
        $this->actingAs($admin)
            ->post('/admin/articles', [
                'category_id' => $category->id,
                'title' => 'Autumn Pumpkin Soup',
                'excerpt' => 'Velvety roasted pumpkin soup with sage.',
                'content' => '<p>Roast the pumpkin until caramelized.</p>',
                'status' => 'published',
                'is_featured' => true,
            ])
            ->assertRedirect('/admin/articles');

        $article = Article::where('slug', 'autumn-pumpkin-soup')->firstOrFail();
        $this->actingAs($admin)->get("/admin/articles/{$article->id}/edit")->assertStatus(200);
        $this->actingAs($admin)->delete("/admin/articles/{$article->id}")->assertRedirect();

        // Categories CRUD
        $this->actingAs($admin)->get('/admin/categories')->assertStatus(200);
        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Desserts', 'is_active' => true])->assertRedirect();
        $this->assertDatabaseHas('categories', ['slug' => 'desserts']);

        // Pages CRUD
        $this->actingAs($admin)->get('/admin/pages')->assertStatus(200);
        $this->actingAs($admin)->post('/admin/pages', [
            'title' => 'Advertise With Us',
            'content' => '<p>Media kit</p>',
            'is_active' => true,
        ])->assertRedirect('/admin/pages');
        $this->assertDatabaseHas('pages', ['slug' => 'advertise-with-us']);

        // Menu Builder
        $this->actingAs($admin)->get('/admin/menu')->assertStatus(200);
        $this->actingAs($admin)->post('/admin/menu', [
            'label' => 'Shop',
            'type' => 'url',
            'url' => 'https://example.com',
            'sort_order' => 5,
            'open_in_new_tab' => true,
            'is_active' => true,
        ])->assertRedirect();
        $this->assertDatabaseHas('menu_items', ['label' => 'Shop']);

        // Ad Slots
        $this->actingAs($admin)->get('/admin/ads')->assertStatus(200);
        $slot = AdSlot::firstOrFail();
        $this->actingAs($admin)->put("/admin/ads/{$slot->id}", [
            'ad_code' => '<div>Test Ad</div>',
            'is_active' => true,
        ])->assertRedirect();

        // Messages Inbox
        $msg = ContactMessage::create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'subject' => 'Hello',
            'message' => 'Test',
        ]);
        $this->actingAs($admin)->get('/admin/messages')->assertStatus(200);
        $this->actingAs($admin)->patch("/admin/messages/{$msg->id}/toggle-read")->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $msg->id, 'is_read' => true]);

        // Site Settings
        $this->actingAs($admin)
            ->post('/admin/settings', [
                'site_name' => 'Updated Kitchen Mag',
                'site_tagline' => 'Fresh Daily',
                'primary_color' => '#2a9d8f',
                'background_color' => '#faf3dd',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('site_settings', [
            'key' => 'site_name',
            'value' => 'Updated Kitchen Mag',
        ]);
    }

    public function test_running_seeder_again_does_not_overwrite_user_data(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $admin->update(['name' => 'Custom Owner Name']);

        \App\Models\SiteSetting::setMany(['site_name' => 'My Real Brand']);

        $slot = AdSlot::firstOrFail();
        $slot->update(['ad_code' => '<script>/* real adsense */</script>', 'is_active' => true]);

        $article = Article::firstOrFail();
        $article->update(['title' => 'User Edited Article Title']);

        $page = Page::where('slug', 'about-us')->firstOrFail();
        $page->update(['content' => '<p>User custom about page</p>']);

        $category = Category::firstOrFail();
        $category->update(['name' => 'Custom Category Name']);

        // Re-run seeder as happens on redeploy/restart
        $this->seed();

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'name' => 'Custom Owner Name']);
        $this->assertDatabaseHas('site_settings', ['key' => 'site_name', 'value' => 'My Real Brand']);
        $this->assertDatabaseHas('ad_slots', [
            'id' => $slot->id,
            'ad_code' => '<script>/* real adsense */</script>',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'User Edited Article Title']);
        $this->assertDatabaseHas('pages', ['id' => $page->id, 'content' => '<p>User custom about page</p>']);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Custom Category Name']);
    }
}
