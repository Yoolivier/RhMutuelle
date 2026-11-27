<?php

namespace App\EventSubscriber;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class ActiviteUtilisateurSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private Security $security,
        private EntityManagerInterface $entityManager
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 0],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $utilisateur = $this->security->getUser();

        if (!$utilisateur instanceof Utilisateur || !$utilisateur->isActif()) {
            return;
        }

        $maintenant = new \DateTimeImmutable();

        $derniereActivite = $utilisateur->getDerniereActivite();

        if (
            $derniereActivite === null ||
            $derniereActivite < $maintenant->modify('-30 seconds')
        ) {
            $utilisateur->setDerniereActivite($maintenant);

            $this->entityManager->flush();
        }
    }
}
