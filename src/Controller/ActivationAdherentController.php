<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\ActivationCompteType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class ActivationAdherentController extends AbstractController
{
    #[Route(
        '/activation-compte/{token}',
        name: 'app_adherent_activer',
        methods: ['GET', 'POST']
    )]
    public function activer(
        string $token,
        Request $request,
        UtilisateurRepository $utilisateurRepository,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        // On recherche le compte avec le jeton haché.
        $jetonHache = hash('sha256', $token);

        $utilisateur = $utilisateurRepository->findOneBy([
            'jetonActivation' => $jetonHache,
        ]);

        // Vérification de l'existence et de la validité du jeton.
        if (
            !$utilisateur instanceof Utilisateur
            || $utilisateur->getExpirationJeton() === null
            || $utilisateur->getExpirationJeton() < new \DateTimeImmutable()
            || $utilisateur->isActif()
        ) {
            $this->addFlash(
                'danger',
                'Ce lien d’activation est invalide ou a expiré.'
            );

            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(ActivationCompteType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $motDePasse = $form->get('plainPassword')->getData();

            $utilisateur->setPassword(
                $passwordHasher->hashPassword($utilisateur, $motDePasse)
            );

            $utilisateur->setActif(true);
            $utilisateur->setJetonActivation(null);
            $utilisateur->setExpirationJeton(null);

            $entityManager->flush();

            $this->addFlash(
                'success',
                'Votre compte est activé. Vous pouvez maintenant vous connecter.'
            );

            return $this->redirectToRoute('app_login');
        }

        return $this->render('activation_adherent/index.html.twig', [
            'form' => $form,
            'utilisateur' => $utilisateur,
        ]);
    }
}
