<?php

namespace App\Helpers;

use App\Models\Organisation;
use App\Models\Review;
use Carbon\Carbon;

class ReviewHelper
{
    private $limit = 50;

    public function paginate(Organisation $organisation, array $filters)
    {
        $data = $organisation->reviews()->filter($filters)->orderBy('reviewed_at', 'asc')->paginate($this->limit)->withQueryString();

        return $data;
    }

    public function createIfNotExists(Organisation $organisation, array $reviewData): void 
    {
        $originalId = md5(($reviewData['author'] ?? '') . '|' . ($reviewData['date'] ?? '') . '|' . ($reviewData['text'] ?? ''));

        Review::firstOrCreate(
            [
                'organisation_id' => $organisation->id,
                'original_id' => $originalId,
            ],
            [
                'author' => $reviewData['author'] ?? null,
                'rating' => (int) ($reviewData['rating'] ?? 0),
                'text' => $reviewData['text'] ?? null,
                'reviewed_at' => $this->parseRussianDate($reviewData['date'] ?? null),
            ]
        );
    }

    private function parseRussianDate(?string $date): ?Carbon
    {
        if (!$date) {
            return null;
        }

        $months = [
            'января' => 'January',
            'февраля' => 'February',
            'марта' => 'March',
            'апреля' => 'April',
            'мая' => 'May',
            'июня' => 'June',
            'июля' => 'July',
            'августа' => 'August',
            'сентября' => 'September',
            'октября' => 'October',
            'ноября' => 'November',
            'декабря' => 'December',
        ];

        $date = strtr($date, $months);

        try {
            return Carbon::parse($date);
        } catch (\Throwable $e) {
            return null;
        }
    }
}