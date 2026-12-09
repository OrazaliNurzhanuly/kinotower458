<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Film extends Model
{
    use HasFactory, SoftDeletes;

    /** Допустимые возрастные ограничения */
    public const AGES = [0, 6, 12, 16, 18];

    protected $fillable = [
        'name',
        'country_id',
        'duration',
        'year_of_issue',
        'age',
        'link_img',
        'link_kinopoisk',
        'link_video',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /** Таблица-связка categories_films (имя задано явно, т.к. отличается от соглашения Laravel) */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'categories_films');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }
}
