<?php

namespace App\Controller;

use App\Repository\OeuvreRepository;
use App\Repository\SalleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * La frise chronologique : de 2006 à 2046, année par année.
 *
 * La frise distingue toujours les faits réels (2006-2026, avec source) des
 * souvenirs de 2046 (2027-2046, marqués « Imaginé »). Un filtre par salle
 * permet de lire un seul parcours.
 */
class FriseController extends AbstractController
{
    private const PERIODE_DEBUT = 2006;
    private const PERIODE_FIN = 2046;

    #[Route('/frise', name: 'app_frise', methods: ['GET'])]
    public function index(Request $request, OeuvreRepository $oeuvres, SalleRepository $salles): Response
    {
        $salle = null;
        $slug = $request->query->get('salle');

        if (is_string($slug) && '' !== $slug) {
            $salle = $salles->findOneBySlug($slug);
        }

        $liste = $oeuvres->findFrise($salle);

        // Regroupement par année : la frise se lit année par année.
        $parAnnee = [];
        $reels = 0;
        $imagines = 0;

        foreach ($liste as $oeuvre) {
            $parAnnee[$oeuvre->getAnnee()][] = $oeuvre;

            if ($oeuvre->isImagine()) {
                ++$imagines;
            } else {
                ++$reels;
            }
        }

        ksort($parAnnee);

        return $this->render('frise/index.html.twig', [
            'salles' => $salles->findAllOrdered(),
            'salle' => $salle,
            'parAnnee' => $parAnnee,
            'total' => \count($liste),
            'reels' => $reels,
            'imagines' => $imagines,
            'annees' => \count($parAnnee),
            'periodeDebut' => self::PERIODE_DEBUT,
            'periodeFin' => self::PERIODE_FIN,
        ]);
    }
}
