<?php

namespace App\Controller;

use App\Entity\Oeuvre;
use App\Repository\OeuvreRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * La fiche d'une œuvre.
 *
 * Elle présente l'histoire de la réussite, sa source (pour les faits réels),
 * les œuvres liées de la même salle et la section « Et vous ? » qui propose
 * une action concrète pour construire l'avenir que l'on nous a décrit.
 */
class OeuvreController extends AbstractController
{
    public function __construct(
        private readonly OeuvreRepository $oeuvreRepository,
    ) {
    }

    #[Route('/oeuvres/{slug}', name: 'app_oeuvre', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Oeuvre $oeuvre): Response
    {
        return $this->render('oeuvre/show.html.twig', [
            'oeuvre' => $oeuvre,
            'liees' => $this->oeuvreRepository->findLiees($oeuvre->getSalle(), $oeuvre, 4),
            'expositions' => $oeuvre->getExpositions(),
        ]);
    }
}
