<?php

namespace Sanvalabs\EloquentSlug\Tests;

use PHPUnit\Framework\Attributes\Test;
use Sanvalabs\EloquentSlug\Tests\Models\Category;
use Sanvalabs\EloquentSlug\Tests\Models\Post;

class HasSlugTest extends TestCase
{
    #[Test]
    public function it_creates_a_slug_from_the_title(): void
    {
        $post = Post::create(['title' => 'Hello World']);

        $this->assertSame('hello-world', $post->slug);
    }

    #[Test]
    public function it_makes_duplicate_slugs_unique(): void
    {
        Post::create(['title' => 'Hello World']);
        $second = Post::create(['title' => 'Hello World']);
        $third = Post::create(['title' => 'Hello World']);

        $this->assertSame('hello-world-2', $second->slug);
        $this->assertSame('hello-world-3', $third->slug);
    }

    #[Test]
    public function it_keeps_the_slug_when_the_title_changes(): void
    {
        $post = Post::create(['title' => 'Hello World']);
        $post->update(['title' => 'Goodbye World']);

        $this->assertSame('hello-world', $post->slug);
    }

    #[Test]
    public function it_can_regenerate_the_slug_on_update(): void
    {
        config(['eloquent-slug.regenerate_on_update' => true]);

        $post = Post::create(['title' => 'Hello World']);
        $post->update(['title' => 'Goodbye World']);

        $this->assertSame('goodbye-world', $post->slug);
    }

    #[Test]
    public function saving_without_changes_keeps_the_same_slug(): void
    {
        config(['eloquent-slug.regenerate_on_update' => true]);

        $post = Post::create(['title' => 'Hello World']);
        $post->update(['title' => 'Hello World']);

        $this->assertSame('hello-world', $post->fresh()->slug);
    }

    #[Test]
    public function a_slug_set_by_hand_is_used(): void
    {
        $post = Post::create(['title' => 'Hello World', 'slug' => 'My Custom Slug']);

        $this->assertSame('my-custom-slug', $post->slug);
    }

    #[Test]
    public function it_transliterates_bangla_by_default(): void
    {
        $post = Post::create(['title' => 'আমার সোনার বাংলা']);

        $this->assertSame('amar-sonar-bangla', $post->slug);
    }

    #[Test]
    public function it_can_keep_bangla_letters(): void
    {
        config(['eloquent-slug.keep_unicode' => true]);

        $post = Post::create(['title' => 'আমার সোনার বাংলা!']);

        $this->assertSame('আমার-সোনার-বাংলা', $post->slug);
    }

    #[Test]
    public function it_uses_the_separator_from_config(): void
    {
        config(['eloquent-slug.separator' => '_']);

        $this->assertSame('hello_world', Post::create(['title' => 'Hello World'])->slug);
        $this->assertSame('hello_world_2', Post::create(['title' => 'Hello World'])->slug);
    }

    #[Test]
    public function a_model_can_use_its_own_columns(): void
    {
        $category = Category::create(['name' => 'Laravel Tips']);

        $this->assertSame('laravel-tips', $category->url_key);
    }

    #[Test]
    public function it_finds_a_model_by_slug(): void
    {
        $post = Post::create(['title' => 'Hello World']);

        $this->assertTrue($post->is(Post::findBySlug('hello-world')));
        $this->assertNull(Post::findBySlug('missing'));
    }
}
