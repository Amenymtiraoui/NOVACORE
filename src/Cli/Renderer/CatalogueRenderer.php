<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;
use App\Cli\Formatter\TableFormatter;
use App\Cli\Formatter\TextFormatter;

final class CatalogueRenderer
{
    public function __construct(
        private TextFormatter $textFormatter,
        private TableFormatter $tableFormatter,
        private MuseumImageRenderer $imageRenderer,
    ) {
    }

    /**
     * @param array<int,array{id:int,title:string,category:string,period:string,shortDescription:string}> $exhibitions
     */
    public function render(array $exhibitions, ?string $category, ?string $year, string $baseUrl, Ansi $ansi): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $fmt = new TextFormatter($ansi);
        $table = new TableFormatter($fmt);
        $img = new MuseumImageRenderer($ansi);
        $w = TextFormatter::MAX_WIDTH;
        $lines = [];

        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = $ansi->center($ansi->color('EXHIBITION CATALOGUE', Ansi::BRIGHT_CYAN, Ansi::BOLD), $w);
        $lines[] = $ansi->center($ansi->color('Humanity Virtual Museum 2006-2046', Ansi::BRIGHT_MAGENTA), $w);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = '';

        $filters = [];
        if ($category !== null && $category !== '') { $filters[] = 'category=' . $category; }
        if ($year !== null && $year !== '') { $filters[] = 'year=' . $year; }
        if ($filters !== []) {
            $lines[] = '  ' . $ansi->color('Filters: ', Ansi::CYAN, Ansi::BOLD) . $ansi->color(implode(', ', $filters), Ansi::WHITE);
            $lines[] = '';
        }

        $lines[] = '  ' . $ansi->color('Exhibitions found: ', Ansi::CYAN, Ansi::BOLD)
            . $ansi->color((string) count($exhibitions), Ansi::BRIGHT_MAGENTA, Ansi::BOLD);
        $lines[] = '';

        if ($exhibitions === []) {
            $lines[] = $ansi->color('  No exhibitions match your filters.', Ansi::YELLOW);
            $lines[] = '';
            $lines[] = '  ' . $ansi->color('Try:', Ansi::CYAN) . ' ' . $ansi->color('curl.exe ' . $baseUrl . '/exhibitions', Ansi::WHITE);
            $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
            return implode("\n", $lines) . "\n";
        }

        $headers = ['ID', 'Title', 'Category', 'Period'];
        $rows = [];
        foreach ($exhibitions as $e) {
            $rows[] = [(string) $e['id'], $e['title'], $e['category'], $e['period']];
        }
        $lines[] = $table->render($headers, $rows, $w);
        $lines[] = '';
        $lines[] = $fmt->section('EXHIBITION PREVIEWS');

        foreach ($exhibitions as $e) {
            $lines[] = '';
            $lines[] = '  ' . $ansi->color('[' . $e['id'] . ']', Ansi::BRIGHT_MAGENTA, Ansi::BOLD)
                . ' ' . $ansi->color($e['title'], Ansi::BRIGHT_CYAN, Ansi::BOLD);
            $lines[] = '  ' . $ansi->color($e['category'] . ' | ' . $e['period'], Ansi::GRAY);
            foreach ($img->compact($e['category'], 20) as $art) {
                $lines[] = '  ' . $art;
            }
            foreach (explode("\n", $fmt->paragraph($e['shortDescription'], 2, $w)) as $dl) {
                $lines[] = $ansi->color($dl, Ansi::WHITE);
            }
            $lines[] = '  ' . $ansi->color('-> curl.exe ' . $baseUrl . '/exhibitions/' . $e['id'], Ansi::GREEN);
        }

        $lines[] = '';
        $lines[] = $fmt->section('NAVIGATION');
        $lines[] = '  ' . $ansi->color('Filter:', Ansi::CYAN) . ' curl.exe "' . $baseUrl . '/exhibitions?category=Science"';
        $lines[] = '  ' . $ansi->color('Search:', Ansi::CYAN) . ' curl.exe "' . $baseUrl . '/search?q=space"';
        $lines[] = '  ' . $ansi->color('Home:', Ansi::CYAN) . '   curl.exe ' . $baseUrl . '/';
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
