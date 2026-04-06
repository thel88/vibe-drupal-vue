<?php

declare(strict_types=1);

namespace Drupal\vibe_landing_api\Service;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\node\NodeInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Builds JSON payloads for the landing page API.
 */
final class LandingApiResponseBuilder {

  /**
   * Constructs the service.
   */
  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * Builds the site shell response.
   */
  public function buildSiteShell(): array {
    $node = $this->loadSingleNode('landing_site_shell');

    return [
      'brand' => [
        'mark' => $this->fieldString($node, 'field_mark'),
        'name' => $this->nodeTitle($node),
        'tagline' => $this->fieldString($node, 'field_tagline'),
      ],
      'headerBar' => [
        'schedule' => $this->fieldString($node, 'field_schedule'),
        'email' => $this->fieldString($node, 'field_email_text'),
        'cta' => [
          'label' => $this->fieldString($node, 'field_cta_label'),
          'url' => $this->fieldLink($node, 'field_cta_url'),
        ],
      ],
      'stats' => [
        'students' => $this->fieldString($node, 'field_students_text'),
        'score' => $this->fieldString($node, 'field_score_text'),
      ],
    ];
  }

  /**
   * Builds the main menu response.
   */
  public function buildMainMenu(): array {
    $items = [];
    foreach ($this->loadNodesByType('landing_menu_link', ['field_section' => 'main'], 'field_weight') as $node) {
      $items[] = [
        'label' => $this->nodeTitle($node),
        'url' => $this->fieldLink($node, 'field_link_url'),
      ];
    }

    return ['items' => $items];
  }

  /**
   * Builds the hero banner response.
   */
  public function buildHeroBanner(): array {
    $node = $this->loadSingleNode('landing_hero_banner');
    $metrics = [];
    foreach ($this->referencedNodes($node, 'field_ref_metrics') as $item) {
      $metrics[] = [
        'value' => $this->fieldString($item, 'field_value_text'),
        'label' => $this->nodeTitle($item),
      ];
    }

    $points = [];
    foreach ($this->referencedNodes($node, 'field_ref_spotlight_items') as $item) {
      $points[] = [
        'title' => $this->nodeTitle($item),
        'description' => $this->fieldText($item, 'field_description_long'),
        'meta' => $this->fieldString($item, 'field_meta_text'),
      ];
    }

    return [
      'eyebrow' => $this->fieldString($node, 'field_eyebrow'),
      'title' => $this->nodeTitle($node),
      'description' => $this->fieldText($node, 'field_description_long'),
      'primaryCta' => [
        'label' => $this->fieldString($node, 'field_primary_cta_label'),
        'url' => $this->fieldLink($node, 'field_primary_cta_url'),
      ],
      'secondaryCta' => [
        'label' => $this->fieldString($node, 'field_secondary_cta_label'),
        'url' => $this->fieldLink($node, 'field_secondary_cta_url'),
      ],
      'metrics' => $metrics,
      'spotlight' => [
        'badge' => $this->fieldString($node, 'field_spotlight_badge'),
        'title' => $this->fieldString($node, 'field_spotlight_title'),
        'description' => $this->fieldText($node, 'field_spotlight_description'),
        'points' => $points,
      ],
    ];
  }

  /**
   * Builds the about section response.
   */
  public function buildAboutUs(): array {
    $node = $this->loadSingleNode('landing_about');

    $highlights = [];
    foreach ($this->referencedNodes($node, 'field_ref_highlights') as $item) {
      $highlights[] = [
        'title' => $this->nodeTitle($item),
        'description' => $this->fieldText($item, 'field_description_long'),
      ];
    }

    $reasons = [];
    foreach ($this->referencedNodes($node, 'field_ref_reasons') as $item) {
      $reasons[] = [
        'index' => $this->fieldString($item, 'field_index_label'),
        'label' => $this->nodeTitle($item),
        'text' => $this->fieldText($item, 'field_description_long'),
      ];
    }

    $stats = [];
    foreach ($this->referencedNodes($node, 'field_ref_stats') as $item) {
      $stats[] = [
        'value' => $this->fieldString($item, 'field_value_text'),
        'label' => $this->nodeTitle($item),
      ];
    }

    return [
      'eyebrow' => $this->fieldString($node, 'field_eyebrow'),
      'title' => $this->nodeTitle($node),
      'description' => $this->fieldText($node, 'field_description_long'),
      'highlights' => $highlights,
      'reasons' => $reasons,
      'stats' => $stats,
    ];
  }

