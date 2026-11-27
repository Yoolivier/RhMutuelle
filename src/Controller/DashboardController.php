<?php

namespace App\Controller;

use App\Entity\Adherent;
use App\Entity\Beneficiaire;
use App\Entity\Contrat;
use App\Entity\Formule;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'app_dashboard', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager,
    UtilisateurRepository $utilisateurRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $utilisateurConnecte = $this->getUser();
        $nombreAdherents = $entityManager
            ->getRepository(Adherent::class)
            ->count([]);

        $nombreBeneficiaires = $entityManager
            ->getRepository(Beneficiaire::class)
            ->count(['actif' => true]);

        $nombreContratsActifs = $entityManager
            ->getRepository(Contrat::class)
            ->count(['statut' => 'actif']);

        $nombreFormulesActives = $entityManager
            ->getRepository(Formule::class)
            ->count(['actif' => true]);
            $nombreUtilisateursEnLigne = $utilisateurRepository->countUtilisateursEnLigne();

        return $this->render('admin/dashboard/index.html.twig', [
            'nombreAdherents' => $nombreAdherents,
            'nombreBeneficiaires' => $nombreBeneficiaires,
            'nombreContratsActifs' => $nombreContratsActifs,
            'nombreFormulesActives' => $nombreFormulesActives,
            'nombreUtilisateursEnLigne' => $nombreUtilisateursEnLigne,
            'utilisateurConnecte' => $utilisateurConnecte
        ]);
    }

    #[Route(
    '/admin/statistiques/utilisateurs-en-ligne',
    name: 'app_admin_stats_utilisateurs_en_ligne',
    methods: ['GET']
    )]
    public function statistiquesUtilisateursEnLigne(
        UtilisateurRepository $utilisateurRepository
    ): JsonResponse {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->json([
            'nombre' => $utilisateurRepository->countUtilisateursEnLigne(),
        ]);
    }
    #[Route('/admin/statistiques/contrats', name: 'app_admin_stats_contrats', methods: ['GET'])]
    public function statistiquesContrats(EntityManagerInterface $entityManager): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $resultats = $entityManager->createQueryBuilder()
            ->select('c.statut AS statut, COUNT(c.id) AS total')
            ->from(Contrat::class, 'c')
            ->groupBy('c.statut')
            ->getQuery()
            ->getArrayResult();

        return $this->json([
            'labels' => array_column($resultats, 'statut'),
            'datasets' => [[
                'label' => 'Nombre de contrats',
                'data' => array_map('intval', array_column($resultats, 'total')),
            ]],
        ]);
    }

    #[Route('/admin/statistiques/beneficiaires', name: 'app_admin_stats_beneficiaires', methods: ['GET'])]
    public function statistiquesBeneficiaires(EntityManagerInterface $entityManager): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $resultats = $entityManager->createQueryBuilder()
            ->select('b.actif AS actif, COUNT(b.id) AS total')
            ->from(Beneficiaire::class, 'b')
            ->groupBy('b.actif')
            ->getQuery()
            ->getArrayResult();

        $labels = [];
        $totaux = [];

        foreach ($resultats as $resultat) {
            $labels[] = (bool) $resultat['actif'] ? 'Actifs' : 'Inactifs';
            $totaux[] = (int) $resultat['total'];
        }

        return $this->json([
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Nombre de bénéficiaires',
                'data' => $totaux,
            ]],
        ]);
    }
}
