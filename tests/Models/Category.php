<?php

namespace Sanvalabs\EloquentSlug\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Sanvalabs\EloquentSlug\HasSlug;

class Category extends Model
{
    use HasSlug;

    protected $guarded = [];

    protected string $slugFrom = 'name';

    protected string $slugColumn = 'url_key';
}
