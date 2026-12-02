<?php

namespace Tests\Feature;

use App\Filament\Resources\BlogPostResource\Pages\CreateBlogPost;
use App\Filament\Resources\BlogPostResource\Pages\EditBlogPost;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['app.url' => 'https://kobcode.test', 'site.indexable' => true]);
    }

    public function test_panel_can_create_a_scheduled_post_and_keeps_its_url_when_renamed(): void
    {
        $this->get('/admin/blog-posts')->assertRedirect(route('filament.admin.auth.login'));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/blog-posts')->assertOk();

        Livewire::test(CreateBlogPost::class)
            ->fillForm([
                'title' => 'Łatwa publikacja',
                'summary' => 'Opis testowy',
                'body' => '<p>Treść testowa</p>',
                'is_published' => true,
                'published_at' => '2027-01-08 09:00:00',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = BlogPost::firstOrFail();
        $this->assertSame('latwa-publikacja', $post->slug);
        $this->assertSame('2027-01-08 08:00:00', $post->published_at->toDateTimeString());

        Livewire::test(EditBlogPost::class, ['record' => $post->getRouteKey()])
            ->fillForm(['title' => 'Nowy tytuł'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('latwa-publikacja', $post->fresh()->slug);
        $this->assertSame('2027-01-08 08:00:00', $post->fresh()->published_at->toDateTimeString());
        $this->assertSame('latwa-publikacja-2', $this->createPost(['title' => 'Łatwa publikacja'])->slug);
    }

    public function test_panel_can_save_a_draft_then_publish_and_unpublish_it(): void
    {
        $this->freezeSecond();
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(CreateBlogPost::class)
            ->fillForm([
                'title' => 'Próba zapisu',
                'summary' => 'Opis testowy',
                'body' => '<p>Treść do opublikowania</p>',
            ])
            ->assertSet('data.slug', 'proba-zapisu')
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(route('filament.admin.resources.blog-posts.index'));

        $post = BlogPost::firstOrFail();
        $this->assertNull($post->published_at);
        $this->get('/blog/proba-zapisu')->assertNotFound();

        Livewire::test(EditBlogPost::class, ['record' => $post->getRouteKey()])
            ->fillForm(['is_published' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($post->fresh()->published_at->equalTo(now()));
        $this->get('/blog/proba-zapisu')->assertOk()->assertSee('Treść do opublikowania');

        Livewire::test(EditBlogPost::class, ['record' => $post->getRouteKey()])
            ->fillForm(['is_published' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertNull($post->fresh()->published_at);
        $this->get('/blog/proba-zapisu')->assertNotFound();
    }

    public function test_public_pages_and_sitemap_only_expose_published_posts(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 2)->setTime(12, 0));
        $draft = $this->createPost(['slug' => 'szkic']);
        $scheduled = $this->createPost(['slug' => 'plan', 'published_at' => now()->addMinute()]);

        $this->get('/blog')->assertOk()->assertSee('noindex,nofollow');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('https://kobcode.test/blog');
        $this->get('/blog/'.$draft->slug)->assertNotFound();
        $this->get('/blog/'.$scheduled->slug)->assertNotFound();

        $this->travel(1)->minute();

        Storage::fake('public');
        Storage::disk('public')->put('blog/okladka.webp', file_get_contents(public_path('images/portfolio/olaya-home-1600.webp')));
        $scheduled->update([
            'body' => '<h2>Akapit</h2><p style="position:fixed">Treść</p>',
            'cover' => 'blog/okladka.webp',
            'cover_alt' => 'Zdjęcie do wpisu',
            'seo_title' => 'Tytuł SEO',
            'seo_description' => 'Opis SEO',
        ]);

        $this->get('/blog')->assertOk()->assertSee('/blog/plan')->assertDontSee('/blog/szkic');
        $this->get('/blog/plan?utm_source=test')->assertOk()
            ->assertSee('<title>Tytuł SEO</title>', false)
            ->assertSee('name="description" content="Opis SEO"', false)
            ->assertSee('rel="canonical" href="https://kobcode.test/blog/plan"', false)
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('https://kobcode.test/storage/blog/okladka.webp', false)
            ->assertSee('alt="Zdjęcie do wpisu"', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('<h2>Akapit</h2>', false)
            ->assertDontSee('position:fixed', false);
        $this->get('/sitemap.xml')->assertSee('<loc>https://kobcode.test/blog</loc>', false)
            ->assertSee('<loc>https://kobcode.test/blog/plan</loc>', false)
            ->assertDontSee('/blog/szkic');
    }

    public function test_paginated_blog_has_a_self_referencing_canonical_url(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->createPost(['slug' => 'wpis-'.$i, 'published_at' => now()->subMinutes($i)]);
        }

        $this->get('/blog?page=1')->assertStatus(301)->assertRedirect('https://kobcode.test/blog');
        $this->get('/blog?page=2&utm_source=test')->assertOk()
            ->assertSee('rel="canonical" href="https://kobcode.test/blog?page=2"', false)
            ->assertSee('/blog/wpis-10')
            ->assertDontSee('/blog/wpis-9');
        $this->get('/blog?page=3')->assertNotFound();
    }

    private function createPost(array $attributes): BlogPost
    {
        return BlogPost::create($attributes + [
            'title' => 'Wpis testowy',
            'summary' => 'Opis testowy',
            'body' => '<p>Treść wpisu</p>',
        ]);
    }
}
