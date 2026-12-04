<?php

namespace App\EventSubscriber;

use App\Cli\Formatter\Ansi;
use App\Cli\Renderer\ErrorRenderer;
use App\Service\ClientFormatResolver;
use App\Service\CliResponseFactory;
use App\Service\CliThemeResolver;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

final class CliExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private ClientFormatResolver $formatResolver,
        private CliResponseFactory $responseFactory,
        private CliThemeResolver $themeResolver,
        private ErrorRenderer $errorRenderer,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::EXCEPTION => 'onKernelException'];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        if ($this->formatResolver->resolve($request) !== ClientFormatResolver::TEXT) {
            return;
        }

        $throwable = $event->getThrowable();
        $status = $throwable instanceof HttpExceptionInterface ? $throwable->getStatusCode() : Response::HTTP_INTERNAL_SERVER_ERROR;
        $title = Response::$statusTexts[$status] ?? 'Error';
        $message = $status === Response::HTTP_NOT_FOUND
            ? 'The requested route was not found. Use /help to see available commands.'
            : 'An unexpected error occurred. Please try again.';

        $ansi = $this->themeResolver->resolve($request);
        $content = $this->errorRenderer->render($status, $title, $message, [], $ansi);
        $response = $this->responseFactory->createTextResponse($content, $status);
        $event->setResponse($response);
    }
}
