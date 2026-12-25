<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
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

    public function test_admin_can_create_article_and_update_site_settings(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $category = Category::firstOrFail();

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

        $this->assertDatabaseHas('articles', [
            'slug' => 'autumn-pumpkin-soup',
            'status' => 'published',
        ]);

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
}
