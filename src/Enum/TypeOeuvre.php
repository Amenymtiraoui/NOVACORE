<?php

namespace App\Enum;

/**
 * La nature d'une œuvre exposée au musée.
 *
 * Chaque valeur est stockée en base sous forme de chaîne lisible
 * (Doctrine utilise la valeur "value" de l'énumération).
 */
enum TypeOeuvre: string
{
    case Invention = 'invention';
    case Decouverte = 'decouverte';
    case Innovation = 'innovation';
    case AventureHumaine = 'aventure humaine';

    public function getLabel(): string
    {
        return match ($this) {
            self::Invention => 'Invention',
            self::Decouverte => 'Découverte',
            self::Innovation => 'Innovation',
            self::AventureHumaine => 'Aventure humaine',
        };
    }

    /** @return array<string, string> libellé => valeur, pour les formulaires et EasyAdmin */
    public static function getChoices(): array
    {
        $choices = [];
        foreach (self::cases() as $case) {
            $choices[$case->getLabel()] = $case->value;
        }

        return $choices;
    }
}
