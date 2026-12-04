<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;
use App\Cli\Formatter\TableFormatter;
use App\Cli\Formatter\TextFormatter;

final class HelpRenderer
{
    public function __construct(
        private TextFormatter $textFormatter,
        private TableFormatter $tableFormatter,
    ) {
    }

    public function render(string $baseUrl, Ansi $ansi): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $fmt = new TextFormatter($ansi);
        $table = new TableFormatter($fmt);
        $w = TextFormatter::MAX_WIDTH;
        $lines = [];

        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = $ansi->center($ansi->color('MUSEUM TERMINAL - HELP', Ansi::BRIGHT_CYAN, Ansi::BOLD), $w);
        $lines[] = $ansi->center($ansi->color('Humanity Virtual Museum 2006-2046', Ansi::BRIGHT_MAGENTA), $w);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = '';
        foreach (explode("\n", $fmt->paragraph('Navigate the museum from your terminal. The same URL serves HTML to browsers and plain text to curl.', 2, $w)) as $l) {
            $lines[] = $ansi->color($l, Ansi::WHITE);
        }
        $lines[] = '';

        $lines[] = $fmt->section('COMMANDS');
        $rows = [
            ['GET', '/', 'Welcome screen with navigation'],
            ['GET', '/help', 'This help screen'],
            ['GET', '/exhibitions', 'Catalogue (filters: category, year)'],
            ['GET', '/exhibitions/{id}', 'Exhibition details'],
            ['GET', '/search?q=...', 'Search by keyword'],
            ['GET', '/favorites', 'Favorites (integration pending)'],
            ['POST', '/favorites', 'Save favorite (integration pending)'],
        ];
        $lines[] = $table->render(['Method', 'Route', 'Description'], $rows, $w);
        $lines[] = '';

        $lines[] = $fmt->section('EXAMPLES');
        $examples = [
            'curl.exe ' . $baseUrl . '/',
            'curl.exe ' . $baseUrl . '/exhibitions',
            'curl.exe "' . $baseUrl . '/exhibitions?category=Science"',
            'curl.exe "' . $baseUrl . '/exhibitions?year=2025"',
            'curl.exe ' . $baseUrl . '/exhibitions/1',
            'curl.exe "' . $baseUrl . '/search?q=space"',
            'curl.exe ' . $baseUrl . '/favorites',
        ];
        foreach ($examples as $ex) {
            $lines[] = '  ' . $ansi->color('>', Ansi::BRIGHT_MAGENTA) . ' ' . $ansi->color($ex, Ansi::WHITE);
        }
        $lines[] = '';

        $lines[] = $fmt->section('FORMATS & TIPS');
        $tips = [
            '?format=txt  - force plain text',
            '?format=html - force HTML',
            '?no_color=1  - disable ANSI colors',
            'curl gets text by default; browsers get HTML.',
        ];
        foreach ($tips as $t) {
            $lines[] = '  ' . $ansi->color('•', Ansi::BRIGHT_CYAN) . ' ' . $ansi->color($t, Ansi::WHITE);
        }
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
