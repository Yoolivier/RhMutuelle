<?php

namespace App\Controller;

use App\Entity\Paiement;
use App\Form\PaiementType;
use App\Repository\CotisationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_SECRETAIRE')]
#[Route('/cotisation', name: 'app_cotisation_')]
class CotisationController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        CotisationRepository $cotisationRepository
    ): Response {
        $cotisations = $cotisationRepository->findBy(
            [],
            ['periode' => 'DESC']
        );

        return $this->render('cotisation/index.html.twig', [
            'cotisations' => $cotisations,
        ]);
    }

    #[Route(
        '/{id}',
        name: 'show',
        methods: ['GET'],
        requirements: ['id' => '\d+']
    )]
    public function show(
        int $id,
        CotisationRepository $cotisationRepository
    ): Response {
        $cotisation = $cotisationRepository->find($id);

        if (!$cotisation) {
            throw $this->createNotFoundException(
                'La cotisation demandée est introuvable.'
            );
        }

        return $this->render('cotisation/show.html.twig', [
            'cotisation' => $cotisation,
        ]);
    }

    #[Route(
        '/{id}/paiement',
        name: 'paiement',
        methods: ['GET', 'POST'],
        requirements: ['id' => '\d+']
    )]
    public function paiement(
        int $id,
        Request $request,
        CotisationRepository $cotisationRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $cotisation = $cotisationRepository->find($id);

        if (!$cotisation) {
            throw $this->createNotFoundException(
                'La cotisation demandée est introuvable.'
            );
        }

        if ($cotisation->getStatut() === 'annulee') {
            throw $this->createAccessDeniedException(
                'Impossible d’enregistrer un paiement sur une cotisation annulée.'
            );
        }

        $montantDuCentimes = self::montantEnCentimes(
            $cotisation->getMontantDu() ?? '0.00'
        );

        $montantPayeCentimes = self::montantEnCentimes(
            $cotisation->getMontantPaye()
        );

        $soldeCentimes = $montantDuCentimes - $montantPayeCentimes;

        if ($soldeCentimes <= 0) {
            $this->addFlash(
                'info',
                'Cette cotisation est déjà intégralement réglée.'
            );

            return $this->redirectToRoute('app_cotisation_show', [
                'id' => $id,
            ]);
        }

        $paiement = new Paiement();

        $form = $this->createForm(PaiementType::class, $paiement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $montantSaisi = $paiement->getMontant();

            $montantPaiementCentimes = self::montantEnCentimes(
                $montantSaisi ?? '0.00'
            );

            if ($montantPaiementCentimes > $soldeCentimes) {
                $form->addError(new FormError(
                    'Le paiement ne peut pas dépasser le solde restant de '
                    . number_format($soldeCentimes / 100, 2, ',', ' ')
                    . ' €.'
                ));
            } else {
                $nouveauMontantPayeCentimes =
                    $montantPayeCentimes + $montantPaiementCentimes;

                $cotisation->addPaiement($paiement);

                $cotisation->setMontantPaye(
                    number_format(
                        $nouveauMontantPayeCentimes / 100,
                        2,
                        '.',
                        ''
                    )
                );

                if ($nouveauMontantPayeCentimes >= $montantDuCentimes) {
                    $cotisation->setStatut('payee');
                } elseif (
                    $cotisation->getDateEcheance() < new \DateTimeImmutable('today')
                ) {
                    $cotisation->setStatut('en_retard');
                } elseif ($nouveauMontantPayeCentimes > 0) {
                    $cotisation->setStatut('partiellement_payee');
                } else {
                    $cotisation->setStatut('en_attente');
                }

                $entityManager->flush();

                $this->addFlash(
                    'success',
                    'Le paiement a été enregistré avec succès.'
                );

                return $this->redirectToRoute('app_cotisation_show', [
                    'id' => $id,
                ]);
            }
        }

        return $this->render('cotisation/paiement.html.twig', [
            'cotisation' => $cotisation,
            'form' => $form->createView(),
            'soldeRestant' => number_format(
                $soldeCentimes / 100,
                2,
                '.',
                ''
            ),
        ]);
    }

    private static function montantEnCentimes(string $montant): int
    {
        $montant = str_replace(',', '.', trim($montant));

        [$euros, $centimes] = array_pad(
            explode('.', $montant, 2),
            2,
            '00'
        );

        $centimes = str_pad(
            substr($centimes, 0, 2),
            2,
            '0'
        );

        return ((int) $euros * 100) + (int) $centimes;
    }
}
