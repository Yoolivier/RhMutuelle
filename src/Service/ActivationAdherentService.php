<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class ActivationAdherentService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private MailerInterface $mailer,
        private UrlGeneratorInterface $urlGenerator,
        private string $mailerFromEmail
    ) {
    }

    public function envoyerLienActivation(Utilisateur $utilisateur): void
    {
        // Génération d'un jeton aléatoire sécurisé.
        $jeton = bin2hex(random_bytes(32));

        // Seule l'empreinte SHA-256 est conservée en base.
        $utilisateur->setJetonActivation(hash('sha256', $jeton));

        // Le lien expire dans 24 heures.
        $utilisateur->setExpirationJeton(
            new \DateTimeImmutable('+24 hours')
        );

        $this->entityManager->flush();

        // Génération du lien d'activation.
        $url = $this->urlGenerator->generate(
            'app_adherent_activer',
            ['token' => $jeton],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // Préparation du message.
        $email = (new TemplatedEmail())
            ->from(new Address($this->mailerFromEmail, 'RhMutuelle'))
            ->to($utilisateur->getEmail())
            ->subject('Activez votre compte RhMutuelle')
            ->htmlTemplate('emails/activation_adherent.html.twig')
            ->context([
                'utilisateur' => $utilisateur,
                'url_activation' => $url,
            ]);

        $this->mailer->send($email);
    }
}
