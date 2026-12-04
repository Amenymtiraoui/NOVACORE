<?php

namespace App\Controller;

use App\Repository\OeuvreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * La collection insolite : les pièces que le musée expose pour une autre
 * raison que l'importance de leur découverte.
 */
class InsoliteController extends AbstractController
{
    #[Route('/insolite', name: 'app_insolite', methods: ['GET'])]
    public function index(OeuvreRepository $oeuvres): Response
    {
        return $this->render('insolite/index.html.twig', [
            'oeuvres' => $oeuvres->findInsolites(),
        ]);
    }
}
