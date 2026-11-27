<?php

namespace App\Controller;

use App\Entity\Adherent;
use App\Entity\Cotisation;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/mon-espace')]
#[IsGranted('ROLE_USER')]
class EspaceAdherentController extends AbstractController
{
    private function getAdherentConnecte(): Adherent
    {
        $utilisateur = $this->getUser();

        if (!$utilisateur instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }

        $adherent = $utilisateur->getAdherent();

        if (!$adherent instanceof Adherent) {
            throw $this->createAccessDeniedException(
                'Aucun dossier adhérent associé à ce compte.'
            );
        }

        return $adherent;
    }

    #[Route('', name: 'app_espace_adherent', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $utilisateur = $this->getUser();

        if (!$utilisateur instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }

        $adherent = $utilisateur->getAdherent();

        if (!$adherent instanceof Adherent) {
            return $this->render('espace_adherent/index.html.twig', [
                'utilisateur' => $utilisateur,
                'adherent' => null,
                'nombreContratsActifs' => 0,
                'nombreBeneficiairesActifs' => 0,
                'prochaineCotisation' => null,
                'totalPaye' => 0,
                'historiquePaiements' => [],
            ]);
        }

        $contrats = $adherent->getContrats();

        $nombreContratsActifs = 0;
        $cotisations = [];

        foreach ($contrats as $contrat) {
            if ($contrat->getStatut() === 'actif') {
                $nombreContratsActifs++;
            }

            foreach ($contrat->getCotisations() as $cotisation) {
                if ($cotisation->getStatut() !== 'annulee') {
                    $cotisations[] = $cotisation;
                }
            }
        }

        $nombreBeneficiairesActifs = 0;

        foreach ($adherent->getBeneficiaires() as $beneficiaire) {
            if ($beneficiaire->isActif()) {
                $nombreBeneficiairesActifs++;
            }
        }

        $prochaineCotisation = null;
        $totalPaye = 0.0;
        $historiquePaiements = [];

        foreach ($cotisations as $cotisation) {
            $montantDu = (float) $cotisation->getMontantDu();
            $montantPaye = (float) $cotisation->getMontantPaye();

            $totalPaye += $montantPaye;

            if ($montantPaye < $montantDu) {
                if (
                    $prochaineCotisation === null
                    || $cotisation->getDateEcheance()
                        < $prochaineCotisation->getDateEcheance()
                ) {
                    $prochaineCotisation = $cotisation;
                }
            }

            foreach ($cotisation->getPaiements() as $paiement) {
                $historiquePaiements[] = $paiement;
            }
        }

        usort(
            $historiquePaiements,
            static fn ($a, $b) =>
                $b->getDatePaiement() <=> $a->getDatePaiement()
        );

        return $this->render('espace_adherent/index.html.twig', [
            'utilisateur' => $utilisateur,
            'adherent' => $adherent,
            'nombreContratsActifs' => $nombreContratsActifs,
            'nombreBeneficiairesActifs' => $nombreBeneficiairesActifs,
            'prochaineCotisation' => $prochaineCotisation,
            'totalPaye' => number_format($totalPaye, 2, '.', ''),
            'historiquePaiements' => array_slice($historiquePaiements, 0, 10),
        ]);
    }

    #[Route(
        '/statistiques/cotisations',
        name: 'app_espace_adherent_stats_cotisations',
        methods: ['GET']
    )]
    public function statistiquesCotisations(): JsonResponse
    {
        $adherent = $this->getAdherentConnecte();

        $debut = new \DateTimeImmutable('first day of this month');
        $debut = $debut->modify('-5 months');

        $labels = [];
        $montantsDus = [];
        $montantsPayes = [];
        $periodes = [];

        for ($i = 0; $i < 6; $i++) {
            $periode = $debut->modify("+{$i} months");
            $cle = $periode->format('Y-m');

            $periodes[$cle] = $i;
            $labels[] = $periode->format('m/Y');
            $montantsDus[] = 0.0;
            $montantsPayes[] = 0.0;
        }

        foreach ($adherent->getContrats() as $contrat) {
            foreach ($contrat->getCotisations() as $cotisation) {
                if ($cotisation->getStatut() === 'annulee') {
                    continue;
                }

                $cle = $cotisation->getPeriode()->format('Y-m');

                if (!array_key_exists($cle, $periodes)) {
                    continue;
                }

                $index = $periodes[$cle];

                $montantsDus[$index] += (float) $cotisation->getMontantDu();
                $montantsPayes[$index] += (float) $cotisation->getMontantPaye();
            }
        }

        return $this->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Montants dus (€)',
                    'data' => array_map(
                        static fn ($montant) => round($montant, 2),
                        $montantsDus
                    ),
                ],
                [
                    'label' => 'Montants payés (€)',
                    'data' => array_map(
                        static fn ($montant) => round($montant, 2),
                        $montantsPayes
                    ),
                ],
            ],
        ]);
    }

    #[Route(
        '/statistiques/repartition',
        name: 'app_espace_adherent_stats_repartition',
        methods: ['GET']
    )]
    public function statistiquesRepartition(): JsonResponse
    {
        $adherent = $this->getAdherentConnecte();

        $statuts = [
            'payee' => 'Payées',
            'partiellement_payee' => 'Partiellement payées',
            'en_attente' => 'En attente',
            'en_retard' => 'En retard',
        ];

        $totaux = array_fill_keys(array_keys($statuts), 0);

        foreach ($adherent->getContrats() as $contrat) {
            foreach ($contrat->getCotisations() as $cotisation) {
                $statut = $cotisation->getStatut();

                if (isset($totaux[$statut])) {
                    $totaux[$statut]++;
                }
            }
        }

        return $this->json([
            'labels' => array_values($statuts),
            'datasets' => [[
                'label' => 'Nombre de cotisations',
                'data' => array_values($totaux),
            ]],
        ]);
    }
}
