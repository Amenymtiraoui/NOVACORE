<?php

namespace App\Controller;

use App\Repository\VisiteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Les visites guidées : des parcours ordonnés à travers la collection.
 */
class VisiteController extends AbstractController
{
    #[Route('/visites', name: 'app_visites', methods: ['GET'])]
    public function index(VisiteRepository $visites): Response
    {
        return $this->render('visite/index.html.twig', [
            'visites' => $visites->findAllOrdered(),
        ]);
    }

    #[Route('/visites/{slug}', name: 'app_visite', methods: ['GET'])]
    public function show(string $slug, VisiteRepository $visites): Response
    {
        $visite = $visites->findOneWithEtapes($slug);

        if (null === $visite) {
            throw $this->createNotFoundException('Cette visite guidée n’existe pas.');
        }

        return $this->render('visite/show.html.twig', [
            'visite' => $visite,
        ]);
    }
}
