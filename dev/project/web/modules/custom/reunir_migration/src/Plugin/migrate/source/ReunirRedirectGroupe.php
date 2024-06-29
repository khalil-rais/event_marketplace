<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_redirect_groupe",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirRedirectGroupe extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {

    $query = $this->select('catalogue_etablissement', 'n')->distinct();

    $query->fields('n', [
      'groupe_id'
    ]);    
    $query->fields('catalogue_groupe',['slug' ]);    
    $query->isNotNull('n.groupe_id');
    $query->condition('n.groupe_id', '', '<>');
    $query->leftJoin('catalogue_groupe', 'catalogue_groupe','catalogue_groupe.id = n.groupe_id');

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    /*
'pdf',
      'slug',
    ]);    
    $query->fields('catalogue_dossier',['num_dossier']);

    */
    $fields = [
      'slug' => $this->t('Slug'),
      'groupe_id' => $this->t('Groupe id'),
    ];
    return $fields;
  }

/*



        'country_code' => [
          'type' => 'varchar',
          'length' => 2,
        ],
        'administrative_area' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'locality' => [
          'type' => 'varchar',
          'length' => 255,
        ],

        

        'sorting_code' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'address_line3' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'organization' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'given_name' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'additional_name' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'family_name' => [
          'type' => 'varchar',
          'length' => 255,
        ],


*/

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['groupe_id']['type'] = 'integer';
    return $ids;
  }

}