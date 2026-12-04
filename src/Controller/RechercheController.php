<?php

namespace App\Controller;

use App\Enum\OrigineOeuvre;
use App\Enum\TypeOeuvre;
use App\Repository\OeuvreRepository;
use App\Repository\SalleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * La recherche dans la collection.
 *
 * Les filtres sont des paramètres d'URL : une recherche se partage, se met en
 * favori et se grave dans l'adresse. Les valeurs inconnues sont ignorées
 * plutôt que rejetées, pour qu'un lien forgé ne puisse pas faire planter la
 * page.
 */
class RechercheController extends AbstractController
{
    private const PAR_PAGE = 12;

    #[Route('/recherche', name: 'app_recherche', methods: ['GET'])]
    public function index(Request $request, OeuvreRepository $oeuvres, SalleRepository $salles): Response
    {
        $q = trim((string) $request->query->get('q', ''));
        $slugSalle = trim((string) $request->query->get('salle', ''));
        $type = trim((string) $request->query->get('type', ''));
        $origine = trim((string) $request->query->get('origine', ''));
        $anneeMin = $this->entier($request->query->get('anneeMin'));
        $anneeMax = $this->entier($request->query->get('anneeMax'));
        $insolite = $this->booleen($request->query->get('insolite'));

        $salle = '' !== $slugSalle ? $salles->findOneBySlug($slugSalle) : null;

        $filtres = [];
        if ('' !== $q) {
            $filtres['q'] = $q;
        }
        if (null !== $salle) {
            $filtres['salle'] = $salle;
        }
        if (\in_array($type, array_values(TypeOeuvre::getChoices()), true)) {
            $filtres['type'] = $type;
        }
        if (\in_array($origine, array_values(OrigineOeuvre::getChoices()), true)) {
            $filtres['origine'] = $origine;
        }
        if (null !== $anneeMin) {
            $filtres['anneeMin'] = $anneeMin;
        }
        if (null !== $anneeMax) {
            $filtres['anneeMax'] = $anneeMax;
        }
        if (null !== $insolite) {
            $filtres['insolite'] = $insolite;
        }

        $total = $oeuvres->countByFiltres($filtres);
        $nombrePages = max(1, (int) ceil($total / self::PAR_PAGE));
        $page = min(max(1, (int) $request->query->get('page', 1)), $nombrePages);

        $resultats = $oeuvres->findByFiltres(
            $filtres,
            self::PAR_PAGE,
            ($page - 1) * self::PAR_PAGE
        );

        // La chaîne de requête conservée, pour que la pagination garde les filtres.
        $parametres = array_filter(
            [
                'q' => $q,
                'salle' => $salle?->getSlug() ?? '',
                'type' => $type,
                'origine' => $origine,
                'anneeMin' => $anneeMin,
                'anneeMax' => $anneeMax,
                'insolite' => null !== $insolite ? ($insolite ? '1' : '0') : '',
            ],
            static fn (mixed $valeur): bool => null !== $valeur && '' !== $valeur
        );

        return $this->render('recherche/index.html.twig', [
            'resultats' => $resultats,
            'total' => $total,
            'page' => $page,
            'nombrePages' => $nombrePages,
            'parPage' => self::PAR_PAGE,
            'queryString' => http_build_query($parametres),
            'salles' => $salles->findAllOrdered(),
            'types' => TypeOeuvre::getChoices(),
            'origines' => OrigineOeuvre::getChoices(),
            'filtres' => [
                'q' => $q,
                'salle' => $salle?->getSlug() ?? '',
                'type' => $type,
                'origine' => $origine,
                'anneeMin' => $anneeMin,
                'anneeMax' => $anneeMax,
                'insolite' => $insolite,
            ],
            'aDesFiltres' => [] !== array_filter($filtres, static fn ($valeur): bool => null !== $valeur && '' !== $valeur),
        ]);
    }

    /** Un entier valide, ou null. */
    private function entier(mixed $valeur): ?int
    {
        if (!is_scalar($valeur)) {
            return null;
        }

        $texte = trim((string) $valeur);

        return '' !== $texte && is_numeric($texte) ? (int) $texte : null;
    }

    /** Un booléen à trois états : vrai, faux, ou non renseigné. */
    private function booleen(mixed $valeur): ?bool
    {
        if (!is_scalar($valeur)) {
            return null;
        }

        return match (trim((string) $valeur)) {
            '1', 'true', 'oui', 'on' => true,
            '0', 'false', 'non', 'off' => false,
            default => null,
        };
    }
}
