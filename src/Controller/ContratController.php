<?php

namespace App\Controller;

use App\Entity\Contrat;
use App\Form\ContratType;
use App\Repository\ContratRepository;
use App\Service\CalculCotisationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/contrat')]
final class ContratController extends AbstractController
{
    #[Route(name: 'app_contrat_index', methods: ['GET'])]
    public function index(ContratRepository $contratRepository): Response
    {
        return $this->render('contrat/index.html.twig', [
            'contrats' => $contratRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_contrat_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        CalculCotisationService $calculCotisationService
    ): Response {
        $contrat = new Contrat();

        $form = $this->createForm(ContratType::class, $contrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Calcul automatique de la cotisation
            $calculCotisationService->calculer($contrat);

            // Enregistrement du contrat avec les montants calculés
            $entityManager->persist($contrat);
            $entityManager->flush();

            $this->addFlash('success', 'Le contrat a été créé avec succès.');

            return $this->redirectToRoute(
                'app_contrat_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('contrat/new.html.twig', [
            'contrat' => $contrat,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_contrat_show', methods: ['GET'])]
    public function show(Contrat $contrat): Response
    {
        return $this->render('contrat/show.html.twig', [
            'contrat' => $contrat,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_contrat_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Contrat $contrat,
        EntityManagerInterface $entityManager
    ): Response {
        if($contrat->getStatut() === 'resilie') {
            $this->addFlash('warning', 'Un conrat résilé ne peut être modifié.');
            return $this->redirectToRoute('app_contrat_index');
        }

        $form = $this->createForm(ContratType::class, $contrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le contrat a été modifié avec succès.');

            return $this->redirectToRoute(
                'app_contrat_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('contrat/edit.html.twig', [
            'contrat' => $contrat,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_contrat_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Contrat $contrat,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete'.$contrat->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $entityManager->remove($contrat);
            $entityManager->flush();
        }

        return $this->redirectToRoute(
            'app_contrat_index',
            [],
            Response::HTTP_SEE_OTHER
        );
    }
    #[Route('/{id}/resilier', name: 'app_contrat_resilier', methods: ['POST'])]
    public function resilier(
        Request $request,
        Contrat $contrat,
        EntityManagerInterface $entityManager
    ): Response {

        if (!$this->isCsrfTokenValid(
            'resilier'.$contrat->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $this->addFlash('danger', 'Demande de résiliation invalide.');

            return $this->redirectToRoute('app_contrat_index');
        }

        if ($contrat->getStatut() !== 'resilie') {
            $contrat->setStatut('resilie');
            $contrat->setDateFin(new \DateTimeImmutable('today'));

            $entityManager->flush();

            $this->addFlash('success', 'Le contrat a été résilié avec succès.');
        }

        return $this->redirectToRoute('app_contrat_index');
    }
}
