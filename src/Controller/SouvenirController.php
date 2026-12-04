<?php

namespace App\Controller;

use App\Repository\OeuvreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * La page « Les souvenirs qui s'effacent ».
 *
 * Les dix-huit œuvres de 2027 à 2046 sont des fictions : elles sont voilées
 * tant que le visiteur ne les a pas restaurées. Chaque restauration passe par
 * une question de culture générale, ancrée sur un fait réel de la collection.
 *
 * La page est entièrement lisible sans JavaScript : les dix-huit œuvres sont
 * dans le document, et le compteur indique l'état. Le voile est un effet
 * visuel, jamais une disparition du contenu.
 */
class SouvenirController extends AbstractController
{
    #[Route('/souvenirs', name: 'app_souvenirs', methods: ['GET'])]
    public function index(OeuvreRepository $oeuvres): Response
    {
        /** @var list<array<string, mixed>> $quiz */
        $quiz = require $this->getParameter('kernel.project_dir').'/src/Data/souvenirs.php';

        $oeuvresFuture = $oeuvres->findImaginees();

        // Les œuvres futures, indexées par adresse : chaque question du quiz
        // indique le souvenir qu'elle restaure.
        $parSlug = [];
        foreach ($oeuvresFuture as $oeuvre) {
            $parSlug[$oeuvre->getSlug()] = $oeuvre;
        }

        // Toutes les œuvres de la collection, indexées par titre : une question
        // s'appuie sur un fait réel, et le visiteur doit pouvoir y aller.
        $parTitre = [];
        foreach ($oeuvres->findByFiltres() as $oeuvre) {
            $parTitre[$oeuvre->getTitre()] = $oeuvre;
        }

        $questions = [];
        foreach ($quiz as $question) {
            // `array_merge` et non `+` : la clé 'oeuvreReelle' du fichier de
            // données contient un titre, celle du contrôleur contient l'entité.
            $questions[] = array_merge($question, [
                'souvenirFuture' => $parSlug[$question['souvenir']] ?? null,
                'faitReel' => $parTitre[$question['oeuvreReelle']] ?? null,
            ]);
        }

        return $this->render('souvenirs/index.html.twig', [
            'questions' => $questions,
            'oeuvres' => $oeuvresFuture,
            'total' => count($oeuvresFuture),
        ]);
    }
}
