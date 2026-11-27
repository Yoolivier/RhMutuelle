<?php

namespace App\Command;

use App\Service\GenerationCotisationService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generer-cotisations',
    description: 'Génère les cotisations pour un mois donné'
)]
class GenererCotisationsCommand extends Command
{
    public function __construct(
        private GenerationCotisationService $generationCotisationService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument(
            'mois',
            InputArgument::OPTIONAL,
            'Mois à générer au format AAAA-MM'
        );
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $io = new SymfonyStyle($input, $output);

        $mois = $input->getArgument('mois');

        if ($mois !== null) {
            if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mois)) {
                $io->error('Format invalide. Utilisez AAAA-MM, par exemple 2026-11.');
                return Command::FAILURE;
            }

            $date = \DateTimeImmutable::createFromFormat(
                '!Y-m',
                $mois
            );

            if ($date === false) {
                $io->error('Impossible de lire le mois indiqué.');
                return Command::FAILURE;
            }
        } else {
            $date = new \DateTimeImmutable();
        }

        $io->title('Génération des cotisations');

        $nombreGenere = $this->generationCotisationService
            ->genererPourMois($date);

        $io->success(sprintf(
            '%d cotisation(s) générée(s) pour %s.',
            $nombreGenere,
            $date->format('m/Y')
        ));

        return Command::SUCCESS;
    }
}
