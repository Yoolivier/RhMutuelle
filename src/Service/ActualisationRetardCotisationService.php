<?php

namespace App\Service;

use App\Repository\CotisationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Throwable;

class ActualisationRetardCotisationService
{
    public function __construct(
        private CotisationRepository $cotisationRepository,
        private EntityManagerInterface $entityManager,
        private HistoriqueEvenementService $historiqueEvenementService,
        private LoggerInterface $logger
    ) {
    }

    /**
     * Met à jour le statut des cotisations dont l'échéance est dépassée
     * et enregistre leur premier passage en retard dans MongoDB.
     */
    public function actualiser(): int
    {
        $cotisations = $this->cotisationRepository->findEnRetard();

        $nombreActualise = 0;
        $evenementsAEnregistrer = [];

        foreach ($cotisations as $cotisation) {
            if ($cotisation->getStatut() !== 'en_retard') {
                $cotisation->setStatut('en_retard');
                $nombreActualise++;

                $contrat = $cotisation->getContrat();
                $adherent = $contrat?->getAdherent();

                $evenementsAEnregistrer[] = [
                    'cotisationId' => $cotisation->getId(),
                    'contratId' => $contrat?->getId(),
                    'adherentId' => $adherent?->getId(),
                    'periode' => $cotisation->getPeriode()?->format('Y-m-d'),
                    'dateEcheance' => $cotisation->getDateEcheance()?->format('Y-m-d'),
                    'montantDu' => $cotisation->getMontantDu(),
                ];
            }
        }

        if ($nombreActualise > 0) {
            // On enregistre d'abord les changements dans MySQL.
            $this->entityManager->flush();

            // Puis on enregistre les événements dans MongoDB.
            foreach ($evenementsAEnregistrer as $donnees) {
                try {
                    $this->historiqueEvenementService->enregistrer(
                        'retard_paiement',
                        'Une cotisation est passée en retard.',
                        null,
                        $donnees
                    );
                } catch (Throwable $exception) {
                    $this->logger->error(
                        'Impossible d’enregistrer un événement de retard de paiement dans MongoDB.',
                        [
                            'cotisationId' => $donnees['cotisationId'],
                            'exception' => $exception->getMessage(),
                        ]
                    );
                }
            }
        }

        return $nombreActualise;
    }
}
