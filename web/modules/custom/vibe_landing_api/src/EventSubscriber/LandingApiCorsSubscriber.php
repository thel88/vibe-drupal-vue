<?php

declare(strict_types=1);

namespace Drupal\vibe_landing_api\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Adds CORS headers for the landing page API endpoints.
 */
final class LandingApiCorsSubscriber implements EventSubscriberInterface {

  /**
   * The API path prefix.
   */
  private const API_PREFIX = '/api/ielts-landing/';

  /**
   * Handles CORS preflight requests.
   */
  public function onRequest(RequestEvent $event): void {
    $request = $event->getRequest();

    if (!$event->isMainRequest() || !$this->isLandingApiRequest($request)) {
      return;
    }

    if ($request->getMethod() !== 'OPTIONS') {
      return;
    }

    $response = new Response('', Response::HTTP_NO_CONTENT);
    $this->applyCorsHeaders($request, $response);
    $event->setResponse($response);
  }

  /**
   * Adds CORS headers to actual API responses.
   */
  public function onResponse(ResponseEvent $event): void {
    $request = $event->getRequest();

    if (!$event->isMainRequest() || !$this->isLandingApiRequest($request)) {
      return;
    }

    $this->applyCorsHeaders($request, $event->getResponse());
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [
      KernelEvents::REQUEST => ['onRequest', 300],
      KernelEvents::RESPONSE => ['onResponse', -300],
    ];
  }

  /**
   * Checks whether this request targets the landing API.
   */
  private function isLandingApiRequest(Request $request): bool {
    return str_starts_with($request->getPathInfo(), self::API_PREFIX);
  }

  /**
   * Applies CORS headers to a response.
   */
  private function applyCorsHeaders(Request $request, Response $response): void {
    $origin = $request->headers->get('Origin');

    if ($origin) {
      $response->headers->set('Access-Control-Allow-Origin', $origin);
      $response->headers->set('Vary', 'Origin', FALSE);
    }

    $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    $response->headers->set('Access-Control-Max-Age', '86400');
  }

}
