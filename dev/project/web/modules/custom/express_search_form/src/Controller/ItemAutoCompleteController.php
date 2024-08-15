<?php

namespace Drupal\express_search_form\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Drupal\Component\Utility\Xss;
use Drupal\Core\Entity\Element\EntityAutocomplete;

/**
 * Defines a route controller for watches autocomplete form elements.
 */
class ItemAutoCompleteController extends ControllerBase {

  /**
   * The node storage.
   *
   * @var \Drupal\node\NodeStorage
   */
  protected $nodeStorage;

  /**
   * The node storage.
   *
   * @var \Drupal\node\NodeStorage
   */
  protected $taxonomyStorage;

  /**
   * {@inheritdoc}
   */
  public function __construct(EntityTypeManagerInterface $entity_type_manager,
  EntityTypeManagerInterface $taxonomyStorage) {
    $this->nodeStorage = $entity_type_manager->getStorage('node');
    $this->taxonomyStorage = $entity_type_manager->getStorage('taxonomy_term');
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    // Instantiates this form class.
    return new static(
      $container->get('entity_type.manager'),
      $container->get('entity_type.manager')
    );
  }

  /**
   * Handler for autocomplete request.
   */
  public function handleAutocomplete(Request $request) {
    $results = [];
    $input = $request->query->get('q');

    // Get the typed string from the URL, if it exists.
    if (!$input) {
      return new JsonResponse($results);
    }

    $input = Xss::filter($input);

    // Extract cities
    $vid_lists = ['ville', 'departement', 'region'];
    $query = $this->taxonomyStorage->getQuery()
    ->condition('vid', $vid_lists, 'IN')
    ->accessCheck(TRUE)
    ->condition('name', $input, 'CONTAINS')
    ->groupBy('tid')
    ->sort('name', 'ASC')
    ->range(0, 10);

    $ids = $query->execute();
    $taxos = $ids ? $this->taxonomyStorage->loadMultiple($ids) : [];

    foreach ($taxos as $taxo) {
      $label = [
        $taxo->getName()
      ];

      $results[] = [
        'value' => EntityAutocomplete::getEntityLabels([$taxo]),
        // Remove the pin label
        //'label' => '📌 ' . implode(' ', $label),
        'label' => implode(' ', $label),
      ];
    }
    // End of Extract cities.

    // Extract the establishments list
    $query = $this->nodeStorage->getQuery()
      ->condition('type', 'fiche_etablissement')
      ->accessCheck(TRUE)
      ->condition('title', $input, 'CONTAINS')
      ->condition('status', 1)
      ->groupBy('nid')
      ->sort('title', 'ASC')
      ->range(0, 10);

    $ids = $query->execute();
    $nodes = $ids ? $this->nodeStorage->loadMultiple($ids) : [];

    foreach ($nodes as $node) {
      $label = [
        $node->getTitle()
      ];

      $results[] = [
        'value' => EntityAutocomplete::getEntityLabels([$node]),
        //'label' => '<strong>' . implode(' ', $label) . '</strong>',
        // Remove the building label.
        //'label' => '🏢 ' . implode(' ', $label),
        'label' => implode(' ', $label),
      ];
    }
    // End of Extract the establishments list


    return new JsonResponse($results);
  }
}