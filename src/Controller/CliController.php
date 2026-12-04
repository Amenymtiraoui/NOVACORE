<?php

namespace App\Controller;

use App\Cli\Formatter\Ansi;
use App\Cli\Renderer\CatalogueRenderer;
use App\Cli\Renderer\DetailRenderer;
use App\Cli\Renderer\ErrorRenderer;
use App\Cli\Renderer\FavoritesRenderer;
use App\Cli\Renderer\HelpRenderer;
use App\Cli\Renderer\HomeRenderer;
use App\Cli\Renderer\SearchRenderer;
use App\Service\ClientFormatResolver;
use App\Service\CliResponseFactory;
use App\Service\CliThemeResolver;
use App\Service\MockExpositionProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CliController extends AbstractController
{
    public function __construct(
        private ClientFormatResolver $formatResolver,
        private CliResponseFactory $responseFactory,
        private CliThemeResolver $themeResolver,
        private MockExpositionProvider $provider,
        private HomeRenderer $homeRenderer,
        private HelpRenderer $helpRenderer,
        private CatalogueRenderer $catalogueRenderer,
        private DetailRenderer $detailRenderer,
        private SearchRenderer $searchRenderer,
        private FavoritesRenderer $favoritesRenderer,
        private ErrorRenderer $errorRenderer,
    ) {
    }

    #[Route('/', name: 'cli_home', methods: ['GET'])]
    public function home(Request $request): Response
    {
        $baseUrl = $this->baseUrl($request);
        if ($this->isText($request)) {
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse($this->homeRenderer->render($baseUrl, count($this->provider->all()), $ansi));
        }

        return $this->render('cli/home.html.twig', [
            'base_url' => $baseUrl,
            'exhibitions_count' => count($this->provider->all()),
        ]);
    }

    #[Route('/help', name: 'cli_help', methods: ['GET'])]
    public function help(Request $request): Response
    {
        $baseUrl = $this->baseUrl($request);
        if ($this->isText($request)) {
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse($this->helpRenderer->render($baseUrl, $ansi));
        }

        return $this->render('cli/help.html.twig', ['base_url' => $baseUrl]);
    }

    #[Route('/exhibitions', name: 'cli_exhibitions', methods: ['GET'])]
    #[Route('/catalogue', name: 'cli_catalogue_legacy', methods: ['GET'])]
    public function exhibitions(Request $request): Response
    {
        $baseUrl = $this->baseUrl($request);
        $category = $this->nullableQuery($request, 'category');
        $year = $this->nullableQuery($request, 'year');
        $items = $this->provider->search('', $category, $year);

        if ($this->isText($request)) {
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse(
                $this->catalogueRenderer->render($items, $category, $year, $baseUrl, $ansi)
            );
        }

        return $this->render('cli/exhibitions.html.twig', [
            'base_url' => $baseUrl,
            'exhibitions' => $items,
            'category' => $category,
            'year' => $year,
        ]);
    }

    #[Route('/exhibitions/{id}', name: 'cli_exhibition_detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[Route('/exposition/{id}', name: 'cli_exposition_legacy', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function exhibitionDetail(Request $request, int $id): Response
    {
        $baseUrl = $this->baseUrl($request);
        $item = $this->provider->find($id);

        if ($item === null) {
            return $this->notFound($request, 'Exhibition not found', sprintf('No exhibition matches id %d.', $id));
        }

        if ($this->isText($request)) {
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse($this->detailRenderer->render($item, $baseUrl, $ansi));
        }

        return $this->render('cli/detail.html.twig', [
            'base_url' => $baseUrl,
            'exhibition' => $item,
        ]);
    }

    #[Route('/search', name: 'cli_search', methods: ['GET'])]
    public function search(Request $request): Response
    {
        $baseUrl = $this->baseUrl($request);
        $query = trim((string) $request->query->get('q', ''));
        $results = $query === '' ? [] : $this->provider->search($query);

        if ($this->isText($request)) {
            $status = $query === '' ? Response::HTTP_BAD_REQUEST : Response::HTTP_OK;
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse(
                $this->searchRenderer->render($query, $results, $baseUrl, $ansi),
                $status
            );
        }

        $status = $query === '' ? Response::HTTP_BAD_REQUEST : Response::HTTP_OK;
        $response = new Response('', $status);

        return $this->render('cli/search.html.twig', [
            'base_url' => $baseUrl,
            'query' => $query,
            'results' => $results,
            'error' => $query === '' ? 'Please provide a search keyword using ?q=...' : null,
        ], $response);
    }

    #[Route('/favorites', name: 'cli_favorites_list', methods: ['GET'])]
    public function favorites(Request $request): Response
    {
        $baseUrl = $this->baseUrl($request);
        $message = $this->favoritesUnavailableMessage();

        if ($this->isText($request)) {
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse(
                $this->favoritesRenderer->renderUnavailable($baseUrl, $ansi),
                Response::HTTP_NOT_IMPLEMENTED
            );
        }

        return $this->render('cli/favorites.html.twig', [
            'base_url' => $baseUrl,
            'integration_message' => $message,
        ], new Response('', Response::HTTP_NOT_IMPLEMENTED));
    }

    #[Route('/favorites', name: 'cli_favorites_create', methods: ['POST'])]
    public function createFavorite(Request $request): Response
    {
        $baseUrl = $this->baseUrl($request);
        $payload = $this->parseJsonBody($request);
        $id = $payload['achievement_id'] ?? null;

        if ($id !== null && (!is_int($id) || $id <= 0)) {
            $msg = 'Invalid achievement_id. Provide a positive integer.';
            if ($this->isText($request)) {
                $ansi = $this->themeResolver->resolve($request);
                return $this->responseFactory->createTextResponse(
                    $this->errorRenderer->render(Response::HTTP_BAD_REQUEST, 'Bad Request', $msg, [], $ansi),
                    Response::HTTP_BAD_REQUEST
                );
            }
            return $this->render('cli/error.html.twig', ['status' => 400, 'title' => 'Bad Request', 'message' => $msg, 'base_url' => $baseUrl], new Response('', Response::HTTP_BAD_REQUEST));
        }

        $message = $this->favoritesUnavailableMessage();
        if ($this->isText($request)) {
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse(
                $this->favoritesRenderer->renderUnavailable($baseUrl, $ansi),
                Response::HTTP_NOT_IMPLEMENTED
            );
        }

        return $this->render('cli/favorites.html.twig', [
            'base_url' => $baseUrl,
            'integration_message' => $message,
            'requested_id' => $id,
        ], new Response('', Response::HTTP_NOT_IMPLEMENTED));
    }

    private function isText(Request $request): bool
    {
        return $this->formatResolver->resolve($request) === ClientFormatResolver::TEXT;
    }

    private function baseUrl(Request $request): string
    {
        $base = $request->getSchemeAndHttpHost() . $request->getBasePath();
        return rtrim($base, '/');
    }

    private function nullableQuery(Request $request, string $key): ?string
    {
        $value = $request->query->get($key);
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    private function notFound(Request $request, string $title, string $message): Response
    {
        $baseUrl = $this->baseUrl($request);
        if ($this->isText($request)) {
            $ansi = $this->themeResolver->resolve($request);
            return $this->responseFactory->createTextResponse(
                $this->errorRenderer->render(Response::HTTP_NOT_FOUND, $title, $message, [], $ansi),
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->render('cli/error.html.twig', [
            'status' => 404,
            'title' => $title,
            'message' => $message,
            'base_url' => $baseUrl,
        ], new Response('', Response::HTTP_NOT_FOUND));
    }

    /**
     * @return array<string,mixed>
     */
    private function parseJsonBody(Request $request): array
    {
        $content = trim((string) $request->getContent());
        if ($content === '') {
            return [];
        }
        $decoded = json_decode($content, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function favoritesUnavailableMessage(): string
    {
        return 'Favorites must be persisted by the shared museum backend. No API contract was provided, so this CLI does not create an independent database.';
    }
}