  /**
   * Builds the services response.
   */
  public function buildServices(): array {
    $node = $this->loadSingleNode('landing_service_section');
    $items = [];
    foreach ($this->referencedNodes($node, 'field_ref_services') as $item) {
      $items[] = [
        'code' => $this->fieldString($item, 'field_mark'),
        'title' => $this->nodeTitle($item),
        'description' => $this->fieldText($item, 'field_description_long'),
        'features' => $this->fieldStringList($item, 'field_feature_items'),
      ];
    }

    return [
      'eyebrow' => $this->fieldString($node, 'field_eyebrow'),
      'title' => $this->nodeTitle($node),
      'description' => $this->fieldText($node, 'field_description_long'),
      'items' => $items,
    ];
  }

  /**
   * Builds the news response.
   */
  public function buildNews(): array {
    $node = $this->loadSingleNode('landing_news_section');
    $items = [];
    foreach ($this->referencedNodes($node, 'field_ref_news_items') as $item) {
      $items[] = [
        'category' => $this->fieldString($item, 'field_category'),
        'date' => $this->fieldString($item, 'field_date_label'),
        'title' => $this->nodeTitle($item),
        'excerpt' => $this->fieldText($item, 'field_excerpt'),
        'url' => $this->fieldLink($item, 'field_link_url'),
        'background' => $this->fieldString($item, 'field_background'),
      ];
    }

    return [
      'eyebrow' => $this->fieldString($node, 'field_eyebrow'),
      'title' => $this->nodeTitle($node),
      'cta' => [
        'label' => $this->fieldString($node, 'field_cta_label'),
        'url' => $this->fieldLink($node, 'field_cta_url'),
      ],
      'items' => $items,
    ];
  }

  /**
   * Builds the contact form response.
   */
  public function buildContactForm(): array {
    $node = $this->loadSingleNode('landing_contact_form');
    $details = [];
    foreach ($this->referencedNodes($node, 'field_ref_contact_details') as $item) {
      $details[] = [
        'label' => $this->nodeTitle($item),
        'value' => $this->fieldString($item, 'field_value_text'),
      ];
    }

    return [
      'formId' => $this->fieldString($node, 'field_form_id'),
      'eyebrow' => $this->fieldString($node, 'field_eyebrow'),
      'title' => $this->nodeTitle($node),
      'description' => $this->fieldText($node, 'field_description_long'),
      'submitLabel' => $this->fieldString($node, 'field_submit_label'),
      'goals' => $this->fieldStringList($node, 'field_goal_options'),
      'details' => $details,
    ];
  }

  /**
   * Builds the footer response.
   */
  public function buildFooter(): array {
    $node = $this->loadSingleNode('landing_footer');

    return [
      'brand' => [
        'name' => $this->nodeTitle($node),
        'description' => $this->fieldText($node, 'field_description_long'),
      ],
      'quickLinks' => $this->mapLinkNodes($this->referencedNodes($node, 'field_ref_quick_links')),
      'programLinks' => $this->mapLinkNodes($this->referencedNodes($node, 'field_ref_program_links')),
      'contact' => [
        'address' => $this->fieldString($node, 'field_address_text'),
        'phone' => $this->fieldString($node, 'field_phone_text'),
        'email' => $this->fieldString($node, 'field_email_text'),
      ],
      'copyright' => $this->fieldString($node, 'field_copyright_text'),
    ];
  }

