<?php

declare(strict_types=1);

namespace Drupal\vibe_landing_content_import\Service;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\node\NodeInterface;
use Drupal\node\NodeStorageInterface;

/**
 * Imports landing content from the Vue mock JSON files.
 */
final class LandingContentImporter {

  /**
   * Node storage.
   */
  private NodeStorageInterface $nodeStorage;

  /**
   * Constructs the importer.
   */
  public function __construct(
    EntityTypeManagerInterface $entityTypeManager,
  ) {
    $this->nodeStorage = $entityTypeManager->getStorage('node');
  }

  /**
   * Imports all landing content.
   */
  public function importAll(): void {
    $site_shell = $this->readJson('site-shell');
    $main_menu = $this->readJson('main-menu');
    $hero_banner = $this->readJson('hero-banner');
    $about_us = $this->readJson('about-us');
    $services = $this->readJson('services');
    $news = $this->readJson('news');
    $contact_form = $this->readJson('contact-form');
    $contact_submit = $this->readJson('contact-submit');
    $footer = $this->readJson('footer');

    $this->importSiteShell($site_shell);
    $this->importMainMenu($main_menu);
    $this->importHeroBanner($hero_banner);
    $this->importAboutUs($about_us);
    $this->importServices($services);
    $this->importNews($news);
    $this->importContactForm($contact_form);
    $this->importContactSubmit($contact_submit);
    $this->importFooter($footer);
  }

  /**
   * Imports the site shell singleton.
   */
  private function importSiteShell(array $data): void {
    $node = $this->upsertNode('landing_site_shell', (string) ($data['brand']['name'] ?? 'Landing Site Shell'));
    $node->set('field_mark', $data['brand']['mark'] ?? '');
    $node->set('field_tagline', $data['brand']['tagline'] ?? '');
    $node->set('field_schedule', $data['headerBar']['schedule'] ?? '');
    $node->set('field_email_text', $data['headerBar']['email'] ?? '');
    $node->set('field_cta_label', $data['headerBar']['cta']['label'] ?? '');
    $this->setLinkField($node, 'field_cta_url', $data['headerBar']['cta']['url'] ?? '');
    $node->set('field_students_text', $data['stats']['students'] ?? '');
    $node->set('field_score_text', $data['stats']['score'] ?? '');
    $node->save();
  }

  /**
   * Imports the main menu items.
   */
  private function importMainMenu(array $data): void {
    foreach ($data['items'] ?? [] as $weight => $item) {
      $node = $this->upsertNode('landing_menu_link', (string) ($item['label'] ?? 'Menu link'));
      $node->set('field_section', 'main');
      $node->set('field_weight', $weight);
      $this->setLinkField($node, 'field_link_url', $item['url'] ?? '');
      $node->save();
    }
  }

  /**
   * Imports the hero banner and child entities.
   */
  private function importHeroBanner(array $data): void {
    $metric_ids = [];
    foreach ($data['metrics'] ?? [] as $weight => $item) {
      $metric = $this->upsertNode('landing_hero_metric', (string) ($item['label'] ?? 'Hero metric'));
      $metric->set('field_value_text', $item['value'] ?? '');
      $metric->set('field_weight', $weight);
      $metric->save();
      $metric_ids[] = ['target_id' => (int) $metric->id()];
    }

    $spotlight_ids = [];
    foreach ($data['spotlight']['points'] ?? [] as $weight => $item) {
      $spotlight = $this->upsertNode('landing_spotlight_item', (string) ($item['title'] ?? 'Spotlight item'));
      $this->setFormattedTextField($spotlight, 'field_description_long', $item['description'] ?? '');
      $spotlight->set('field_meta_text', $item['meta'] ?? '');
      $spotlight->set('field_weight', $weight);
      $spotlight->save();
      $spotlight_ids[] = ['target_id' => (int) $spotlight->id()];
    }

    $node = $this->upsertNode('landing_hero_banner', (string) ($data['title'] ?? 'Hero banner'));
    $node->set('field_eyebrow', $data['eyebrow'] ?? '');
    $this->setFormattedTextField($node, 'field_description_long', $data['description'] ?? '');
    $node->set('field_primary_cta_label', $data['primaryCta']['label'] ?? '');
    $this->setLinkField($node, 'field_primary_cta_url', $data['primaryCta']['url'] ?? '');
    $node->set('field_secondary_cta_label', $data['secondaryCta']['label'] ?? '');
    $this->setLinkField($node, 'field_secondary_cta_url', $data['secondaryCta']['url'] ?? '');
    $node->set('field_ref_metrics', $metric_ids);
    $node->set('field_spotlight_badge', $data['spotlight']['badge'] ?? '');
    $node->set('field_spotlight_title', $data['spotlight']['title'] ?? '');
    $this->setFormattedTextField($node, 'field_spotlight_description', $data['spotlight']['description'] ?? '');
    $node->set('field_ref_spotlight_items', $spotlight_ids);
    $node->save();
  }

