<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganisationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'yandex_url' => $this->yandex_url,
            'rating' => $this->rating,
            'reviews_count' => $this->reviews_count,
            'ratings_count' => $this->ratings_count,
            'parse_status' => $this->parse_status->label(),
            'parse_message' => $this->parse_message,
            'last_parsed_at' => $this->last_parsed_at?->format('d.m.Y H:i'),
        ];
    }
}
