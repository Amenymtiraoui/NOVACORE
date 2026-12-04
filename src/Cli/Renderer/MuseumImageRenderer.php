<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;

final class MuseumImageRenderer
{
    /** @var array<string, string[]> */
    private const ART = [
        'banner' => [
            '          .----------------------------------------.          ',
            '         /  .------------------------------------.  \         ',
            '        /  /|  HUMANITY  VIRTUAL  MUSEUM  HALL  | \  \        ',
            '       /  / |      .-----.    .-----.    .-.     |  \  \       ',
            '      /  /  |     / /===\ \  / /===\ \  ( o )    |   \  \      ',
            '     |  |   |    | |  o  | || |  *  | |  `-\'     |    |  |     ',
            '     |  |   |    | | /|\ | || | /|\ | |  /|\     |    |  |     ',
            '     |  |   |     \ \===/ /  \ \===/ /  / | \    |    |  |     ',
            '     |__|___|______\'-----\'____\'-----\'__/__|__\___|____|__|     ',
            '     [_____/=========================================\_____]     ',
            '        ||  2006  .  SCIENCE  .  CULTURE  .  2046  ||        ',
        ],
        'science' => [
            '      .----------.      ',
            '     /  .----.  / \     ',
            '    |  ( DNA  ) |  |    ',
            '    |   `----\'  |  |    ',
            '     \  <====>  \ /     ',
            '      `----------\'      ',
        ],
        'technology' => [
            '        /^\\        ',
            '       /| |\\       ',
            '      /_|_|_\\      ',
            '       /| |\        ',
            '      / | | \       ',
            '     *==***==*      ',
        ],
        'health' => [
            '      .-----.      ',
            '     / .---. \     ',
            '    |  | + |  |    ',
            '     \ \'---\' /     ',
            '      `-----\'      ',
            '        |||        ',
        ],
        'environment' => [
            '        /\\        ',
            '       /**\       ',
            '      /****\      ',
            '     /******\     ',
            '        ||        ',
            '       [__]       ',
        ],
        'culture' => [
            '     .--------.    ',
            '    /  .--.  /|    ',
            '   /  /  /  / |    ',
            '  |  |  |  |  |    ',
            '  |  `--\'  | /     ',
            '   `--------\'      ',
        ],
        'default' => [
            '      .------.     ',
            '     / .----. \    ',
            '    |  |    |  |   ',
            '     \ \'----\' /    ',
            '      `------\'     ',
        ],
    ];

    private Ansi $ansi;

    public function __construct(?Ansi $ansi = null)
    {
        $this->ansi = $ansi ?? new Ansi(false);
    }

    public function supportsColor(): bool
    {
        return $this->ansi->enabled();
    }

    /** @return string[] */
    public function banner(int $width = 80, ?Ansi $ansi = null): array
    {
        $ansi = $ansi ?? $this->ansi;
        $out = [];
        foreach (self::ART['banner'] as $line) {
            $line = $this->fit($line, $width);
            $out[] = $this->colorizeBanner($line, $ansi);
        }
        return $out;
    }

    /** @return string[] */
    public function forCategory(string $category, int $width = 24, ?Ansi $ansi = null): array
    {
        $ansi = $ansi ?? $this->ansi;
        $key = strtolower(trim($category));
        $art = self::ART[$key] ?? self::ART['default'];
        $palette = $this->paletteFor($key);
        $out = [];
        foreach ($art as $line) {
            $out[] = $ansi->color($this->fit($line, $width), $palette[0], Ansi::BOLD);
        }
        return $out;
    }

    /** @return string[] */
    public function compact(string $category, int $width = 18, ?Ansi $ansi = null): array
    {
        $ansi = $ansi ?? $this->ansi;
        $key = strtolower(trim($category));
        $palette = $this->paletteFor($key);
        $icons = [
            'science' => ['  [ DNA HELIX ]  ', '   <*======*>    ', '    GENOMICS     '],
            'technology' => ['   /\\  ROCKET   ', '  /||\\  AI/TECH  ', '  *==*  LAUNCH   '],
            'health' => ['    .-[+]-.      ', '    \'-----\'      ', '   HEALTH CARE   '],
            'environment' => ['     /\\  WIND    ', '    /__\\ SOLAR   ', '    ||   GREEN   '],
            'culture' => ['   [ARCHIVE]     ', '   [DIGITAL]     ', '   HERITAGE      '],
        ];
        $art = $icons[$key] ?? ['   [MUSEUM]      ', '   EXHIBIT       ', '   2006-2046     '];
        $out = [];
        foreach ($art as $line) {
            $out[] = $ansi->color($this->fit($line, $width), $palette[0]);
        }
        return $out;
    }

    private function colorizeBanner(string $line, Ansi $ansi): string
    {
        if (!$ansi->enabled()) {
            return $line;
        }
        $line = str_replace('HUMANITY  VIRTUAL  MUSEUM  HALL', $ansi->color('HUMANITY  VIRTUAL  MUSEUM  HALL', Ansi::BRIGHT_CYAN, Ansi::BOLD), $line);
        $line = preg_replace_callback('/[\/\\\\|_.\-\'`=\[\]\(\)*o]+/', fn ($m) => $ansi->color($m[0], Ansi::BRIGHT_BLUE), $line) ?? $line;
        $line = str_replace('2006', $ansi->color('2006', Ansi::BRIGHT_MAGENTA, Ansi::BOLD), $line);
        $line = str_replace('2046', $ansi->color('2046', Ansi::BRIGHT_MAGENTA, Ansi::BOLD), $line);
        $line = str_replace('SCIENCE', $ansi->color('SCIENCE', Ansi::BRIGHT_CYAN), $line);
        $line = str_replace('CULTURE', $ansi->color('CULTURE', Ansi::BRIGHT_CYAN), $line);
        return $line;
    }

    /** @return string[] */
    private function paletteFor(string $key): array
    {
        return match ($key) {
            'science' => [Ansi::BRIGHT_CYAN, Ansi::CYAN],
            'technology' => [Ansi::BRIGHT_BLUE, Ansi::BLUE],
            'health' => [Ansi::BRIGHT_MAGENTA, Ansi::MAGENTA],
            'environment' => [Ansi::GREEN, Ansi::CYAN],
            'culture' => [Ansi::BRIGHT_MAGENTA, Ansi::BRIGHT_BLUE],
            default => [Ansi::BRIGHT_CYAN, Ansi::BRIGHT_BLUE],
        };
    }

    private function fit(string $line, int $width): string
    {
        $len = function_exists('mb_strwidth') ? mb_strwidth($line, 'UTF-8') : strlen($line);
        if ($len > $width) {
            return function_exists('mb_substr') ? mb_substr($line, 0, $width, 'UTF-8') : substr($line, 0, $width);
        }
        if ($len < $width) {
            $pad = $width - $len;
            $left = (int) floor($pad / 2);
            return str_repeat(' ', $left) . $line . str_repeat(' ', $pad - $left);
        }
        return $line;
    }
}