  /**
   * Imports the about section and child entities.
   */
  private function importAboutUs(array $data): void {
    $highlight_ids = [];
    foreach ($data['highlights'] ?? [] as $weight => $item) {
      $highlight = $this->upsertNode('landing_highlight', (string) ($item['title'] ?? 'Highlight'));
      $this->setFormattedTextField($highlight, 'field_description_long', $item['description'] ?? '');
      $highlight->set('field_weight', $weight);
      $highlight->save();
      $highlight_ids[] = ['target_id' => (int) $highlight->id()];
    }

    $reason_ids = [];
    foreach ($data['reasons'] ?? [] as $weight => $item) {
      $reason = $this->upsertNode('landing_reason', (string) ($item['label'] ?? 'Reason'));
      $reason->set('field_index_label', $item['index'] ?? '');
      $this->setFormattedTextField($reason, 'field_description_long', $item['text'] ?? '');
      $reason->set('field_weight', $weight);
      $reason->save();
      $reason_ids[] = ['target_id' => (int) $reason->id()];
    }

    $stat_ids = [];
    foreach ($data['stats'] ?? [] as $weight => $item) {
      $stat = $this->upsertNode('landing_stat', (string) ($item['label'] ?? 'Stat'));
      $stat->set('field_value_text', $item['value'] ?? '');
      $stat->set('field_weight', $weight);
      $stat->save();
      $stat_ids[] = ['target_id' => (int) $stat->id()];
    }

    $node = $this->upsertNode('landing_about', (string) ($data['title'] ?? 'About section'));
    $node->set('field_eyebrow', $data['eyebrow'] ?? '');
    $this->setFormattedTextField($node, 'field_description_long', $data['description'] ?? '');
    $node->set('field_ref_highlights', $highlight_ids);
    $node->set('field_ref_reasons', $reason_ids);
    $node->set('field_ref_stats', $stat_ids);
    $node->save();
  }

  /**
   * Imports the services section and service items.
   */
  private function importServices(array $data): void {
    $service_ids = [];
    foreach ($data['items'] ?? [] as $weight => $item) {
      $service = $this->upsertNode('landing_service', (string) ($item['title'] ?? 'Service'));
      $service->set('field_mark', $item['code'] ?? '');
      $this->setFormattedTextField($service, 'field_description_long', $item['description'] ?? '');
      $service->set('field_feature_items', array_map(static fn ($value) => ['value' => $value], $item['features'] ?? []));
      $service->set('field_weight', $weight);
      $service->save();
      $service_ids[] = ['target_id' => (int) $service->id()];
    }

    $node = $this->upsertNode('landing_service_section', (string) ($data['title'] ?? 'Services section'));
    $node->set('field_eyebrow', $data['eyebrow'] ?? '');
    $this->setFormattedTextField($node, 'field_description_long', $data['description'] ?? '');
    $node->set('field_ref_services', $service_ids);
    $node->save();
  }

  /**
   * Imports the news section and news items.
   */
  private function importNews(array $data): void {
    $news_ids = [];
    foreach ($data['items'] ?? [] as $weight => $item) {
      $news = $this->upsertNode('landing_news_item', (string) ($item['title'] ?? 'News item'));
      $news->set('field_category', $item['category'] ?? '');
      $news->set('field_date_label', $item['date'] ?? '');
      $this->setFormattedTextField($news, 'field_excerpt', $item['excerpt'] ?? '');
      $this->setLinkField($news, 'field_link_url', $item['url'] ?? '');
      $news->set('field_background', $item['background'] ?? '');
      $news->set('field_weight', $weight);
      $news->save();
      $news_ids[] = ['target_id' => (int) $news->id()];
    }

    $node = $this->upsertNode('landing_news_section', (string) ($data['title'] ?? 'News section'));
    $node->set('field_eyebrow', $data['eyebrow'] ?? '');
    $node->set('field_cta_label', $data['cta']['label'] ?? '');
    $this->setLinkField($node, 'field_cta_url', $data['cta']['url'] ?? '');
    $node->set('field_ref_news_items', $news_ids);
    $node->save();
  }

