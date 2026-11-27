<?php

namespace App\MessageHandler;

use App\Message\GenererCotisationsMessage;
use App\Service\GenerationCotisationService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class GenererCotisationsHandler
{
    public function __construct(
        private GenerationCotisationService $generationCotisationService
    ) {
    }

    public function __invoke(
        GenererCotisationsMessage $message
    ): void {
        $this->generationCotisationService->genererPourMois();
    }
}
