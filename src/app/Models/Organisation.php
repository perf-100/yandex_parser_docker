<?php

namespace App\Models;

use App\Enums\ParseStatus;
use App\Events\ChangeStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'yandex_url',
        'name',
        'rating',
        'reviews_count',
        'ratings_count',
        'parse_message',
        'parse_status',
        'last_parsed_at',
    ];

    protected $casts = [
        'last_parsed_at' => 'datetime',
        'parse_status' => ParseStatus::class,
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $v) {
                $q->where(function ($q) use ($v) {
                    $q->where('name','like',"%$v%")
                    ->orWhere('yandex_url','like',"%$v%");
                });
            });
    }

    protected static function booted(): void
    {
        static::updated(function (Organisation $organisation) {

            if ($organisation->wasChanged('parse_status')) {

                event(
                    new ChangeStatus($organisation)
                );
            }
        });
    }
}