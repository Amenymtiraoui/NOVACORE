<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;
use App\Cli\Formatter\TextFormatter;

final class HomeRenderer
{
    private const NAME = 'HUMANITY VIRTUAL MUSEUM';
    private const PERIOD = '2006 - 2046';
    private const DESCRIPTION = [
        'Explore the achievements that shaped humanity across two decades.',
        'Discover scientific, cultural, and technological milestones worldwide.',
        'Navigate a futuristic digital museum directly from your terminal.',
    ];

    public function __construct(
        private TextFormatter $textFormatter,
        private MuseumImageRenderer $imageRenderer,
    ) {
    }

    public function render(string $baseUrl, int $exhibitionCount, Ansi $ansi): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $fmt = new TextFormatter($ansi);
        $img = new MuseumImageRenderer($ansi);
        $w = TextFormatter::MAX_WIDTH;
        $lines = [];

        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        foreach ($img->banner($w) as $line) {
            $lines[] = $line;
        }
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = $ansi->center($ansi->color(self::NAME, Ansi::BRIGHT_CYAN, Ansi::BOLD), $w);
        $lines[] = $ansi->center($ansi->color(self::PERIOD, Ansi::BRIGHT_MAGENTA, Ansi::BOLD), $w);
        $lines[] = $ansi->color(str_repeat('─', $w), Ansi::BRIGHT_BLUE);
        $lines[] = '';

        foreach (self::DESCRIPTION as $d) {
            foreach (explode("\n", $fmt->paragraph($d, 2)) as $line) {
                $lines[] = $ansi->color($line, Ansi::WHITE);
            }
        }
        $lines[] = '';
        $lines[] = '  ' . $ansi->color('EXHIBITIONS ON DISPLAY: ', Ansi::CYAN, Ansi::BOLD)
            . $ansi->color((string) $exhibitionCount, Ansi::BRIGHT_MAGENTA, Ansi::BOLD);
        $lines[] = '';

        $lines[] = $fmt->section('MAIN NAVIGATION');
        $nav = [
            ['1', '/exhibitions', 'Browse the full exhibition catalogue'],
            ['2', '/exhibitions/{id}', 'Open a detailed exhibition view'],
            ['3', '/search?q=keyword', 'Search discoveries, events, achievements'],
            ['4', '/favorites', 'View saved favorites (integration pending)'],
            ['5', '/help', 'Show all commands and usage help'],
        ];
        foreach ($nav as [$n, $route, $desc]) {
            $num = $ansi->color('  [' . $n . ']', Ansi::BRIGHT_MAGENTA, Ansi::BOLD);
            $r = $ansi->color(str_pad($route, 22), Ansi::BRIGHT_CYAN);
            $lines[] = $num . ' ' . $r . $ansi->color($desc, Ansi::GRAY);
        }
        $lines[] = '';

        $lines[] = $fmt->section('QUICK START');
        $examples = [
            'curl.exe ' . $baseUrl . '/',
            'curl.exe ' . $baseUrl . '/exhibitions',
            'curl.exe ' . $baseUrl . '/exhibitions/1',
            'curl.exe "' . $baseUrl . '/search?q=space"',
            'curl.exe ' . $baseUrl . '/help',
        ];
        foreach ($examples as $i => $ex) {
            $lines[] = '  ' . $ansi->color('>', Ansi::BRIGHT_MAGENTA) . ' ' . $ansi->color($ex, Ansi::WHITE);
        }
        $lines[] = '';
        $lines[] = $ansi->color('  Tip: add ?format=txt or ?format=html to force output format.', Ansi::GRAY);
        $lines[] = $ansi->color('  Tip: add ?no_color=1 for plain text fallback.', Ansi::GRAY);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);

        return $this->finalize($lines, $ansi);
    }

    private function finalize(array $lines, Ansi $ansi): string
    {
        $out = [];
        foreach ($lines as $line) {
            $plainLen = $ansi->visibleLength($line);
            if ($plainLen > TextFormatter::MAX_WIDTH) {
                $line = $ansi->truncate($line, TextFormatter::MAX_WIDTH);
            }
            $out[] = $line;
        }

        return implode("\n", $out) . "\n";
    }
}
