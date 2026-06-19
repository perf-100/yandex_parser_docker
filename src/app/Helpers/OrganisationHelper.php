<?php

namespace App\Helpers;

use App\Enums\ParseStatus;
use App\Jobs\ParseOrganisationJob;
use App\Models\Organisation;
use App\Models\User;

class OrganisationHelper
{
    private $limit = 50;

    public function paginate(User $user, array $filters)
    {
        $data = Organisation::where('user_id', $user->id)->filter($filters)->orderBy('created_at', 'desc')->paginate($this->limit)->withQueryString();

        return $data;
    }

    public function create(User $user, array $input): Organisation
    {
        $organisation = Organisation::create([
            'user_id' => $user->id,
            'name' => $input['name'],
            'yandex_url' => $input['yandex_url'],
        ]);

        return $organisation;
    }

    public function delete(Organisation $organisation): void
    {
        $organisation->delete();
    }
    
    public function queueParsing(Organisation $organisation): void
    {
        if ($organisation->parse_status === ParseStatus::QUEUED || $organisation->parse_status === ParseStatus::PARSING) {
            return;
        }

        $organisation->update([
            'parse_status' => ParseStatus::QUEUED,
            'parse_message' => null,
        ]);

        ParseOrganisationJob::dispatch($organisation);
    }

    public function updateStatistics(Organisation $organisation, array $data): void 
    {
        $organisation->update([
            'rating' => $data['rating'] ?? null,
            'reviews_count' => $data['reviews_count'] ?? 0,
            'ratings_count' => $data['ratings_count'] ?? 0,
            'last_parsed_at' => now(),
        ]);
    }
}