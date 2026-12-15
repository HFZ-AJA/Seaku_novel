<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Novel extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'genre',
        'synopsis',
        'cover_gradient',
        'cover_icon',
        'cover_image',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class)->orderBy('chapter_number');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['genre'] ?? null, function (Builder $q, $genre) {
            if ($genre !== 'Semua') {
                $q->where('genre', $genre);
            }
        });

        $query->when($filters['q'] ?? null, function (Builder $q, $search) {
            $q->where(function (Builder $sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhereHas('author', fn (Builder $a) => $a->where('name', 'like', "%{$search}%"));
            });
        });
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->cover_image && file_exists(public_path($this->cover_image))) {
            return asset($this->cover_image);
        }

        $genreCovers = [
            'Fantasi' => 'images/covers/fantasi.jpg',
            'Romansa' => 'images/covers/romansa.jpg',
            'Sci-Fi' => 'images/covers/scifi.jpg',
            'Misteri' => 'images/covers/misteri.jpg',
            'Slice of Life' => 'images/covers/slice-of-life.jpg',
        ];

        $path = $genreCovers[$this->genre] ?? null;

        return $path ? asset($path) : null;
    }

    public function getFormattedViewsAttribute(): string
    {
        if ($this->views_count >= 1000) {
            return number_format($this->views_count / 1000, 1) . 'K';
        }
        return (string) $this->views_count;
    }
}
