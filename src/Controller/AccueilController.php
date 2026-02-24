<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    #[Route('/accueil1', name: 'app_accueil1')]
    public function index(): Response
    {
        
    $rep =  $this->render('accueil/index.html.twig', [
            'x' => 'DSI2.2',
        ]);
    
    return $rep;
    }
    #[Route('/accueil2', name: 'app_accueil2')]
    public function index2(): Response
    {
        return $this->render('accueil/index.html.twig', [
            'controller_name' => 'AccueilController2',
        ]);
    }
}
