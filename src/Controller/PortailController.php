<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }


    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->render('portail/accueil.html.twig', [
            'controller_name' => 'Salutation',
            'age' => 19,
        ]);
    }

    #[Route('/procedures', name: 'app_procedures')]
    public function procedures(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'Procedures',
            'age' => 19,
        ]);
    }
}
