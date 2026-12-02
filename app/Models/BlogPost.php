<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = [
        'title', 'slug', 'summary', 'body', 'cover', 'cover_alt', 'seo_title',
        'seo_description', 'published_at',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'immutable_datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (BlogPost $post): void {
            if (filled($post->slug)) {
                return;
            }

            $base = rtrim(Str::substr(Str::slug($post->title), 0, 230), '-') ?: 'wpis';
            $slug = $base;
            $posts = static::query()->when($post->exists, fn (Builder $query) => $query->whereKeyNot($post->getKey()));

            for ($suffix = 2; (clone $posts)->where('slug', $slug)->exists(); $suffix++) {
                $slug = $base.'-'.$suffix;
            }

            $post->slug = $slug;
        });
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published_at', '<=', now());
    }
}
