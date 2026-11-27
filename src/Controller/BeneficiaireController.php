<?php

namespace App\Controller;

use App\Entity\Adherent;
use App\Entity\Beneficiaire;
use App\Form\BeneficiaireType;
use App\Repository\BeneficiaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BeneficiaireController extends AbstractController
{
    #[Route('/beneficiaire', name: 'app_beneficiaire')]
    public function index(
        BeneficiaireRepository $beneficiaireRepository


        ): Response
    {
        $beneficiaires = $beneficiaireRepository->findBy(
            [],
            ['nom' => 'ASC', 'prenom' =>  'ASC']
        );
        return $this->render('beneficiaire/index.html.twig', [
            'beneficiaires' => $beneficiaires,
        ]);
    }
    #[Route('/nouveau', name: 'app_beneficiaire_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $beneficiaire = new Beneficiaire();

        $form = $this->createForm(BeneficiaireType::class, $beneficiaire);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($beneficiaire);
            $entityManager->flush();

            $this->addFlash('success', 'Le bénéficiaire a été ajouté avec succès.');

            return $this->redirectToRoute('app_beneficiaire');
        }

        return $this->render('beneficiaire/new.html.twig', [
            'beneficiaire' => $beneficiaire,
            'form' => $form,
        ]);
    }

        #[Route(
        '/nouveau/adherent/{id}',
        name: 'app_beneficiaire_new_for_adherent',
        methods: ['GET', 'POST']
    )]
        public function newForAdherent(
            Adherent $adherent,
            Request $request,
            EntityManagerInterface $entityManager
        ): Response {
            $beneficiaire = new Beneficiaire();

            // Associer automatiquement le bénéficiaire à son adhérent.
            $beneficiaire->setAdherent($adherent);

            // Verrouiller le champ adhérent dans le formulaire.
            $form = $this->createForm(
                BeneficiaireType::class,
                $beneficiaire,
                ['adherent_locked' => true]
            );

            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $entityManager->persist($beneficiaire);
                $entityManager->flush();

                $this->addFlash(
                    'success',
                    'Le bénéficiaire a été ajouté avec succès.'
                );

                return $this->redirectToRoute(
                    'app_adherent_show',
                    ['id' => $adherent->getId()]
                );
            }

            return $this->render('beneficiaire/new.html.twig', [
                'beneficiaire' => $beneficiaire,
                'form' => $form,
                'adherent' => $adherent,
            ]);
        }

    #[Route('/{id}/modifier', name: 'app_beneficiaire_edit', methods: ['GET', 'POST'])]
    public function edit(
        Beneficiaire $beneficiaire,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(BeneficiaireType::class, $beneficiaire);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le bénéficiaire a été modifié avec succès.');

            return $this->redirectToRoute('app_beneficiaire');
        }

        return $this->render('beneficiaire/edit.html.twig', [
            'beneficiaire' => $beneficiaire,
            'form' => $form,
        ]);
    }
    #[Route('/{id}/supprimer', name: 'app_beneficiaire_delete', methods: ['POST'])]
    public function delete(
        Beneficiaire $beneficiaire,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'supprimer_beneficiaire_' . $beneficiaire->getId(),
            $request->request->get('_token')
        )) {
            $entityManager->remove($beneficiaire);
            $entityManager->flush();

            $this->addFlash('success', 'Le bénéficiaire a été supprimé avec succès.');
        }

        return $this->redirectToRoute('app_beneficiaire');
    }

}
