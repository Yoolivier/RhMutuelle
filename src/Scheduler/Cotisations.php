<?php

namespace App\Scheduler;

use App\Message\GenererCotisationsMessage;
use App\Message\ActualiserRetardsCotisationsMessage;
use Symfony\Component\Scheduler\Attribute\AsSchedule;
use Symfony\Component\Scheduler\RecurringMessage;
use Symfony\Component\Scheduler\Schedule;
use Symfony\Component\Scheduler\ScheduleProviderInterface;
use Symfony\Contracts\Cache\CacheInterface;

#[AsSchedule('cotisations')]
final class Cotisations implements ScheduleProviderInterface
{
    public function __construct(
        private CacheInterface $cache,
    ) {
    }

    public function getSchedule(): Schedule
    {
        return (new Schedule())
            // Génération mensuelle des cotisations
            ->add(
                RecurringMessage::cron(
                    '0 0 1 * *',
                    new GenererCotisationsMessage(),
                    'Europe/Paris'
                )
            )
            // Actualisation quotidienne des retards
            ->add(
                RecurringMessage::cron(
                    '5 0 * * *',
                    new ActualiserRetardsCotisationsMessage(),
                    'Europe/Paris'
                )
            )
            ->stateful($this->cache);
    }
}
