<?php

namespace App\Security;

use App\Entity\Utilisateur;
use App\Service\HistoriqueEvenementService;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

final class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        private HistoriqueEvenementService $historiqueService,
        private LoggerInterface $logger
    ) {
    }

    public function onAuthenticationSuccess(
        Request $request,
        TokenInterface $token
    ): ?Response {
        $user = $token->getUser();

        if ($user instanceof Utilisateur) {
            $roles = $user->getRoles();

            // Détermination du rôle principal.
            $rolePrincipal = 'ROLE_USER';

            foreach ([
                'ROLE_ADMIN',
                'ROLE_GESTIONNAIRE',
                'ROLE_SECRETAIRE',
                'ROLE_USER',
            ] as $role) {
                if (in_array($role, $roles, true)) {
                    $rolePrincipal = $role;
                    break;
                }
            }

            // Enregistrement de la connexion dans MongoDB.
            try {
                $this->historiqueService->enregistrer(
                    'connexion',
                    'Connexion réussie',
                    $user->getId() !== null
                        ? (string) $user->getId()
                        : null,
                    [
                        'role' => $rolePrincipal,
                    ]
                );
            } catch (\Throwable $exception) {
                // Une indisponibilité de MongoDB ne doit pas bloquer la connexion.
                $this->logger->error(
                    'Impossible d’enregistrer la connexion dans MongoDB.',
                    ['exception' => $exception]
                );
            }

            // Conservation des redirections existantes.
            if (in_array('ROLE_ADMIN', $roles, true)) {
                $route = 'app_dashboard';
            } elseif (in_array('ROLE_GESTIONNAIRE', $roles, true)) {
                $route = 'app_gestionnaire_dashboard';
            } elseif (in_array('ROLE_SECRETAIRE', $roles, true)) {
                $route = 'app_secretaire_dashboard';
            } else {
                $route = 'app_espace_adherent';
            }
        } else {
            $route = 'app_accueil';
        }

        return new RedirectResponse(
            $this->urlGenerator->generate($route)
        );
    }
}
