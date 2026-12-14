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

    #[Route('/E-Portfolio', name: 'app_E-Portfolio')]
    public function procedures(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'E-Portfolio',
            'age' => 19,
        ]);
    }

    #[Route('/CV', name: 'app_CV')]
    public function CV(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'controller_name' => 'CV',
            'age' => 19,
        ]);
    }

     #[Route('/more', name: 'app_more')]
    public function more(): Response
    {
        return $this->render('portail/more.html.twig', [
            'controller_name' => 'more',
            'age' => 19,
        ]);
    }

     #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('portail/apropos.html.twig', [
            'controller_name' => 'about',
            'age' => 19,
        ]);
    }


}
