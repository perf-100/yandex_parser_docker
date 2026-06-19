<?php

namespace App\Helpers;

use App\Models\Organisation;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class ParserHelper
{
    public function __construct(private ReviewHelper $reviewHelper, private OrganisationHelper $organisationHelper) {

    }

    public function parseOrganisation(Organisation $organisation): array
    {
        $data = $this->runParser($organisation);

        $this->validateResponse($data);

        DB::transaction(function () use ($organisation, $data) {
            $this->organisationHelper->updateStatistics($organisation, $data);

            $this->saveReviews($organisation, $data['reviews']);
        });

        return [
            'organisation' => $organisation->fresh(),
            'saved_reviews' => $organisation->reviews()->count(),
        ];
    }

    private function runParser(Organisation $organisation): array 
    {
        $process = new Process(['node', base_path('parsers/reviews.cjs'), $organisation->yandex_url]);

        $process->setTimeout(300);

        $process->run();

        if (!$process->isSuccessful()) {
            throw new \Exception('Не удалось открыть страницу Яндекс Карт');
        }

        $data = json_decode($process->getOutput(), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Некорректный JSON от парсера');
        }

        if (isset($data['error']) && $data['error'] === true) {
            throw new \Exception($data['message'] ?? 'Ошибка парсинга');
        }

        return $data;
    }

    private function validateResponse(array $data): void 
    {
        if (!isset($data['rating']) || !isset($data['reviews_count'])) {
            throw new \Exception('Парсер вернул неполные данные');
        }

        if (!isset($data['reviews']) || !is_array($data['reviews'])) {
            throw new \Exception('Структура повреждена или отзывы отсутствуют');
        }
    }

    private function saveReviews(Organisation $organisation, array $reviews): void 
    {
        foreach ($reviews as $reviewData) {
            $this->reviewHelper->createIfNotExists($organisation, $reviewData);
        }
    }
}