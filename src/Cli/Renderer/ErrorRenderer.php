<?php

namespace App\Cli\Renderer;

use App\Cli\Formatter\Ansi;
use App\Cli\Formatter\TextFormatter;

final class ErrorRenderer
{
    public function __construct(private TextFormatter $textFormatter)
    {
    }

    /**
     * @param string[] $details
     */
    public function render(int $status, string $title, string $message, array $details = [], ?Ansi $ansi = null): string
    {
        $ansi = $ansi ?? new Ansi(false);
        $fmt = new TextFormatter($ansi);
        $w = TextFormatter::MAX_WIDTH;
        $lines = [];
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = $ansi->center($ansi->color('ERROR ' . $status, Ansi::RED, Ansi::BOLD), $w);
        $lines[] = $ansi->center($ansi->color($title, Ansi::BRIGHT_MAGENTA, Ansi::BOLD), $w);
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);
        $lines[] = '';
        foreach (explode("\n", $fmt->paragraph($message, 2, $w)) as $l) {
            $lines[] = $ansi->color($l, Ansi::WHITE);
        }
        if ($details !== []) {
            $lines[] = '';
            $lines[] = $fmt->section('DETAILS');
            foreach ($details as $detail) {
                foreach (explode("\n", $fmt->paragraph('◆ ' . $detail, 2, $w)) as $l) {
                    $lines[] = $ansi->color($l, Ansi::GRAY);
                }
            }
        }
        $lines[] = '';
        $lines[] = $fmt->section('TRY');
        foreach ([
            'curl.exe http://127.0.0.1:8000/',
            'curl.exe http://127.0.0.1:8000/exhibitions',
            'curl.exe http://127.0.0.1:8000/help',
        ] as $cmd) {
            $lines[] = '  ' . $ansi->color('>', Ansi::BRIGHT_MAGENTA) . ' ' . $ansi->color($cmd, Ansi::GREEN);
        }
        $lines[] = $ansi->color(str_repeat('═', $w), Ansi::BRIGHT_BLUE);

        $out = [];
        foreach ($lines as $l) {
            $out[] = $ansi->visibleLength($l) > $w ? $ansi->truncate($l, $w) : $l;
        }
        return implode("\n", $out) . "\n";
    }
}
