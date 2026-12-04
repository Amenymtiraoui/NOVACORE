<?php

namespace App\Controller;

use App\Entity\Salle;
use App\Repository\OeuvreRepository;
use App\Repository\SalleRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Les salles du musée : le parcours en six étapes.
 *
 * - /salles          : la liste des six salles
 * - /salles/{slug}   : une salle et les œuvres qu'elle abrite
 */
class SalleController extends AbstractController
{
    public function __construct(
        private readonly SalleRepository $salleRepository,
        private readonly OeuvreRepository $oeuvreRepository,
    ) {
    }

    #[Route('/salles', name: 'app_salles', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('salle/index.html.twig', [
            'salles' => $this->salleRepository->findAllOrdered(),
            'totalOeuvres' => $this->oeuvreRepository->count([]),
        ]);
    }

    #[Route('/salles/{slug}', name: 'app_salle', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Salle $salle): Response
    {
        return $this->render('salle/show.html.twig', [
            'salle' => $salle,
            'oeuvres' => $this->oeuvreRepository->findBySalle($salle),
        ]);
    }
}
