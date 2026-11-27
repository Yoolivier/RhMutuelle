<?php

namespace App\Service;

use App\Entity\Cotisation;
use App\Repository\ContratRepository;
use App\Repository\CotisationRepository;
use Doctrine\ORM\EntityManagerInterface;

class GenerationCotisationService
{
    public function __construct(
        private ContratRepository $contratRepository,
        private CotisationRepository $cotisationRepository,
        private CalculCotisationService $calculCotisationService,
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Génère les cotisations pour un mois donné.
     *
     * Si aucune date n'est fournie, utilise le mois en cours.
     */
    public function genererPourMois(
        ?\DateTimeImmutable $date = null
    ): int {
        $date = $date ?? new \DateTimeImmutable();

        $debutMois = $date
            ->modify('first day of this month')
            ->setTime(0, 0);

        $finMois = $date
            ->modify('last day of this month')
            ->setTime(0, 0);

        $periode = $debutMois;
        $nombreJoursMois = (int) $debutMois->format('t');

        $contrats = $this->contratRepository->findContratsActifs(
            $debutMois,
            $finMois
        );

        $nombreGenere = 0;

        foreach ($contrats as $contrat) {
            // Vérifier qu'une cotisation n'existe pas déjà.
            $existante = $this->cotisationRepository
                ->findByContratEtPeriode($contrat, $periode);

            if ($existante !== null) {
                continue;
            }

            $dateDebutContrat = $contrat->getDateDebut();
            $dateFinContrat = $contrat->getDateFin();

            if ($dateDebutContrat === null) {
                continue;
            }

            // Déterminer les jours réellement couverts.
            $debutCouvert = $dateDebutContrat > $debutMois
                ? $dateDebutContrat
                : $debutMois;

            $finCouvert = $dateFinContrat !== null
                && $dateFinContrat < $finMois
                    ? $dateFinContrat
                    : $finMois;

            $joursCouverts = (int) $debutCouvert
                ->diff($finCouvert)->days + 1;

            if ($joursCouverts <= 0) {
                continue;
            }

            // Calculer le montant mensuel normal.
            $montantMensuel = $this->calculCotisationService
                ->calculer($contrat);

            $montantMensuelCentimes = $this->enCentimes(
                $montantMensuel
            );

            // Appliquer le prorata temporis.
            $montantDuCentimes = (int) round(
                $montantMensuelCentimes
                * $joursCouverts
                / $nombreJoursMois,
                0,
                PHP_ROUND_HALF_UP
            );

            $montantDu = $this->formaterMontant(
                $montantDuCentimes
            );

            // Déterminer la date d'échéance.
            $quinzeDuMois = $debutMois->setDate(
                (int) $debutMois->format('Y'),
                (int) $debutMois->format('m'),
                15
            );

            $dateEcheance = $dateDebutContrat > $quinzeDuMois
                ? $dateDebutContrat->modify('+15 days')
                : $quinzeDuMois;

            // Créer la cotisation.
            $cotisation = new Cotisation();

            $cotisation
                ->setPeriode($periode)
                ->setDateEcheance($dateEcheance)
                ->setMontantDu($montantDu)
                ->setContrat($contrat);

            $contrat->addCotisation($cotisation);

            $this->entityManager->persist($cotisation);

            $nombreGenere++;
        }

        $this->entityManager->flush();

        return $nombreGenere;
    }

    /**
     * Convertit un montant en euros en centimes.
     */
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

    /**
     * Convertit des centimes en montant décimal.
     */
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