  /**
   * Builds the contact submit response.
   */
  public function buildContactSubmit(Request $request): array {
    $node = $this->loadSingleNode('landing_contact_submit');
    $message = $this->fieldString($node, 'field_message_text');

    return [
      'message' => $message !== '' ? $message : 'Contact request received successfully.',
    ];
  }

  /**
   * Loads a single published node of the given bundle.
   */
  private function loadSingleNode(string $bundle): ?NodeInterface {
    $storage = $this->entityTypeManager->getStorage('node');
    $ids = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('type', $bundle)
      ->condition('status', 1)
      ->sort('nid', 'DESC')
      ->range(0, 1)
      ->execute();

    if (!$ids) {
      return NULL;
    }

    /** @var \Drupal\node\NodeInterface|null $node */
    $node = $storage->load(reset($ids));
    return $node;
  }

  /**
   * Loads published nodes by bundle with optional conditions.
   */
  private function loadNodesByType(string $bundle, array $conditions = [], ?string $sort_field = NULL): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $query = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('type', $bundle)
      ->condition('status', 1);

    foreach ($conditions as $field => $value) {
      $query->condition($field, $value);
    }

    if ($sort_field) {
      $query->sort($sort_field, 'ASC');
    }
    $query->sort('nid', 'ASC');

    $ids = $query->execute();
    if (!$ids) {
      return [];
    }

    /** @var \Drupal\node\NodeInterface[] $nodes */
    $nodes = $storage->loadMultiple($ids);
    return array_values($nodes);
  }

  /**
   * Returns referenced nodes preserving stored order.
   */
  private function referencedNodes(?NodeInterface $node, string $field_name): array {
    if (!$node || !$node->hasField($field_name) || $node->get($field_name)->isEmpty()) {
      return [];
    }

    $entities = [];
    foreach ($node->get($field_name)->referencedEntities() as $entity) {
      if ($entity instanceof NodeInterface && $entity->isPublished()) {
        $entities[] = $entity;
      }
    }

    return $entities;
  }

  /**
   * Maps link nodes to JSON objects.
   */
  private function mapLinkNodes(array $nodes): array {
    $items = [];
    foreach ($nodes as $node) {
      $items[] = [
        'label' => $this->nodeTitle($node),
        'url' => $this->fieldLink($node, 'field_link_url'),
      ];
    }
    return $items;
  }

  /**
   * Reads a node title safely.
   */
  private function nodeTitle(?NodeInterface $node): string {
    return $node?->label() ?? '';
  }

  /**
   * Reads a scalar field value safely.
   */
  private function fieldString(?NodeInterface $node, string $field_name): string {
    if (!$node || !$node->hasField($field_name) || $node->get($field_name)->isEmpty()) {
      return '';
    }

    return (string) $node->get($field_name)->value;
  }

  /**
   * Reads a text field safely.
   */
  private function fieldText(?NodeInterface $node, string $field_name): string {
    return $this->fieldString($node, $field_name);
  }

  /**
   * Reads a multivalue string field safely.
   */
  private function fieldStringList(?NodeInterface $node, string $field_name): array {
    if (!$node || !$node->hasField($field_name) || $node->get($field_name)->isEmpty()) {
      return [];
    }

    $items = [];
    foreach ($node->get($field_name) as $item) {
      $items[] = (string) $item->value;
    }
    return $items;
  }

  /**
   * Reads a link field and normalizes its URI.
   */
  private function fieldLink(?NodeInterface $node, string $field_name): string {
    if (!$node || !$node->hasField($field_name) || $node->get($field_name)->isEmpty()) {
      return '';
    }

    $item = $node->get($field_name)->first();
    $raw_uri = (string) $item->getValue()['uri'];
    if (str_starts_with($raw_uri, 'internal:')) {
      return substr($raw_uri, 9);
    }

    return (string) $item->getUrl()->toString();
  }

}
