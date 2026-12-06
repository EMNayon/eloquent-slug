<?php

namespace Sanvalabs\Sluggable\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Sanvalabs\Sluggable\HasSlug;

class Post extends Model
{
    use HasSlug;

    protected $guarded = [];
}
