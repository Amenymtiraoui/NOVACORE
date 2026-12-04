<?php

namespace App\Controller;

use App\Repository\ExpositionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Les expositions : les galeries permanentes et les expositions éphémères.
 */
class ExpositionController extends AbstractController
{
    #[Route('/expositions', name: 'app_expositions', methods: ['GET'])]
    public function index(ExpositionRepository $expositions): Response
    {
        return $this->render('exposition/index.html.twig', [
            'permanentes' => $expositions->findPermanentes(),
            'ephemeres' => $expositions->findEphemeres(),
        ]);
    }

    #[Route('/expositions/{slug}', name: 'app_exposition', methods: ['GET'])]
    public function show(string $slug, ExpositionRepository $expositions): Response
    {
        $exposition = $expositions->findOneWithOeuvres($slug);

        if (null === $exposition) {
            throw $this->createNotFoundException('Cette exposition n’existe pas.');
        }

        return $this->render('exposition/show.html.twig', [
            'exposition' => $exposition,
        ]);
    }
}
