<?php

namespace App\Enum;

/**
 * L'origine humaine d'une réussite.
 *
 * Le musée distingue celles qui viennent d'un travail solitaire et savant,
 * celles d'un inventeur, celles d'un collectif passionné, celles d'une équipe
 * engagée, et celles d'un hasard heureux.
 */
enum OrigineOeuvre: string
{
    case Savant = 'savant';
    case Inventeur = 'inventeur';
    case Collectif = 'collectif';
    case Equipe = 'equipe';
    case Hasard = 'hasard';

    public function getLabel(): string
    {
        return match ($this) {
            self::Savant => 'Savant',
            self::Inventeur => 'Inventeur',
            self::Collectif => 'Collectif',
            self::Equipe => 'Équipe',
            self::Hasard => 'Hasard heureux',
        };
    }

    /** @return array<string, string> */
    public static function getChoices(): array
    {
        $choices = [];
        foreach (self::cases() as $case) {
            $choices[$case->getLabel()] = $case->value;
        }

        return $choices;
    }
}
