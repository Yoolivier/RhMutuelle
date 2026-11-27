<?php

namespace App\Service;

use App\Entity\Contrat;

class CalculCotisationService
{
    /**
     * Calcule la cotisation mensuelle d'un contrat.
     */
    public function calculer(Contrat $contrat): string
    {
        $adherent = $contrat->getAdherent();
        $formule = $contrat->getFormule();

        if (!$adherent || !$formule) {
            throw new \InvalidArgumentException(
                'Le contrat doit avoir un adhérent et une formule.'
            );
        }

        // Compter uniquement les bénéficiaires actifs.
        $nombreBeneficiaires = 0;

        foreach ($adherent->getBeneficiaires() as $beneficiaire) {
            if ($beneficiaire->isActif()) {
                $nombreBeneficiaires++;
            }
        }

        // Récupérer les tarifs de la formule.
        $montantBase = $formule->getMontantMensuel();
        $montantParBeneficiaire = $formule->getMontantBeneficiaire();

        if ($montantBase === null || $montantParBeneficiaire === null) {
            throw new \InvalidArgumentException(
                'Les montants de la formule doivent être renseignés.'
            );
        }

        // Convertir les montants en centimes.
        $baseCentimes = $this->enCentimes($montantBase);
        $tarifCentimes = $this->enCentimes($montantParBeneficiaire);

        // Calcul de la cotisation totale.
        $totalCentimes = $baseCentimes
            + ($nombreBeneficiaires * $tarifCentimes);

        // Reconvertir le résultat en euros.
        $montantTotal = intdiv($totalCentimes, 100)
            . '.'
            . str_pad(
                (string) ($totalCentimes % 100),
                2,
                '0',
                STR_PAD_LEFT
            );

        // Enregistrer les valeurs calculées dans le contrat.
        $contrat->setNombreBeneficiaires($nombreBeneficiaires);
        $contrat->setMontantBeneficiaireApplique($montantParBeneficiaire);
        $contrat->setMontantCotisation($montantTotal);

        return $montantTotal;
    }

    /**
     * Convertit un montant en euros en centimes.
     */
    private function enCentimes(string $montant): int
    {
        $montant = str_replace(',', '.', trim($montant));

        if (!preg_match('/^\d+(?:\.\d{1,2})?$/D', $montant)) {
            throw new \InvalidArgumentException(
                'Le montant doit être positif ou nul et comporter au maximum deux décimales.'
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
}

