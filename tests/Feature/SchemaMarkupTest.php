<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaMarkupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_can_save_raw_json_schema_on_article_and_it_renders_in_head(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $category = Category::firstOrFail();

        $json = '{"@context":"https://schema.org","@type":"Article","headline":"Keto Schema Guide"}';

        $this->actingAs($admin)
            ->post('/admin/articles', [
                'category_id' => $category->id,
                'title' => 'Keto Schema Guide',
                'content' => '<p>Body</p>',
                'status' => 'published',
                'schema_markup' => $json,
            ])
            ->assertRedirect('/admin/articles');

        $response = $this->get('/article/keto-schema-guide');
        $response->assertStatus(200);
        $response->assertSee('<script type="application/ld+json" data-dynamic-schema="page">', false);
        $response->assertSee('"headline":"Keto Schema Guide"', false);
    }

    public function test_admin_can_save_script_tag_schema_on_page_and_global_settings(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $pageScript = '<script type="application/ld+json">{"@context":"https://schema.org","@type":"AboutPage","name":"About"}</script>';

        $this->actingAs($admin)
            ->post('/admin/pages', [
                'title' => 'Schema Info',
                'content' => '<p>Info</p>',
                'is_active' => true,
                'schema_markup' => $pageScript,
            ])
            ->assertRedirect('/admin/pages');

        $this->actingAs($admin)
            ->post('/admin/settings', [
                'site_name' => 'Hearth & Whisk',
                'primary_color' => '#6fb3b8',
                'background_color' => '#f3ecd8',
                'default_schema_markup' => '{"@context":"https://schema.org","@type":"WebSite","name":"Hearth & Whisk"}',
            ])
            ->assertRedirect();

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('data-dynamic-schema="global"', false);
        $homeResponse->assertSee('"@type":"WebSite"', false);

        $pageResponse = $this->get('/schema-info');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('"@type":"WebSite"', false);
        $pageResponse->assertSee('"@type":"AboutPage"', false);
    }

    public function test_invalid_json_schema_is_rejected(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/articles', [
                'category_id' => $category->id,
                'title' => 'Broken Schema Article',
                'content' => '<p>Body</p>',
                'status' => 'draft',
                'schema_markup' => '{"@context": "https://schema.org", broken',
            ])
            ->assertSessionHasErrors('schema_markup');
    }
}
