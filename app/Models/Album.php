<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Album extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'artist',
        'artist_russian',
        'cover_image',
        'duration',
        'release_date',
        'description',
        'genre'
    ];

    protected $casts = [
        'release_date' => 'date'
    ];

    /**
     * Мутатор для release_date - форматируем дату
     */
    protected function releaseDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('d.m.Y') : null,
            set: fn ($value) => $value ? \Carbon\Carbon::createFromFormat('d.m.Y', $value)->format('Y-m-d') : null
        );
    }

    /**
     * Мутатор для длительности - форматируем
     */
    protected function duration(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? $value . ' мин' : null,
            set: fn ($value) => str_replace(' мин', '', $value)
        );
    }

    /**
     * Мутатор для описания - ограничиваем длину
     */
    protected function shortDescription(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->description ? substr($this->description, 0, 100) . '...' : null
        );
    }

    /**
     * Scope для поиска по жанру
     */
    public function scopeByGenre($query, $genre)
    {
        return $query->where('genre', 'like', "%{$genre}%");
    }
}