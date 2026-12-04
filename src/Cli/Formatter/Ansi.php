<?php

namespace App\Cli\Formatter;

final class Ansi
{
    public const RESET = "\033[0m";
    public const BOLD = "\033[1m";
    public const DIM = "\033[2m";

    public const CYAN = "\033[36m";
    public const BRIGHT_CYAN = "\033[96m";
    public const BLUE = "\033[34m";
    public const BRIGHT_BLUE = "\033[94m";
    public const MAGENTA = "\033[35m";
    public const BRIGHT_MAGENTA = "\033[95m";
    public const WHITE = "\033[97m";
    public const GRAY = "\033[90m";
    public const GREEN = "\033[92m";
    public const YELLOW = "\033[93m";
    public const RED = "\033[91m";
    public const BG_DARK = "\033[48;5;236m";

    private bool $enabled;

    public function __construct(bool $enabled = true)
    {
        $this->enabled = $enabled;
    }

    public function enabled(): bool
    {
        return $this->enabled;
    }

    public function color(string $text, string ...$codes): string
    {
        if (!$this->enabled || $text === '' || $codes === []) {
            return $text;
        }

        return implode('', $codes) . $text . self::RESET;
    }

    public function strip(string $text): string
    {
        return (string) preg_replace('/\033\[[0-9;]*m/', '', $text);
    }

    public function visibleLength(string $text): int
    {
        $plain = $this->strip($text);
        if (function_exists('mb_strwidth')) {
            return mb_strwidth($plain, 'UTF-8');
        }

        return strlen($plain);
    }

    public function padRight(string $text, int $width): string
    {
        $padding = $width - $this->visibleLength($text);

        return $text . str_repeat(' ', max(0, $padding));
    }

    public function center(string $text, int $width): string
    {
        $len = $this->visibleLength($text);
        if ($len >= $width) {
            return $text;
        }
        $left = (int) floor(($width - $len) / 2);
        $right = $width - $len - $left;

        return str_repeat(' ', $left) . $text . str_repeat(' ', $right);
    }

    public function truncate(string $text, int $width): string
    {
        if ($this->visibleLength($text) <= $width) {
            return $text;
        }

        $plain = $this->strip($text);
        if (function_exists('mb_substr')) {
            $cut = mb_substr($plain, 0, max(0, $width - 1), 'UTF-8');
        } else {
            $cut = substr($plain, 0, max(0, $width - 1));
        }

        return $cut . ($this->enabled ? '' : '');
    }

    public function gradient(string $text, array $colors): string
    {
        if (!$this->enabled || $text === '' || $colors === []) {
            return $text;
        }

        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if ($chars === false || $chars === []) {
            return $text;
        }

        $count = count($colors);
        $out = '';
        $i = 0;
        foreach ($chars as $char) {
            if ($char === ' ') {
                $out .= $char;
                ++$i;
                continue;
            }
            $color = $colors[$i % $count];
            $out .= $color . $char;
            ++$i;
        }

        return $out . self::RESET;
    }
}
