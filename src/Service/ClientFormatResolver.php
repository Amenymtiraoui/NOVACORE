<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;

final class ClientFormatResolver
{
    public const HTML = 'html';
    public const TEXT = 'txt';

    public function resolve(Request $request): string
    {
        $format = strtolower(trim((string) $request->query->get('format', '')));

        if ($format === 'txt' || $format === 'text') {
            return self::TEXT;
        }

        if ($format === 'html') {
            return self::HTML;
        }

        $userAgent = strtolower((string) $request->headers->get('User-Agent', ''));
        if ($userAgent !== '' && str_contains($userAgent, 'curl')) {
            return self::TEXT;
        }

        $accept = (string) $request->headers->get('Accept', '');
        if ($accept !== '') {
            $preferred = $this->preferredFromAccept($accept);
            if ($preferred !== null) {
                return $preferred;
            }
        }

        return self::HTML;
    }

    private function preferredFromAccept(string $accept): ?string
    {
        $textPlain = 0.0;
        $textAny = 0.0;
        $html = 0.0;
        $any = 0.0;
        $saw = false;

        foreach (explode(',', $accept) as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            $saw = true;
            $segments = explode(';', $part);
            $media = strtolower(trim(array_shift($segments)));
            $quality = 1.0;
            foreach ($segments as $param) {
                $param = trim($param);
                if (str_starts_with(strtolower($param), 'q=')) {
                    $q = (float) substr($param, 2);
                    if ($q >= 0.0 && $q <= 1.0) {
                        $quality = $q;
                    }
                }
            }

            if ($media === 'text/plain') {
                $textPlain = max($textPlain, $quality);
            } elseif ($media === 'text/*') {
                $textAny = max($textAny, $quality);
            } elseif ($media === 'text/html' || $media === 'application/xhtml+xml') {
                $html = max($html, $quality);
            } elseif ($media === '*/*') {
                $any = max($any, $quality);
            }
        }

        if (!$saw) {
            return null;
        }

        $textScore = max($textPlain, $textAny);
        // Prefer HTML on */* or ties, unless text/plain is explicitly preferred.
        if ($textPlain > $html && $textPlain > 0.0) {
            return self::TEXT;
        }
        if ($html > 0.0) {
            return self::HTML;
        }
        if ($textScore > 0.0 && $any <= 0.0) {
            return self::TEXT;
        }

        return null;
    }
}
