<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Turtle extends Model
{
    use SoftDeletes;

    public const TYPES = ['Скрытошейная', 'Скрытошейная (морская)'];

    protected $fillable = [
        'title',
        'latin_name',
        'type',
        'short_description',
        'full_description',
        'size',
        'habitat',
        'diet',
        'lifespan_min',
        'lifespan_max',
        'discovered_at',
        'image_path',
    ];

    // Приведение типов: discovered_at всегда возвращается как Carbon
    protected function casts(): array
    {
        return [
            'discovered_at' => 'date',
            'size' => 'integer',
            'lifespan_min' => 'integer',
            'lifespan_max' => 'integer',
        ];
    }

    // ---------- Мутаторы (set) ----------

    /** Название: обрезаем пробелы, первая буква заглавная */
    protected function title(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Str::ucfirst(trim((string) $value)),
        );
    }

    /** Латинское название: "CHELYDRA  serpentina" -> "Chelydra serpentina" */
    protected function latinName(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Str::ucfirst(Str::lower(preg_replace('/\s+/', ' ', trim((string) $value)))),
        );
    }

    /** Дата: принимает "2024-05-17", "17.05.2024" и т.п., хранит в формате Y-m-d */
    protected function discoveredAt(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ? Carbon::parse($value)->format('Y-m-d') : null,
        );
    }

    // ---------- Аксессоры ----------

    /** Продолжительность жизни одной строкой: «30–40 лет» */
    protected function lifespanLabel(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->lifespan_min && ! $this->lifespan_max) {
                return null;
            }
            if ($this->lifespan_min === $this->lifespan_max) {
                return $this->lifespan_max . ' лет';
            }

            return $this->lifespan_min . '–' . $this->lifespan_max . ' лет';
        });
    }

    /** Ссылка на картинку (или заглушка, если картинки нет) */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->image_path
                ? asset('storage/' . $this->image_path)
                : asset('images/placeholder.svg')
        );
    }
}
