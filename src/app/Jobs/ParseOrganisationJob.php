<?php

namespace App\Jobs;

use App\Enums\ParseStatus;
use App\Helpers\ParserHelper;
use App\Models\Organisation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ParseOrganisationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Organisation $organisation)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(ParserHelper $parser): void
    {
        $this->organisation->update([
            'parse_status' => ParseStatus::PARSING,
            'parse_message' => null,
        ]);

        try {

            $result = $parser->parseOrganisation($this->organisation);

            $this->organisation->update([
                'parse_status' => ParseStatus::SUCCESS,
                'parse_message' => 'Сохранено отзывов: ' . $result['saved_reviews'],
            ]);
            
        } catch (\Throwable $e) {

            $this->organisation->update([
                'parse_status' => ParseStatus::ERROR,
                'parse_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
