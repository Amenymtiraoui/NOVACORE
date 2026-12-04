<?php

namespace App\Controller;

use App\Repository\OeuvreRepository;
use App\Repository\SalleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page d'accueil du musée.
 *
 * Elle porte le récit du voyage dans le temps (nous avons voyagé en 2046,
 * nous sommes revenus en 2026), les six salles du parcours et les œuvres
 * vedettes : un aperçu de ce qui reste à sauver.
 */
class HomeController extends AbstractController
{
    public function __construct(
        private readonly SalleRepository $salleRepository,
        private readonly OeuvreRepository $oeuvreRepository,
    ) {
    }

    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'salles'    => $this->salleRepository->findAllOrdered(),
            'vedettes'  => $this->oeuvreRepository->findVedettes(3),   // 3 au lieu de 6
            'souvenirs' => $this->oeuvreRepository->findImaginees(3),    // les trois premiers souvenirs de 2046
            'stats'     => [
                'oeuvres'   => $this->oeuvreRepository->count([]),
                'salles'    => $this->salleRepository->count([]),
                'reelles'   => $this->oeuvreRepository->countByFiltres(['imagine' => false]),
                'imaginees' => $this->oeuvreRepository->countByFiltres(['imagine' => true]),
            ],
        ]);
    }
}
