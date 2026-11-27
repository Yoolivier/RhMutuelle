<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SecretaireController extends AbstractController
{
    #[Route('/secretaire', name: 'app_secretaire_dashboard')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_SECRETAIRE');

        return $this->render('secretaire/dashboard/index.html.twig');
    }
}