  /**
   * Imports the contact form and detail items.
   */
  private function importContactForm(array $data): void {
    $detail_ids = [];
    foreach ($data['details'] ?? [] as $weight => $item) {
      $detail = $this->upsertNode('landing_contact_detail', (string) ($item['label'] ?? 'Contact detail'));
      $detail->set('field_value_text', $item['value'] ?? '');
      $detail->set('field_weight', $weight);
      $detail->save();
      $detail_ids[] = ['target_id' => (int) $detail->id()];
    }

    $node = $this->upsertNode('landing_contact_form', (string) ($data['title'] ?? 'Contact form'));
    $node->set('field_form_id', $data['formId'] ?? '');
    $node->set('field_eyebrow', $data['eyebrow'] ?? '');
    $this->setFormattedTextField($node, 'field_description_long', $data['description'] ?? '');
    $node->set('field_submit_label', $data['submitLabel'] ?? '');
    $node->set('field_goal_options', array_map(static fn ($value) => ['value' => $value], $data['goals'] ?? []));
    $node->set('field_ref_contact_details', $detail_ids);
    $node->save();
  }

  /**
   * Imports the contact submit response node.
   */
  private function importContactSubmit(array $data): void {
    $node = $this->upsertNode('landing_contact_submit', 'Landing Contact Submit');
    $node->set('field_message_text', $data['message'] ?? '');
    $node->save();
  }

  /**
   * Imports the footer section and footer links.
   */
  private function importFooter(array $data): void {
    $quick_link_ids = [];
    foreach ($data['quickLinks'] ?? [] as $weight => $item) {
      $link = $this->upsertNode('landing_footer_link', (string) ($item['label'] ?? 'Footer link'), ['field_section' => 'quick']);
      $link->set('field_section', 'quick');
      $link->set('field_weight', $weight);
      $this->setLinkField($link, 'field_link_url', $item['url'] ?? '');
      $link->save();
      $quick_link_ids[] = ['target_id' => (int) $link->id()];
    }

    $program_link_ids = [];
    foreach ($data['programLinks'] ?? [] as $weight => $item) {
      $link = $this->upsertNode('landing_footer_link', (string) ($item['label'] ?? 'Footer link'), ['field_section' => 'program']);
      $link->set('field_section', 'program');
      $link->set('field_weight', $weight);
      $this->setLinkField($link, 'field_link_url', $item['url'] ?? '');
      $link->save();
      $program_link_ids[] = ['target_id' => (int) $link->id()];
    }

    $node = $this->upsertNode('landing_footer', (string) ($data['brand']['name'] ?? 'Footer'));
    $this->setFormattedTextField($node, 'field_description_long', $data['brand']['description'] ?? '');
    $node->set('field_ref_quick_links', $quick_link_ids);
    $node->set('field_ref_program_links', $program_link_ids);
    $node->set('field_address_text', $data['contact']['address'] ?? '');
    $node->set('field_phone_text', $data['contact']['phone'] ?? '');
    $node->set('field_email_text', $data['contact']['email'] ?? '');
    $node->set('field_copyright_text', $data['copyright'] ?? '');
    $node->save();
  }

  /**
   * Creates or updates a node.
   */
  private function upsertNode(string $bundle, string $title, array $extra_conditions = []): NodeInterface {
    $properties = ['type' => $bundle, 'title' => $title];
    foreach ($extra_conditions as $field => $value) {
      $properties[$field] = $value;
    }

    $nodes = $this->nodeStorage->loadByProperties($properties);
    /** @var \Drupal\node\NodeInterface|null $node */
    $node = $nodes ? reset($nodes) : NULL;

    if (!$node instanceof NodeInterface) {
      $node = $this->nodeStorage->create([
        'type' => $bundle,
        'title' => $title,
        'status' => 1,
      ]);
    }
    else {
      $node->setTitle($title);
      $node->setPublished(TRUE);
    }

    return $node;
  }

  /**
   * Reads a JSON file from the FE mock API directory.
   */
  private function readJson(string $name): array {
    $path = DRUPAL_ROOT . '/vue/public/mock-api/' . $name . '.json';
    if (!is_file($path) || !is_readable($path)) {
      return [];
    }

    $data = Json::decode((string) file_get_contents($path));
    return is_array($data) ? $data : [];
  }

  /**
   * Sets a formatted text field.
   */
  private function setFormattedTextField(NodeInterface $node, string $field_name, string $value): void {
    $node->set($field_name, [
      'value' => $value,
      'format' => 'plain_text',
    ]);
  }

  /**
   * Sets a link field with internal/external URL normalization.
   */
  private function setLinkField(NodeInterface $node, string $field_name, string $url): void {
    if ($url === '') {
      $node->set($field_name, NULL);
      return;
    }

    $uri = $url;
    if (str_starts_with($url, '#')) {
      $uri = 'internal:' . $url;
    }
    elseif (str_starts_with($url, '/')) {
      $uri = 'internal:' . $url;
    }

    $node->set($field_name, ['uri' => $uri]);
  }

}
