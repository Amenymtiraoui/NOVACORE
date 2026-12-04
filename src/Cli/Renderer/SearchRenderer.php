<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;
use App\Cli\Formatter\TableFormatter;
use App\Cli\Formatter\TextFormatter;

final class SearchRenderer
{
    public function __construct(
        private TextFormatter $textFormatter,
        private TableFormatter $tableFormatter,
    ) {
    }

    /**
     * @param array<int,array{id:int,title:string,category:string,period:string,shortDescription:string}> $results
     */
    public function render(string $query, array $results, string $baseUrl, Ansi $ansi): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $fmt = new TextFormatter($ansi);
        $table = new TableFormatter($fmt);
        $w = TextFormatter::MAX_WIDTH;
        $lines = [];

        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = $ansi->center($ansi->color('SEARCH THE MUSEUM', Ansi::BRIGHT_CYAN, Ansi::BOLD), $w);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = '';
        $lines[] = '  ' . $ansi->color('Query: ', Ansi::CYAN, Ansi::BOLD) . $ansi->color($query === '' ? '(empty)' : $query, Ansi::BRIGHT_MAGENTA);
        $lines[] = '';

        if ($query === '') {
            $lines[] = $ansi->color('  Please provide a search keyword.', Ansi::YELLOW, Ansi::BOLD);
            $lines[] = '';
            $lines[] = '  ' . $ansi->color('Example:', Ansi::CYAN);
            $lines[] = '  ' . $ansi->color('curl.exe "' . $baseUrl . '/search?q=space"', Ansi::WHITE);
            $lines[] = '  ' . $ansi->color('curl.exe "' . $baseUrl . '/search?q=AI"', Ansi::WHITE);
            $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
            return $this->cap($lines, $ansi);
        }

        $lines[] = '  ' . $ansi->color('Results: ', Ansi::CYAN, Ansi::BOLD) . $ansi->color((string) count($results), Ansi::BRIGHT_MAGENTA, Ansi::BOLD);
        $lines[] = '';

        if ($results === []) {
            $lines[] = $ansi->color('  No results found for "' . $query . '".', Ansi::YELLOW);
            $lines[] = '';
            $lines[] = '  ' . $ansi->color('Try:', Ansi::CYAN) . ' curl.exe ' . $baseUrl . '/exhibitions';
            $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
            return $this->cap($lines, $ansi);
        }

        $rows = [];
        foreach ($results as $r) {
            $rows[] = [(string) $r['id'], $r['title'], $r['category'], $r['period']];
        }
        $lines[] = $table->render(['ID', 'Title', 'Category', 'Period'], $rows, $w);
        $lines[] = '';
        foreach ($results as $r) {
            $lines[] = '  ' . $ansi->color('[' . $r['id'] . ']', Ansi::BRIGHT_MAGENTA, Ansi::BOLD) . ' ' . $ansi->color($r['shortDescription'], Ansi::WHITE);
            $lines[] = '      ' . $ansi->color('curl.exe ' . $baseUrl . '/exhibitions/' . $r['id'], Ansi::GREEN);
        }
        $lines[] = '';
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
