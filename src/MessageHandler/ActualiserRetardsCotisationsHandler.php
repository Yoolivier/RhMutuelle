<?php

namespace App\MessageHandler;

use App\Message\ActualiserRetardsCotisationsMessage;
use App\Service\ActualisationRetardCotisationService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ActualiserRetardsCotisationsHandler
{
    public function __construct(
        private ActualisationRetardCotisationService $service
    ) {
    }

    public function __invoke(
        ActualiserRetardsCotisationsMessage $message
    ): void {
        $nombre = $this->service->actualiser();

        echo sprintf(
            "[%s] %d cotisation(s) passée(s) en retard.\n",
            date('Y-m-d H:i:s'),
            $nombre
        );
    }
}
