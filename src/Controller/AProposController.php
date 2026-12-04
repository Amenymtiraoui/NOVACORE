<?php

namespace App\Controller;

use App\Enum\TypeExposition;
use App\Enum\TypeOeuvre;
use App\Repository\ExpositionRepository;
use App\Repository\OeuvreRepository;
use App\Repository\SalleRepository;
use App\Repository\TemoignageRepository;
use App\Repository\VisiteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * La page « À propos » : ce qu'est le musée, d'où viennent les œuvres,
 * comment les lire, et ce qui reste à vérifier.
 */
class AProposController extends AbstractController
{
    /**
     * Les références bibliographiques les plus solides du musée.
     *
     * Elles sont citées telles qu'elles figurent dans les fiches d'œuvres :
     * le musée ne revendique aucune source qu'il n'a pas relue.
     *
     * @var list<array{oeuvre: string, reference: string}>
     */
    private const REFERENCES = [
        [
            'oeuvre' => 'CRISPR-Cas9',
            'reference' => 'Jinek et al., Science 337(6096), 2012 — doi:10.1126/science.1225829',
        ],
        [
            'oeuvre' => 'AlphaFold',
            'reference' => 'Jumper et al., Nature 596, 583-589, 2021 — doi:10.1038/s41586-021-03819-2',
        ],
        [
            'oeuvre' => 'AlphaGo',
            'reference' => 'Silver et al., Nature 529, 484-489, 2016 — doi:10.1038/nature16961',
        ],
        [
            'oeuvre' => 'Le boson de Higgs',
            'reference' => 'Aad et al., Physics Letters B 716, 55-61, 2012 — doi:10.1016/j.physletb.2012.08.020',
        ],
        [
            'oeuvre' => 'L’ombre de M87',
            'reference' => 'EHT Collaboration, ApJL 875, L4, 2019 — doi:10.3847/2041-8213/ab0ec7',
        ],
        [
            'oeuvre' => 'Les vaccins à ARN messager',
            'reference' => 'Pardi et al., Nature Reviews Drug Discovery 20, 585-599, 2021 — doi:10.1038/s41573-021-00305-6',
        ],
    ];

    /**
     * Les fiches qui demandent encore une relecture humaine.
     *
     * Le musée les affiche : c'est une œuvre pédagogique, on n'y cache pas ce
     * qui reste à vérifier.
     *
     * @var list<array{oeuvre: string, point: string}>
     */
    private const A_VERIFIER = [
        [
            'oeuvre' => 'Big Bell (2015)',
            'point' => 'La référence citée décrit le 6dF Galaxy Survey ; le rattachement exact de la sonnerie au projet de science citoyenne mérite une relecture.',
        ],
        [
            'oeuvre' => 'Gemasolar (2011)',
            'point' => 'Année de mise en service et lieu exact (Sanlúcar la Grande, Séville) à confirmer.',
        ],
        [
            'oeuvre' => 'La loi APER (2023)',
            'point' => 'Loi n° 2023-221, promulguée le 20 mars 2023 : reprendre la formulation exacte du résumé.',
        ],
        [
            'oeuvre' => 'La loi AGEC (2020)',
            'point' => 'Loi n° 2020-138 du 10 février 2020 : confirmer la date de promulgation.',
        ],
        [
            'oeuvre' => 'L’Accord de Paris (2015)',
            'point' => 'Adopté le 12 décembre 2015, entré en vigueur le 4 novembre 2016 : à reprendre dans la chronologie.',
        ],
        [
            'oeuvre' => 'Le Pacte de Versailles (2019)',
            'point' => 'Remis le 20 novembre 2019 par l’INES : vérifier le jour exact.',
        ],
        [
            'oeuvre' => 'GPT-3 (2020)',
            'point' => 'La publication NeurIPS 2020 est postérieure à la mise à disposition de l’API en juin 2020 : clarifier l’ordre dans le texte.',
        ],
        [
            'oeuvre' => 'Einstein@Home (2015)',
            'point' => 'L’article de 2016 est postérieur à l’année retenue pour l’œuvre : vérifier le rattachement chronologique.',
        ],
    ];

    #[Route('/a-propos', name: 'app_a_propos', methods: ['GET'])]
    public function index(
        OeuvreRepository $oeuvres,
        SalleRepository $salles,
        ExpositionRepository $expositions,
        VisiteRepository $visites,
        TemoignageRepository $temoignages
    ): Response {
        $liste = $oeuvres->findByFiltres();

        $reels = 0;
        $imagines = 0;
        $insolites = 0;

        foreach ($liste as $oeuvre) {
            if ($oeuvre->isImagine()) {
                ++$imagines;
            } else {
                ++$reels;
            }

            if ($oeuvre->isInsolite()) {
                ++$insolites;
            }
        }

        return $this->render('a-propos/index.html.twig', [
            'salles' => $salles->findAllOrdered(),
            'totalOeuvres' => \count($liste),
            'reels' => $reels,
            'imagines' => $imagines,
            'insolites' => $insolites,
            'nombreExpositions' => $expositions->count([]),
            'nombreVisites' => $visites->count([]),
            'nombreTemoignages' => $temoignages->countValides(),
            'references' => self::REFERENCES,
            'aVerifier' => self::A_VERIFIER,
            'typesOeuvre' => TypeOeuvre::getChoices(),
            'typesExposition' => TypeExposition::getChoices(),
        ]);
    }
}
