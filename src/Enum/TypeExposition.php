<?php

namespace App\Enum;

/**
 * Une exposition est permanente (elle reste exposée) ou éphémère
 * (elle occupe la galerie entre deux dates).
 */
enum TypeExposition: string
{
    case Permanente = 'permanente';
    case Ephemere = 'ephemere';

    public function getLabel(): string
    {
        return match ($this) {
            self::Permanente => 'Permanente',
            self::Ephemere => 'Éphémère',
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
