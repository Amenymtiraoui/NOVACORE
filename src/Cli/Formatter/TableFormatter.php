<?php

namespace App\Cli\Formatter;

final class TableFormatter
{
    private const PADDING = 1;
    private const MIN_COLUMN_WIDTH = 4;

    public function __construct(private TextFormatter $textFormatter)
    {
    }

    /**
     * @param string[]            $headers
     * @param array<int,string[]> $rows
     */
    public function render(array $headers, array $rows, int $width = TextFormatter::MAX_WIDTH): string
    {
        $width = max(20, $width);
        $columnCount = count($headers);
        if ($columnCount === 0) {
            return '';
        }

        $ansi = $this->textFormatter->ansi();
        $normalizedRows = [];
        foreach ($rows as $row) {
            $normalizedRows[] = $this->normalizeRow($row, $columnCount);
        }

        $widths = $this->computeColumnWidths($headers, $normalizedRows, $columnCount, $width);

        $lines = [];
        $lines[] = $this->renderBorder($widths, 'top', $ansi);
        $lines[] = $this->renderRow($headers, $widths, $ansi, true);
        $lines[] = $this->renderBorder($widths, 'mid', $ansi);
        foreach ($normalizedRows as $i => $row) {
            foreach ($this->renderWrappedRow($row, $widths, $ansi) as $line) {
                $lines[] = $line;
            }
            if ($i < count($normalizedRows) - 1) {
                // no row separator for compactness
            }
        }
        $lines[] = $this->renderBorder($widths, 'bottom', $ansi);

        return implode("\n", $lines);
    }

    /**
     * @param string[] $row
     * @return string[]
     */
    private function normalizeRow(array $row, int $columnCount): array
    {
        $normalized = [];
        for ($index = 0; $index < $columnCount; $index++) {
            $value = $row[$index] ?? '';
            $normalized[$index] = $value === null ? '' : (string) $value;
        }

        return $normalized;
    }

    /**
     * @param string[]            $headers
     * @param array<int,string[]> $rows
     * @return int[]
     */
    private function computeColumnWidths(array $headers, array $rows, int $columnCount, int $width): array
    {
        $ansi = $this->textFormatter->ansi();
        $natural = [];
        for ($index = 0; $index < $columnCount; $index++) {
            $max = $ansi->visibleLength((string) ($headers[$index] ?? ''));
            foreach ($rows as $row) {
                $max = max($max, $ansi->visibleLength((string) ($row[$index] ?? '')));
            }
            $natural[$index] = max(3, $max);
        }

        $available = $width - ($columnCount + 1) - (2 * self::PADDING * $columnCount);
        if ($available < $columnCount * self::MIN_COLUMN_WIDTH) {
            $available = $columnCount * self::MIN_COLUMN_WIDTH;
        }

        $widths = $natural;
        while (array_sum($widths) > $available) {
            $maxIndex = 0;
            for ($index = 1; $index < $columnCount; $index++) {
                if ($widths[$index] > $widths[$maxIndex]) {
                    $maxIndex = $index;
                }
            }
            if ($widths[$maxIndex] <= self::MIN_COLUMN_WIDTH) {
                break;
            }
            $widths[$maxIndex]--;
        }

        $total = array_sum($widths);
        $leftover = $available - $total;
        if ($leftover > 0) {
            $widths[$columnCount - 1] += $leftover;
        }

        return $widths;
    }

    /**
     * @param int[] $widths
     */
    private function renderBorder(array $widths, string $type, Ansi $ansi): string
    {
        $chars = match ($type) {
            'top' => ['┌', '┬', '┐', '─'],
            'mid' => ['├', '┼', '┤', '─'],
            'bottom' => ['└', '┴', '┘', '─'],
            default => ['+', '+', '+', '-'],
        };
        if (!$ansi->enabled()) {
            $chars = match ($type) {
                'top', 'bottom', 'mid' => ['+', '+', '+', '-'],
                default => ['+', '+', '+', '-'],
            };
        }

        $parts = [$chars[0]];
        foreach ($widths as $i => $w) {
            $parts[] = str_repeat($chars[3], $w + self::PADDING * 2);
            $parts[] = $i < count($widths) - 1 ? $chars[1] : $chars[2];
        }

        return $ansi->color(implode('', $parts), Ansi::BRIGHT_BLUE);
    }

    /**
     * @param string[] $row
     * @param int[]    $widths
     */
    private function renderRow(array $row, array $widths, Ansi $ansi, bool $header = false): string
    {
        $v = $ansi->enabled() ? '│' : '|';
        $parts = [$ansi->color($v, Ansi::BRIGHT_BLUE)];
        foreach ($row as $index => $cell) {
            $content = $this->fitCell((string) $cell, $widths[$index], $ansi);
            $display = $content;
            $visible = $ansi->visibleLength($display);
            $pad = max(0, $widths[$index] - $visible);
            $styled = $header ? $ansi->color($display, Ansi::BRIGHT_CYAN, Ansi::BOLD) : $ansi->color($display, Ansi::WHITE);
            $parts[] = str_repeat(' ', self::PADDING) . $styled . str_repeat(' ', $pad) . str_repeat(' ', self::PADDING);
            $parts[] = $ansi->color($v, Ansi::BRIGHT_BLUE);
        }

        return implode('', $parts);
    }

    /**
     * @param string[] $row
     * @param int[]    $widths
     * @return string[]
     */
    private function renderWrappedRow(array $row, array $widths, Ansi $ansi): array
    {
        $wrappedCells = [];
        $height = 1;
        foreach ($row as $index => $cell) {
            $plain = $ansi->strip((string) $cell);
            $lines = $plain === '' ? [''] : explode("\n", wordwrap($plain, $widths[$index], "\n", true));
            foreach ($lines as $lineIndex => $line) {
                $lines[$lineIndex] = $this->fitCell($line, $widths[$index], $ansi);
            }
            $wrappedCells[$index] = $lines;
            $height = max($height, count($lines));
        }

        $v = $ansi->enabled() ? '│' : '|';
        $output = [];
        for ($lineIndex = 0; $lineIndex < $height; $lineIndex++) {
            $parts = [$ansi->color($v, Ansi::BRIGHT_BLUE)];
            foreach ($wrappedCells as $index => $lines) {
                $content = $lines[$lineIndex] ?? '';
                $pad = max(0, $widths[$index] - $ansi->visibleLength($content));
                $styled = $ansi->color($content, Ansi::WHITE);
                $parts[] = str_repeat(' ', self::PADDING) . $styled . str_repeat(' ', $pad) . str_repeat(' ', self::PADDING);
                $parts[] = $ansi->color($v, Ansi::BRIGHT_BLUE);
            }
            $output[] = implode('', $parts);
        }

        return $output;
    }

    private function fitCell(string $value, int $width, Ansi $ansi): string
    {
        $plain = $ansi->strip($value);
        if ($ansi->visibleLength($plain) <= $width) {
            return $plain;
        }
        if (function_exists('mb_substr')) {
            return mb_substr($plain, 0, max(0, $width - 1), 'UTF-8') . '…';
        }

        return substr($plain, 0, max(0, $width - 1)) . '~';
    }
}
