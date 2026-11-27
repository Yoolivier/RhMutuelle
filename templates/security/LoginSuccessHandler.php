<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

final class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator
    ) {
    }

    public function onAuthenticationSuccess(
        Request $request,
        TokenInterface $token
    ): ?Response {
        $user = $token->getUser();

        if ($user instanceof UserInterface) {
            $roles = $user->getRoles();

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
