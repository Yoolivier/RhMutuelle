<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GestionnaireController extends AbstractController
{
    #[Route('/gestionnaire', name: 'app_gestionnaire_dashboard')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_GESTIONNAIRE');

        return $this->render('gestionnaire/dashboard/index.html.twig');
    }
}
