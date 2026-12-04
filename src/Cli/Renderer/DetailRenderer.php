<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;
use App\Cli\Formatter\TextFormatter;

final class DetailRenderer
{
    public function __construct(
        private TextFormatter $textFormatter,
        private MuseumImageRenderer $imageRenderer,
    ) {
    }

    /**
     * @param array{id:int,title:string,category:string,period:string,shortDescription:string,description:string,achievements:string[],events:string[]} $exhibition
     */
    public function render(array $exhibition, string $baseUrl, Ansi $ansi): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $fmt = new TextFormatter($ansi);
        $img = new MuseumImageRenderer($ansi);
        $w = TextFormatter::MAX_WIDTH;
        $lines = [];

        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        foreach ($img->forCategory($exhibition['category'], 60) as $art) {
            $lines[] = $ansi->center($art, $w);
        }
        $lines[] = $ansi->color(str_repeat('─', $w), Ansi::BRIGHT_BLUE);
        $lines[] = $ansi->center($ansi->color(mb_strtoupper($exhibition['title']), Ansi::BRIGHT_CYAN, Ansi::BOLD), $w);
        $lines[] = $ansi->center($ansi->color($exhibition['category'] . '  •  ' . $exhibition['period'], Ansi::BRIGHT_MAGENTA), $w);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = '';

        foreach ($fmt->kv('ID', (string) $exhibition['id']) as $l) { $lines[] = $l; }
        foreach ($fmt->kv('Category', $exhibition['category']) as $l) { $lines[] = $l; }
        foreach ($fmt->kv('Period', $exhibition['period']) as $l) { $lines[] = $l; }
        $lines[] = '';

        $lines[] = $fmt->section('DESCRIPTION');
        foreach (explode("\n", $fmt->paragraph($exhibition['description'], 2, $w)) as $l) {
            $lines[] = $ansi->color($l, Ansi::WHITE);
        }
        $lines[] = '';

        $lines[] = $fmt->section('MAIN ACHIEVEMENTS');
        foreach ($exhibition['achievements'] as $i => $a) {
            $prefix = $ansi->color('  [' . ($i + 1) . '] ', Ansi::BRIGHT_MAGENTA, Ansi::BOLD);
            $wrapped = explode("\n", wordwrap($a, $w - 8, "\n", true));
            foreach ($wrapped as $wi => $wl) {
                $lines[] = $wi === 0 ? $prefix . $ansi->color($wl, Ansi::WHITE) : '      ' . $ansi->color($wl, Ansi::WHITE);
            }
        }
        $lines[] = '';

        $lines[] = $fmt->section('RELATED EVENTS / DISCOVERIES');
        foreach ($exhibition['events'] as $e) {
            foreach (explode("\n", $fmt->paragraph('◆ ' . $e, 2, $w)) as $l) {
                $lines[] = $ansi->color($l, Ansi::WHITE);
            }
        }
        $lines[] = '';

        $lines[] = $fmt->section('NAVIGATION');
        $nav = [
            'curl.exe ' . $baseUrl . '/exhibitions',
            'curl.exe ' . $baseUrl . '/exhibitions/' . $exhibition['id'],
            'curl.exe "' . $baseUrl . '/search?q=' . rawurlencode($exhibition['category']) . '"',
            'curl.exe ' . $baseUrl . '/',
        ];
        foreach ($nav as $n) {
            $lines[] = '  ' . $ansi->color('>', Ansi::BRIGHT_MAGENTA) . ' ' . $ansi->color($n, Ansi::GREEN);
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
