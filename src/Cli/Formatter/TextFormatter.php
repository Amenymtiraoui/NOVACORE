<?php

namespace App\Cli\Formatter;

final class TextFormatter
{
    public const MAX_WIDTH = 80;

    public function __construct(private ?Ansi $ansi = null)
    {
        $this->ansi = $ansi ?? new Ansi(false);
    }

    public function ansi(): Ansi
    {
        return $this->ansi;
    }

    public function visibleLength(string $text): int
    {
        return $this->ansi->visibleLength($text);
    }

    public function padVisible(string $text, int $width): string
    {
        return $this->ansi->padRight($text, $width);
    }

    public function line(string $text = ''): string
    {
        return $text;
    }

    public function indent(string $text, int $spaces): string
    {
        $spaces = max(0, $spaces);
        $prefix = str_repeat(' ', $spaces);

        if ($text === '') {
            return $prefix;
        }

        return $prefix . $text;
    }

    public function wrap(string $text, int $width = self::MAX_WIDTH): string
    {
        $width = max(1, $width);
        $normalized = str_replace(["\r\n", "\r"], "\n", $text);
        $result = [];

        foreach (explode("\n", $normalized) as $line) {
            $plain = $this->ansi->strip($line);
            if ($plain === '') {
                $result[] = '';

                continue;
            }

            foreach (explode("\n", wordwrap($plain, $width, "\n", true)) as $wrapped) {
                $result[] = $wrapped;
            }
        }

        return implode("\n", $result);
    }

    public function paragraph(string $text, int $indent = 0, int $width = self::MAX_WIDTH): string
    {
        $indent = max(0, $indent);
        $available = max(1, $width - $indent);
        $prefix = str_repeat(' ', $indent);
        $lines = explode("\n", $this->wrap($text, $available));

        foreach ($lines as $index => $line) {
            $lines[$index] = $prefix . $line;
        }

        return implode("\n", $lines);
    }

    public function hr(string $char = '=', int $width = self::MAX_WIDTH): string
    {
        $char = $char !== '' ? $char[0] : '=';

        return str_repeat($char, max(1, $width));
    }

    public function boxTitle(string $title, int $width = self::MAX_WIDTH): array
    {
        $inner = $width - 4;
        $plain = $this->ansi->strip($title);
        if ($this->ansi->visibleLength($plain) > $inner) {
            $plain = function_exists('mb_substr') ? mb_substr($plain, 0, $inner, 'UTF-8') : substr($plain, 0, $inner);
        }
        $styled = $this->ansi->color($plain, Ansi::BRIGHT_CYAN, Ansi::BOLD);
        $pad = $inner - $this->ansi->visibleLength($plain);
        $left = (int) floor($pad / 2);
        $right = $pad - $left;
        $border = $this->ansi->color('+' . str_repeat('-', $width - 2) . '+', Ansi::BRIGHT_BLUE);
        $mid = $this->ansi->color('|', Ansi::BRIGHT_BLUE)
            . str_repeat(' ', $left + 1)
            . $styled
            . str_repeat(' ', $right + 1)
            . $this->ansi->color('|', Ansi::BRIGHT_BLUE);

        return [$border, $mid, $border];
    }

    public function section(string $title): string
    {
        $line = '── ' . $title . ' ';
        $remaining = max(0, self::MAX_WIDTH - $this->ansi->visibleLength($line));
        $text = $line . str_repeat('─', $remaining);

        return $this->ansi->color($text, Ansi::BRIGHT_MAGENTA, Ansi::BOLD);
    }

    public function kv(string $key, string $value, int $keyWidth = 14): array
    {
        $label = $this->ansi->color(str_pad($key, $keyWidth), Ansi::CYAN, Ansi::BOLD);
        $prefix = '  ' . $label . ' ';
        $avail = max(10, self::MAX_WIDTH - $this->ansi->visibleLength($prefix));
        $lines = explode("\n", wordwrap($this->ansi->strip($value), $avail, "\n", true));
        $out = [];
        foreach ($lines as $i => $l) {
            if ($i === 0) {
                $out[] = $prefix . $this->ansi->color($l, Ansi::WHITE);
            } else {
                $out[] = str_repeat(' ', $this->ansi->visibleLength($prefix)) . $this->ansi->color($l, Ansi::WHITE);
            }
        }

        return $out;
    }
}
