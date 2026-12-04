<?php

namespace App\Service;

use App\Cli\Formatter\Ansi;
use Symfony\Component\HttpFoundation\Request;

final class CliThemeResolver
{
    public function resolve(Request $request): Ansi
    {
        $noColor = $request->query->get('no_color');
        if ($noColor === '1' || $noColor === 'true' || getenv('NO_COLOR') !== false) {
            return new Ansi(false);
        }

        $force = strtolower((string) $request->query->get('color', ''));
        if ($force === '0' || $force === 'false' || $force === 'off') {
            return new Ansi(false);
        }
        if ($force === '1' || $force === 'true' || $force === 'on') {
            return new Ansi(true);
        }

        $userAgent = strtolower((string) $request->headers->get('User-Agent', ''));
        $accept = strtolower((string) $request->headers->get('Accept', ''));
        $isCurl = str_contains($userAgent, 'curl') || str_contains($userAgent, 'wget');
        $wantsText = str_contains($accept, 'text/plain') || (string) $request->query->get('format', '') === 'txt';

        return new Ansi($isCurl || $wantsText);
    }
}
