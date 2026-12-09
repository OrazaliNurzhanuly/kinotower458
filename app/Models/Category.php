<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'parent_id'];

    /** Родительская категория */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /** Дочерние категории */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /** id самого жанра и его прямых подкатегорий — их нельзя выбрать родителем (будет цикл) */
    public function forbiddenParentIds(): array
    {
        return $this->children()->pluck('id')->push($this->id)->all();
    }

    public function films(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'categories_films');
    }
}
