<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use App\Service\ActivationAdherentService;
use Symfony\Component\Form\FormError;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\Adherent;
use App\Form\AdherentType;
use App\Repository\AdherentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/adherent')]
final class AdherentController extends AbstractController
{
    #[Route(name: 'app_adherent_index', methods: ['GET'])]
    public function index(AdherentRepository $adherentRepository): Response
    {
        return $this->render('adherent/index.html.twig', [
            'adherents' => $adherentRepository->findRecents(),
        ]);
    }

#[Route('/new', name: 'app_adherent_new', methods: ['GET', 'POST'])]
public function new(
    Request $request,
    EntityManagerInterface $entityManager,
    AdherentRepository $adherentRepository,
    UtilisateurRepository $utilisateurRepository,
    UserPasswordHasherInterface $passwordHasher,
    ActivationAdherentService $activationAdherentService
): Response {
    $adherent = new Adherent();

    $form = $this->createForm(AdherentType::class, $adherent);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $email = mb_strtolower(trim($adherent->getEmail()));

        // Vérifier que l'adresse e-mail n'est pas déjà utilisée
        if ($utilisateurRepository->findOneBy(['email' => $email])) {
            $form->addError(new FormError(
                'Cette adresse e-mail est déjà associée à un compte utilisateur.'
            ));
        } else {

            // Générer automatiquement le numéro d'adhérent
            $adherent->setNumeroAdherent(
                $adherentRepository->genererProchainNumero()
            );

            // Normaliser l'adresse e-mail
            $adherent->setEmail($email);

            // Créer le compte utilisateur associé
            $utilisateur = new Utilisateur();

            $utilisateur->setNom($adherent->getNom());
            $utilisateur->setPrenom($adherent->getPrenom());
            $utilisateur->setEmail($email);
            $utilisateur->setRoles(['ROLE_USER']);

            // Le compte reste inactif jusqu'à son activation
            $utilisateur->setActif(false);

            // Mot de passe provisoire aléatoire et sécurisé
            $motDePasseProvisoire = bin2hex(random_bytes(32));

            $utilisateur->setPassword(
                $passwordHasher->hashPassword(
                    $utilisateur,
                    $motDePasseProvisoire
                )
            );

            // Associer les deux entités
            $adherent->setUtilisateur($utilisateur);

            $entityManager->persist($adherent);
            $entityManager->flush();

            // Envoyer le lien d'activation
            try {
                $activationAdherentService->envoyerLienActivation($utilisateur);

                $this->addFlash(
                    'success',
                    'Adhérent enregistré. Un e-mail d’activation a été envoyé à '.$email.'.'
                );
            } catch (TransportExceptionInterface $exception) {
                $this->addFlash(
                    'warning',
                    'Adhérent enregistré, mais l’e-mail d’activation n’a pas pu être envoyé.'
                );
            }

            return $this->redirectToRoute(
                'app_adherent_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }
    }

    return $this->render('adherent/new.html.twig', [
        'adherent' => $adherent,
        'form' => $form,
    ]);
}



    #[Route('/{id}', name: 'app_adherent_show', methods: ['GET'])]
    public function show(Adherent $adherent): Response
    {
        return $this->render('adherent/show.html.twig', [
            'adherent' => $adherent,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_adherent_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Adherent $adherent, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AdherentType::class, $adherent);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_adherent_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('adherent/edit.html.twig', [
            'adherent' => $adherent,
            'form' => $form,
        ]);
    }
    #[Route('/{id}/desactiver', name: 'app_adherent_desactiver', methods: ['POST'])]
    public function desactiver(
    Adherent $adherent,
    Request $request,
    EntityManagerInterface $entityManager
): Response {
    if (!$this->isCsrfTokenValid(
        'desactiver_adherent_' . $adherent->getId(),
        $request->request->get('_token')
    )) {
        $this->addFlash('danger', 'Action non autorisée.');

        return $this->redirectToRoute('app_adherent_index');
    }

    if ($adherent->getStatut() === 'inactif') {
        $this->addFlash('warning', 'Cet adhérent est déjà inactif.');
    } else {
        $adherent->setStatut('inactif');

        $entityManager->flush();

        $this->addFlash(
            'success',
            'L’adhérent a été désactivé. Son historique est conservé.'
        );
    }

    return $this->redirectToRoute('app_adherent_index');
}


}
