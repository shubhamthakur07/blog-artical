<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageKitUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_article_featured_image_uploads_to_imagekit_and_deletes_on_replace_and_destroy(): void
    {
        config([
            'services.imagekit.private_key' => 'private_test_key_123',
            'services.imagekit.url_endpoint' => 'https://ik.imagekit.io/demo',
            'services.imagekit.folder' => '/blog-artical',
        ]);

        Http::fake([
            'https://upload.imagekit.io/api/v1/files/upload' => Http::sequence()
                ->push([
                    'fileId' => 'ik_file_1',
                    'name' => 'cover_1.jpg',
                    'url' => 'https://ik.imagekit.io/demo/blog-artical/articles/cover_1.jpg',
                    'filePath' => '/blog-artical/articles/cover_1.jpg',
                ], 200)
                ->push([
                    'fileId' => 'ik_file_2',
                    'name' => 'cover_2.jpg',
                    'url' => 'https://ik.imagekit.io/demo/blog-artical/articles/cover_2.jpg',
                    'filePath' => '/blog-artical/articles/cover_2.jpg',
                ], 200),
            'https://api.imagekit.io/v1/files?*' => Http::sequence()
                ->push([[
                    'fileId' => 'ik_file_1',
                    'url' => 'https://ik.imagekit.io/demo/blog-artical/articles/cover_1.jpg',
                    'filePath' => '/blog-artical/articles/cover_1.jpg',
                ]], 200)
                ->push([[
                    'fileId' => 'ik_file_2',
                    'url' => 'https://ik.imagekit.io/demo/blog-artical/articles/cover_2.jpg',
                    'filePath' => '/blog-artical/articles/cover_2.jpg',
                ]], 200),
            'https://api.imagekit.io/v1/files/*' => Http::response([], 204),
        ]);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $category = Category::firstOrFail();

        // 1. Create article with featured image
        $this->actingAs($admin)
            ->post('/admin/articles', [
                'category_id' => $category->id,
                'title' => 'ImageKit Test Recipe',
                'excerpt' => 'Testing ImageKit upload.',
                'content' => '<p>Body content</p>',
                'status' => 'published',
                'featured_image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            ])
            ->assertRedirect('/admin/articles');

        $article = Article::where('slug', 'imagekit-test-recipe')->firstOrFail();
        $this->assertSame('https://ik.imagekit.io/demo/blog-artical/articles/cover_1.jpg', $article->featured_image);
        $this->assertSame('https://ik.imagekit.io/demo/blog-artical/articles/cover_1.jpg', $article->featured_image_url);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://upload.imagekit.io/api/v1/files/upload'
                && $request->hasHeader('Authorization', 'Basic ' . base64_encode('private_test_key_123:'));
        });

        // 2. Replace featured image -> uploads new & deletes old
        $this->actingAs($admin)
            ->put("/admin/articles/{$article->id}", [
                'category_id' => $category->id,
                'title' => 'ImageKit Test Recipe',
                'excerpt' => 'Testing ImageKit update.',
                'content' => '<p>Updated content</p>',
                'status' => 'published',
                'featured_image' => UploadedFile::fake()->image('cover2.jpg', 800, 600),
            ])
            ->assertRedirect('/admin/articles');

        $article->refresh();
        $this->assertSame('https://ik.imagekit.io/demo/blog-artical/articles/cover_2.jpg', $article->featured_image);

        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && $r->url() === 'https://api.imagekit.io/v1/files/ik_file_1');

        // 3. Delete article -> deletes ImageKit file
        $this->actingAs($admin)
            ->delete("/admin/articles/{$article->id}")
            ->assertRedirect();

        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && $r->url() === 'https://api.imagekit.io/v1/files/ik_file_2');
    }

    public function test_site_logo_uploads_to_imagekit_and_resolves_url(): void
    {
        config([
            'services.imagekit.private_key' => 'private_test_key_123',
            'services.imagekit.url_endpoint' => 'https://ik.imagekit.io/demo',
            'services.imagekit.folder' => '',
        ]);

        Http::fake([
            'https://upload.imagekit.io/api/v1/files/upload' => Http::response([
                'fileId' => 'ik_logo_1',
                'name' => 'logo.png',
                'url' => 'https://ik.imagekit.io/demo/branding/logo.png',
                'filePath' => '/branding/logo.png',
            ], 200),
        ]);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/settings', [
                'site_name' => 'ImageKit Mag',
                'primary_color' => '#6fb3b8',
                'background_color' => '#f3ecd8',
                'site_logo' => UploadedFile::fake()->image('logo.png', 200, 80),
            ])
            ->assertRedirect();

        $settings = SiteSetting::getAllMap();
        $this->assertSame('https://ik.imagekit.io/demo/branding/logo.png', $settings['site_logo']);
        $this->assertSame('https://ik.imagekit.io/demo/branding/logo.png', $settings['site_logo_url']);
    }

    public function test_admin_media_upload_endpoint_saves_to_imagekit_and_requires_admin(): void
    {
        config([
            'services.imagekit.private_key' => 'private_test_key_123',
            'services.imagekit.url_endpoint' => 'https://ik.imagekit.io/demo',
            'services.imagekit.folder' => '',
        ]);

        Http::fake([
            'https://upload.imagekit.io/api/v1/files/upload' => Http::response([
                'fileId' => 'ik_content_1',
                'name' => 'inline.jpg',
                'url' => 'https://ik.imagekit.io/demo/content/inline.jpg',
                'filePath' => '/content/inline.jpg',
            ], 200),
        ]);

        $this->post('/admin/media/upload')->assertRedirect('/login');

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)
            ->postJson('/admin/media/upload', [
                'image' => UploadedFile::fake()->image('inline.jpg'),
            ])
            ->assertStatus(403);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->actingAs($admin)
            ->postJson('/admin/media/upload', [
                'image' => UploadedFile::fake()->image('inline.jpg'),
            ])
            ->assertStatus(200)
            ->assertJson([
                'url' => 'https://ik.imagekit.io/demo/content/inline.jpg',
            ]);
    }

    public function test_imagekit_failure_returns_validation_error_and_falls_back_locally_when_unconfigured(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $category = Category::firstOrFail();

        // When configured and API fails -> clean validation error
        config(['services.imagekit.private_key' => 'bad_key']);
        Http::fake([
            'https://upload.imagekit.io/api/v1/files/upload' => Http::response([
                'message' => 'Your account cannot be authenticated.',
            ], 401),
        ]);

        $this->actingAs($admin)
            ->post('/admin/articles', [
                'category_id' => $category->id,
                'title' => 'Failed ImageKit Article',
                'content' => '<p>Body</p>',
                'status' => 'draft',
                'featured_image' => UploadedFile::fake()->image('fail.jpg'),
            ])
            ->assertSessionHasErrors('featured_image');

        $this->assertDatabaseMissing('articles', ['slug' => 'failed-imagekit-article']);

        // When unconfigured -> falls back to local public disk
        config(['services.imagekit.private_key' => null]);
        Storage::fake('public');

        $this->actingAs($admin)
            ->post('/admin/articles', [
                'category_id' => $category->id,
                'title' => 'Local Fallback Article',
                'content' => '<p>Body</p>',
                'status' => 'draft',
                'featured_image' => UploadedFile::fake()->image('local.jpg'),
            ])
            ->assertRedirect('/admin/articles');

        $localArticle = Article::where('slug', 'local-fallback-article')->firstOrFail();
        Storage::disk('public')->assertExists($localArticle->featured_image);
    }
}
