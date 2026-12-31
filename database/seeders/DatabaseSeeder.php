<?php

namespace Database\Seeders;

use App\Models\AdSlot;
use App\Models\Article;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User (only create if no admin user exists yet)
        if (User::where('is_admin', true)->doesntExist()) {
            User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Site Admin',
                    'password' => Hash::make('password'),
                    'is_admin' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        // 2. Site Settings (only insert missing default keys; never overwrite user settings)
        foreach (SiteSetting::defaults() as $key => $value) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // 3. Categories & Sample Articles (only seed on a fresh database)
        if (Category::count() === 0 && Article::count() === 0) {
            $categories = [
                [
                    'name' => 'Recipes',
                    'slug' => 'recipes',
                    'description' => 'Approachable, flavor-packed recipes for weeknight dinners and weekend baking.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Kitchen Guides',
                    'slug' => 'kitchen-guides',
                    'description' => 'Essential techniques, pantry staples, and equipment tips for confident cooking.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Seasonal Stories',
                    'slug' => 'seasonal-stories',
                    'description' => 'Slow living, farmers market finds, and entertaining ideas for every season.',
                    'is_active' => true,
                ],
            ];

            $createdCategories = [];
            foreach ($categories as $cat) {
                $createdCategories[$cat['slug']] = Category::firstOrCreate(
                    ['slug' => $cat['slug']],
                    $cat
                );
            }

            // 4. Generate 6 clean SVG placeholder images in public storage
            $this->seedPlaceholderImages();

            // 5. Sample Articles (6)
            $articles = [
            [
                'category_id' => $createdCategories['recipes']->id,
                'title' => 'Roasted Garlic & Herb Focaccia Bread',
                'slug' => 'roasted-garlic-herb-focaccia-bread',
                'excerpt' => 'Crisp golden edges, a pillowy open crumb, and sweet caramelized garlic cloves pressed into olive oil.',
                'content' => '<p>Nothing fills a kitchen with warmth quite like freshly baked focaccia. With just a handful of pantry staples—flour, yeast, sea salt, and good extra-virgin olive oil—you can create bakery-worthy bread right at home.</p><h2>Why Overnight Fermentation Matters</h2><p>Letting the dough rest slowly in the refrigerator develops complex, nutty flavors and creates those signature airy bubbles without heavy kneading.</p><ul><li>Use high-protein bread flour for extra chew.</li><li>Generously coat the baking pan with olive oil so the bottom crisps evenly.</li><li>Finish with flaky sea salt and fresh rosemary needles right before baking.</li></ul><p>Serve warm alongside roasted tomato soup or slice horizontally for unforgettable sandwiches.</p>',
                'featured_image' => 'articles/sample-1.svg',
                'meta_title' => 'Roasted Garlic & Herb Focaccia Bread Recipe',
                'meta_description' => 'Bake crisp, pillowy roasted garlic and rosemary focaccia at home with this simple overnight recipe.',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'category_id' => $createdCategories['recipes']->id,
                'title' => 'Creamy Lemon Ricotta Pasta with Peas',
                'slug' => 'creamy-lemon-ricotta-pasta-with-peas',
                'excerpt' => 'A bright, 20-minute weeknight pasta tossed in velvety lemon-scented ricotta and sweet spring peas.',
                'content' => '<p>When you need dinner on the table in twenty minutes flat, this lemon ricotta pasta delivers restaurant-level comfort with minimal effort.</p><h2>The Secret to a Silky Sauce</h2><p>Whisking whole-milk ricotta with freshly grated Parmesan, lemon zest, and a splash of starchy pasta cooking water creates a glossy, cream-free sauce that clings to every noodle.</p><p>Top with cracked black pepper, toasted pine nuts, and torn basil leaves for a vibrant finish.</p>',
                'featured_image' => 'articles/sample-2.svg',
                'meta_title' => '20-Minute Creamy Lemon Ricotta Pasta',
                'meta_description' => 'Quick and bright lemon ricotta pasta with sweet peas—ready in just 20 minutes.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(3),
            ],
            [
                'category_id' => $createdCategories['kitchen-guides']->id,
                'title' => '10 Pantry Staples Every Home Cook Needs',
                'slug' => '10-pantry-staples-every-home-cook-needs',
                'excerpt' => 'Stock your shelves with versatile ingredients that turn last-minute weeknight cooking into a breeze.',
                'content' => '<p>A well-curated pantry is the secret behind effortless weeknight meals. When your cupboards hold the right building blocks, you are always minutes away from dinner.</p><h2>Our Top Essentials</h2><ol><li><strong>Extra-Virgin Olive Oil:</strong> For sautéing, roasting, and finishing salads.</li><li><strong>San Marzano Tomatoes:</strong> The base for quick sauces, shakshuka, and braises.</li><li><strong>Flaky Sea Salt:</strong> Adds crunch and brightness right before serving.</li><li><strong>Aged Balsamic &amp; Dijon Mustard:</strong> Instant vinaigrette magic.</li></ol><p>Keep these staples rotated and fresh, and you will rarely feel stuck at 6 p.m.</p>',
                'featured_image' => 'articles/sample-3.svg',
                'meta_title' => '10 Essential Pantry Staples for Home Cooks',
                'meta_description' => 'Build a smarter pantry with these 10 versatile ingredients for fast, flavorful meals.',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => $createdCategories['recipes']->id,
                'title' => 'Spiced Honey Peach Galette',
                'slug' => 'spiced-honey-peach-galette',
                'excerpt' => 'Rustic, flaky butter pastry folded around juicy summer peaches, warm cinnamon, and wildflower honey.',
                'content' => '<p>Forget fussy pie crimping—a galette celebrates rustic imperfection. Tender, jammy peaches bake inside an all-butter crust until bubbling and golden.</p><h2>Tips for a Crisp Bottom Crust</h2><p>Dust the rolled-out dough with a thin layer of almond flour or semolina before arranging the fruit. It absorbs excess juice while adding a subtle nutty aroma.</p><p>Serve warm with a scoop of vanilla bean ice cream.</p>',
                'featured_image' => 'articles/sample-4.svg',
                'meta_title' => 'Spiced Honey Peach Galette Recipe',
                'meta_description' => 'An easy, rustic peach galette with flaky butter crust and warm spiced honey.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(7),
            ],
            [
                'category_id' => $createdCategories['seasonal-stories']->id,
                'title' => 'Hosting an Effortless Sunday Brunch',
                'slug' => 'hosting-an-effortless-sunday-brunch',
                'excerpt' => 'Make-ahead menus, simple table styling, and a relaxed timeline so you actually enjoy your guests.',
                'content' => '<p>The best weekend gatherings feel unhurried. By choosing dishes that can be prepped the evening before, you can greet your guests with coffee in hand rather than scrambling at the stove.</p><h2>A Balanced Brunch Menu</h2><p>Pair one savory baked egg dish with a bright citrus salad, warm pastries, and a pitcher of sparkling blood orange mimosa. Keep the table simple with linen napkins and a few stems of eucalyptus.</p>',
                'featured_image' => 'articles/sample-5.svg',
                'meta_title' => 'How to Host an Effortless Sunday Brunch',
                'meta_description' => 'Plan a stress-free weekend brunch with make-ahead recipes and simple table ideas.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(10),
            ],
            [
                'category_id' => $createdCategories['kitchen-guides']->id,
                'title' => 'How to Season and Care for Cast Iron',
                'slug' => 'how-to-season-and-care-for-cast-iron',
                'excerpt' => 'Demystifying cast iron maintenance so your skillet develops a naturally nonstick heirloom patina.',
                'content' => '<p>A good cast iron skillet can outlive its owner, growing better with every sear and bake. Despite the myths, caring for cast iron is remarkably straightforward.</p><h2>Three Golden Rules</h2><ul><li>Clean while warm with hot water and a stiff brush.</li><li>Dry completely on the stovetop over low heat for two minutes.</li><li>Wipe with a whisper-thin coat of neutral oil before storing.</li></ul><p>With regular use, your skillet will become your most trusted pan in the kitchen.</p>',
                'featured_image' => 'articles/sample-6.svg',
                'meta_title' => 'Cast Iron Seasoning & Care Guide',
                'meta_description' => 'Learn how to clean, season, and maintain your cast iron skillet for generations.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(12),
            ],
        ];

            foreach ($articles as $article) {
                Article::firstOrCreate(['slug' => $article['slug']], $article);
            }
        }

        // 6. Static Pages (only seed on a fresh database)
        if (Page::count() === 0) {
            $pages = [
                [
                    'title' => 'About Us',
                    'slug' => 'about-us',
                    'content' => '<p>Welcome to <strong>Hearth &amp; Whisk</strong>, an independent food and lifestyle magazine dedicated to approachable cooking, seasonal ingredients, and the simple joy of gathering around the table.</p><p>Every recipe we publish is tested in a real home kitchen so you can cook with confidence—whether it is a 20-minute Tuesday pasta or a slow Sunday bake.</p>',
                    'meta_title' => 'About Us — Hearth & Whisk',
                    'meta_description' => 'Learn more about Hearth & Whisk, our kitchen philosophy, and our editorial team.',
                    'is_active' => true,
                ],
                [
                    'title' => 'Contact Us',
                    'slug' => 'contact-us',
                    'content' => '<p>Have a question about a recipe, a partnership inquiry, or just want to say hello? Fill out the form below and our editorial team will get back to you soon.</p>',
                    'meta_title' => 'Contact Us — Hearth & Whisk',
                    'meta_description' => 'Get in touch with the Hearth & Whisk editorial team.',
                    'is_active' => true,
                ],
                [
                    'title' => 'Privacy Policy',
                    'slug' => 'privacy-policy',
                    'content' => '<p>Your privacy is important to us. We only collect information you voluntarily provide through our contact forms, and we never sell your personal data to third parties.</p>',
                    'meta_title' => 'Privacy Policy — Hearth & Whisk',
                    'meta_description' => 'Read our privacy policy and how we handle your data.',
                    'is_active' => true,
                ],
            ];

            foreach ($pages as $page) {
                Page::firstOrCreate(['slug' => $page['slug']], $page);
            }
        }

        // 7. Default Navbar Items (Home, About Us, Categories, Contact Us)
        if (MenuItem::count() === 0) {
            $aboutPage = Page::where('slug', 'about-us')->first();
            $contactPage = Page::where('slug', 'contact-us')->first();

            MenuItem::create([
                'label' => 'Home',
                'type' => 'home',
                'sort_order' => 1,
                'is_active' => true,
            ]);
            if ($aboutPage) {
                MenuItem::create([
                    'label' => 'About Us',
                    'type' => 'page',
                    'reference_id' => $aboutPage->id,
                    'sort_order' => 2,
                    'is_active' => true,
                ]);
            }
            MenuItem::create([
                'label' => 'Categories',
                'type' => 'url',
                'url' => '/categories',
                'sort_order' => 3,
                'is_active' => true,
            ]);
            if ($contactPage) {
                MenuItem::create([
                    'label' => 'Contact Us',
                    'type' => 'page',
                    'reference_id' => $contactPage->id,
                    'sort_order' => 4,
                    'is_active' => true,
                ]);
            }
        }

        // 8. Ad Slots (only insert missing slot locations; never overwrite user ad_code)
        $adSlots = [
            ['name' => 'Header Banner (728x90)', 'location' => 'header_banner', 'ad_code' => '<div class="text-center py-3 px-4 bg-white/80 border border-dashed border-gray-300 rounded-lg text-xs text-gray-500">Header Banner Ad Slot (728x90)</div>', 'is_active' => false],
            ['name' => 'Left Sidebar Sticky (160x600)', 'location' => 'left_sidebar', 'ad_code' => '<div class="p-4 bg-white/80 border border-dashed border-gray-300 rounded-lg text-xs text-gray-500 text-center">Left Sticky Ad</div>', 'is_active' => false],
            ['name' => 'Right Sidebar Sticky (160x600)', 'location' => 'right_sidebar', 'ad_code' => '<div class="p-4 bg-white/80 border border-dashed border-gray-300 rounded-lg text-xs text-gray-500 text-center">Right Sticky Ad</div>', 'is_active' => false],
            ['name' => 'In-Article Ad', 'location' => 'in_article', 'ad_code' => '<div class="my-6 p-4 bg-gray-50 border border-dashed border-gray-300 rounded-lg text-xs text-gray-500 text-center">In-Article Ad Slot</div>', 'is_active' => false],
            ['name' => 'Bottom Sticky Banner', 'location' => 'bottom_sticky', 'ad_code' => '<div class="text-center py-2 text-xs text-gray-600">Bottom Sticky Banner Ad Slot</div>', 'is_active' => false],
        ];

        foreach ($adSlots as $slot) {
            AdSlot::firstOrCreate(['location' => $slot['location']], $slot);
        }
    }

    private function seedPlaceholderImages(): void
    {
        $cards = [
            ['file' => 'sample-1.svg', 'bg' => '#e8d5c4', 'accent' => '#6fb3b8', 'title' => 'Garlic Focaccia', 'emoji' => '🍞'],
            ['file' => 'sample-2.svg', 'bg' => '#f2e8cf', 'accent' => '#bc4749', 'title' => 'Lemon Ricotta Pasta', 'emoji' => '🍋'],
            ['file' => 'sample-3.svg', 'bg' => '#dde5b6', 'accent' => '#6c584c', 'title' => 'Pantry Staples', 'emoji' => '🫙'],
            ['file' => 'sample-4.svg', 'bg' => '#f9dcc4', 'accent' => '#e07a5f', 'title' => 'Peach Galette', 'emoji' => '🍑'],
            ['file' => 'sample-5.svg', 'bg' => '#d8e2dc', 'accent' => '#52796f', 'title' => 'Sunday Brunch', 'emoji' => '🥐'],
            ['file' => 'sample-6.svg', 'bg' => '#e5e5e5', 'accent' => '#3d405b', 'title' => 'Cast Iron Care', 'emoji' => '🍳'],
        ];

        foreach ($cards as $card) {
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="520" viewBox="0 0 800 520">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$card['bg']}"/>
      <stop offset="100%" stop-color="#ffffff" stop-opacity="0.4"/>
    </linearGradient>
  </defs>
  <rect width="800" height="520" fill="{$card['bg']}"/>
  <rect width="800" height="520" fill="url(#g)"/>
  <circle cx="400" cy="220" r="95" fill="{$card['accent']}" fill-opacity="0.18"/>
  <text x="400" y="245" font-size="88" text-anchor="middle" font-family="Segoe UI Emoji, Apple Color Emoji, sans-serif">{$card['emoji']}</text>
  <text x="400" y="365" font-size="30" font-weight="700" fill="#2f3e46" text-anchor="middle" font-family="Georgia, serif">{$card['title']}</text>
</svg>
SVG;
            Storage::disk('public')->put('articles/' . $card['file'], $svg);
        }
    }
}
