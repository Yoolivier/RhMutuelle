<?php

namespace App\Service;

use App\Entity\Cotisation;
use App\Entity\Paiement;
use App\Repository\PaiementRepository;
use Doctrine\ORM\EntityManagerInterface;

class PaiementService
{
    public function __construct(
        private PaiementRepository $paiementRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Enregistre un paiement et met à jour la cotisation.
     */
    public function enregistrer(Paiement $paiement): void
    {
        $cotisation = $paiement->getCotisation();

        if (!$cotisation instanceof Cotisation) {
            throw new \InvalidArgumentException(
                'Le paiement doit être associé à une cotisation.'
            );
        }

        if ($cotisation->getStatut() === 'annulee') {
            throw new \InvalidArgumentException(
                'Impossible de payer une cotisation annulée.'
            );
        }

        $montantPaiement = $this->enCentimes(
            $paiement->getMontant()
        );

        if ($montantPaiement <= 0) {
            throw new \InvalidArgumentException(
                'Le montant du paiement doit être supérieur à zéro.'
            );
        }

        $montantDu = $this->enCentimes(
            $cotisation->getMontantDu()
        );

        $totalDejaPaye = $this->enCentimes(
            $this->paiementRepository->calculerTotalPaye($cotisation)
        );

        $nouveauTotal = $totalDejaPaye + $montantPaiement;

        if ($nouveauTotal > $montantDu) {
            $soldeRestant = $montantDu - $totalDejaPaye;

            throw new \InvalidArgumentException(
                sprintf(
                    'Paiement refusé. Le solde restant est de %s €.',
                    $this->formaterMontant($soldeRestant)
                )
            );
        }

        $cotisation->addPaiement($paiement);

        $cotisation->setMontantPaye(
            $this->formaterMontant($nouveauTotal)
        );

        $aujourdHui = new \DateTimeImmutable('today');

        if ($nouveauTotal >= $montantDu) {
            $statut = 'payee';
        } elseif ($cotisation->getDateEcheance() < $aujourdHui) {
            $statut = 'en_retard';
        } elseif ($nouveauTotal > 0) {
            $statut = 'partiellement_payee';
        } else {
            $statut = 'en_attente';
        }

        $cotisation->setStatut($statut);

        $this->entityManager->persist($paiement);
        $this->entityManager->flush();
    }

    private function enCentimes(string $montant): int
    {
        $montant = str_replace(',', '.', trim($montant));

        if (!preg_match('/^\d+(?:\.\d{1,2})?$/D', $montant)) {
            throw new \InvalidArgumentException(
                'Montant invalide.'
            );
        }

        [$euros, $centimes] = array_pad(
            explode('.', $montant, 2),
            2,
            '0'
        );

        return ((int) $euros * 100)
            + (int) str_pad($centimes, 2, '0');
    }

    private function formaterMontant(int $centimes): string
    {
        return intdiv($centimes, 100)
            . '.'
            . str_pad(
                (string) ($centimes % 100),
                2,
                '0',
                STR_PAD_LEFT
            );
    }
}
