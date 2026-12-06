<?php

namespace Sanvalabs\EloquentSlug\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Sanvalabs\EloquentSlug\HasSlug;

class Post extends Model
{
    use HasSlug;

    protected $guarded = [];
}
