<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Les dates du musée, en français.
 *
 * Le filtre `date` de Twig s'appuie sur le formatage natif de PHP, qui ne
 * connaît qu'un seul nom de mois : l'anglais. Ce filtre écrit les mois en
 * français, sans dépendance supplémentaire.
 *
 *     {{ date|date_fr }}          ->  1er décembre 2026
 *     {{ date|date_fr('court') }} ->  01/12/2026
 *     {{ date|date_fr('mois') }}  ->  décembre 2026
 */
class DateFrExtension extends AbstractExtension
{
    /** @var array<int, string> */
    private const MOIS = [
        1 => 'janvier',
        2 => 'février',
        3 => 'mars',
        4 => 'avril',
        5 => 'mai',
        6 => 'juin',
        7 => 'juillet',
        8 => 'août',
        9 => 'septembre',
        10 => 'octobre',
        11 => 'novembre',
        12 => 'décembre',
    ];

    public function getFilters(): array
    {
        return [
            new TwigFilter('date_fr', [$this, 'dateFr']),
        ];
    }

    /**
     * @param \DateTimeInterface|null $date   la date à écrire
     * @param string                  $format « long » (par défaut), « court » ou « mois »
     */
    public function dateFr(?\DateTimeInterface $date, string $format = 'long'): string
    {
        if (null === $date) {
            return '';
        }

        $jour = (int) $date->format('j');
        $mois = self::MOIS[(int) $date->format('n')];
        $annee = $date->format('Y');

        return match ($format) {
            'court' => $date->format('d/m/Y'),
            'mois' => $mois.' '.$annee,
            default => $jour.$this->ordinal($jour).' '.$mois.' '.$annee,
        };
    }

    /** Le premier jour du mois se dit « 1er ». */
    private function ordinal(int $jour): string
    {
        return 1 === $jour ? 'er' : '';
    }
}
