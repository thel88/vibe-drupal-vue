<?php

declare(strict_types=1);

namespace Drupal\vibe_landing_api\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\vibe_landing_api\Service\LandingApiResponseBuilder;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * JSON endpoints for the landing page.
 */
final class LandingApiController extends ControllerBase {

  /**
   * The response builder.
   */
  public function __construct(
    private readonly LandingApiResponseBuilder $responseBuilder,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('vibe_landing_api.response_builder'),
    );
  }

  /**
   * Returns site shell data.
   */
  public function siteShell(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildSiteShell());
  }

  /**
   * Returns main menu data.
   */
  public function mainMenu(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildMainMenu());
  }

  /**
   * Returns hero banner data.
   */
  public function heroBanner(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildHeroBanner());
  }

  /**
   * Returns about section data.
   */
  public function aboutUs(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildAboutUs());
  }

  /**
   * Returns services section data.
   */
  public function services(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildServices());
  }

  /**
   * Returns news section data.
   */
  public function news(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildNews());
  }

  /**
   * Returns contact form section data.
   */
  public function contactForm(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildContactForm());
  }

  /**
   * Returns footer data.
   */
  public function footer(): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildFooter());
  }

  /**
   * Returns contact submit response data.
   */
  public function contactSubmit(Request $request): JsonResponse {
    return new JsonResponse($this->responseBuilder->buildContactSubmit($request));
  }

}
