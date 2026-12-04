<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;
use App\Cli\Formatter\TableFormatter;
use App\Cli\Formatter\TextFormatter;

final class FavoritesRenderer
{
    public function __construct(
        private TextFormatter $textFormatter,
        private TableFormatter $tableFormatter,
    ) {
    }

    public function renderUnavailable(string $baseUrl, Ansi $ansi): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $fmt = new TextFormatter($ansi);
        $w = TextFormatter::MAX_WIDTH;
        $lines = [];

        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = $ansi->center($ansi->color('FAVORITES - INTEGRATION PENDING', Ansi::BRIGHT_CYAN, Ansi::BOLD), $w);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = '';
        foreach (explode("\n", $fmt->paragraph('Favorites are a shared persistent action. This CLI does not create an independent database. The feature will be connected when the main museum API contract is provided.', 2, $w)) as $l) {
            $lines[] = $ansi->color($l, Ansi::YELLOW);
        }
        $lines[] = '';
        $lines[] = $fmt->section('WHAT IS NEEDED');
        foreach ([
            'Shared POST /favorites API contract (body, auth/session, response).',
            'Shared GET /favorites contract for the same visitor identity.',
            'Agreed visitor identity/session mechanism.',
        ] as $item) {
            foreach (explode("\n", $fmt->paragraph('◆ ' . $item, 2, $w)) as $l) {
                $lines[] = $ansi->color($l, Ansi::WHITE);
            }
        }
        $lines[] = '';
        $lines[] = $fmt->section('AVAILABLE NOW');
        $lines[] = '  ' . $ansi->color('>', Ansi::BRIGHT_MAGENTA) . ' ' . $ansi->color('curl.exe ' . $baseUrl . '/exhibitions', Ansi::GREEN);
        $lines[] = '  ' . $ansi->color('>', Ansi::BRIGHT_MAGENTA) . ' ' . $ansi->color('curl.exe ' . $baseUrl . '/search?q=space', Ansi::GREEN);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);

        return $this->cap($lines, $ansi);
    }

    private function cap(array $lines, Ansi $ansi): string
    {
        $out = [];
        foreach ($lines as $l) {
            $out[] = $ansi->visibleLength($l) > TextFormatter::MAX_WIDTH ? $ansi->truncate($l, TextFormatter::MAX_WIDTH) : $l;
        }
        return implode("\n", $out) . "\n";
    }
}
