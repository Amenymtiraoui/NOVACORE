<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Response;

final class CliResponseFactory
{
    public function createTextResponse(string $content, int $status = Response::HTTP_OK): Response
    {
        $response = new Response($content, $status, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
        $response->setVary(['User-Agent', 'Accept']);

        return $response;
    }

    public function createHtmlResponse(string $content, int $status = Response::HTTP_OK): Response
    {
        $response = new Response($content, $status, [
            'Content-Type' => 'text/html; charset=utf-8',
        ]);
        $response->setVary(['User-Agent', 'Accept']);

        return $response;
    }
}
