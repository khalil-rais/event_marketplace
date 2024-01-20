<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_salle",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirSalle extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('catalogue_salle', 'n')->distinct();

    $query->fields('n', [
      'id',
      'lettre',
      'nom',
      'surface',
      'capacite_theatre',
      'capacite_classe',
      'capacite_u',
      'capacite_banquet',
      'capacite_cocktail',
    ]);
    //$query->condition('n.fiche_id', ['9379'], 'IN');
    
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    // Order the text depending on the venue type.
    $max_capacite = 0;
    $min_capacite = 0;
    $type_capacites = [
      'capacite_theatre',
      'capacite_classe',
      'capacite_u',
      'capacite_banquet',
      'capacite_cocktail',
    ];
    foreach($type_capacites as $capacite_item){
      if (!empty($row->getSourceProperty($capacite_item))){
        $max_capacite = max($max_capacite, $row->getSourceProperty($capacite_item));                
        $min_capacite = min($min_capacite, $row->getSourceProperty($capacite_item));                
      }
    }
    
    $row->setSourceProperty('capacite', $min_capacite . ' - ' . $max_capacite);
    $row->setDestinationProperty('capacite', $row->getSourceProperty('capacite'));


    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    $fields = [
      'id' => $this->t('Identifian'),
      'lettre' => $this->t('Code'),
      'nom' => $this->t('Libellé Espace'),
      'surface' => $this->t('Surfaces M2'),
      'capacite' => $this->t('Places'),
    ];
    return $fields;
  }
  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['id']['type'] = 'integer';
    return $ids;
  }

}