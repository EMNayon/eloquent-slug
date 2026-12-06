<?php

namespace Sanvalabs\Sluggable\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Sanvalabs\Sluggable\HasSlug;

class Category extends Model
{
    use HasSlug;

    protected $guarded = [];

    protected string $slugFrom = 'name';

    protected string $slugColumn = 'url_key';
}
