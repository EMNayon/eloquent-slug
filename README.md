# Eloquent Slug

Generate unique slugs for Eloquent models automatically, with Bangla support.

```php
class Post extends Model
{
    use HasSlug;
}

Post::create(['title' => 'Hello World'])->slug;        // hello-world
Post::create(['title' => 'Hello World'])->slug;        // hello-world-2
Post::create(['title' => 'আমার সোনার বাংলা'])->slug;  // amar-sonar-bangla
```

## Installation

```bash
composer require sanvalabs/eloquent-slug
```

The service provider is registered automatically (Laravel package auto-discovery).

## Usage

### 1. Add a slug column

```php
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->timestamps();
});
```

### 2. Use the trait

```php
use Illuminate\Database\Eloquent\Model;
use Sanvalabs\EloquentSlug\HasSlug;

class Post extends Model
{
    use HasSlug;

    protected $fillable = ['title'];
}
```

That's it. The slug is generated every time the model is saved.

### Unique slugs

A number is added when a slug already exists:

```php
Post::create(['title' => 'Hello World']);   // hello-world
Post::create(['title' => 'Hello World']);   // hello-world-2
Post::create(['title' => 'Hello World']);   // hello-world-3
```

### Set a slug by hand

A slug you pass yourself is kept. It is still cleaned up and made unique.

```php
Post::create(['title' => 'Hello World', 'slug' => 'My Custom Slug']);   // my-custom-slug
```

### Find by slug

```php
$post = Post::findBySlug('hello-world');   // Post or null
```

In a route with model binding:

```php
Route::get('/posts/{post:slug}', fn (Post $post) => $post);
```

### Updating the title

By default the slug does **not** change when the title changes, so old URLs keep working:

```php
$post = Post::create(['title' => 'Hello World']);   // hello-world
$post->update(['title' => 'Goodbye World']);        // still hello-world
```

Set `regenerate_on_update` to `true` in the config to change it along with the title.

### Bangla titles

Bangla is transliterated to English letters by default:

```php
Post::create(['title' => 'আমার সোনার বাংলা']);   // amar-sonar-bangla
```

To keep the Bangla letters instead, set `keep_unicode` to `true`:

```php
Post::create(['title' => 'আমার সোনার বাংলা']);   // আমার-সোনার-বাংলা
```

### Custom columns per model

```php
class Category extends Model
{
    use HasSlug;

    protected string $slugFrom = 'name';      // make the slug from "name"
    protected string $slugColumn = 'url_key'; // save it in "url_key"
}
```

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=eloquent-slug-config
```

`config/eloquent-slug.php`:

| Key | Default | Description |
|---|---|---|
| `source` | `'title'` | Column the slug is made from |
| `column` | `'slug'` | Column the slug is saved in |
| `separator` | `'-'` | Character between words, e.g. `'_'` gives `hello_world` |
| `regenerate_on_update` | `false` | Change the slug when the title changes |
| `keep_unicode` | `false` | Keep Bangla and other non-Latin letters |

`$slugFrom` and `$slugColumn` on a model take priority over `source` and `column`.

## Testing

Tests run on an in-memory SQLite database, so the PHP `pdo_sqlite` extension is required.

```bash
composer test
```

## License

MIT. See [LICENSE](LICENSE).
