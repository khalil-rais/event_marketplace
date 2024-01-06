<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_pays",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirPays extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('geo_pays', 'n')->distinct();

    $query->fields('n', [        
      'id',
      'nom',
      'iso1',
      'iso2',
      'iso3',
      'synonymes',
      'order',
      /*'uid',*/
    ]);
    //$query->fields('fdb', ['body_value', 'language', 'body_format']);
    //$query->fields('fdfc', ['field_chapo_value']);
    //$query->leftJoin('field_data_title_field', 'frtf', 'frtf.entity_id = n.nid AND frtf.bundle = \'article\' AND frtf.deleted = 0 AND frtf.language = \'fr\'');
    //$query->fields('frtf', ['title_field_value', 'language']);
    //$query->leftJoin('entity_translation', 'et', 'et.entity_id = n.nid AND et.entity_type = \'node\' AND et.language = \'fr\'');
   // $query->fields('frtf', ['title_field_value', 'language']);
    //$query->leftJoin('field_data_body', 'fdb', 'fdb.entity_id = n.nid AND fdb.bundle = \'article\' AND fdb.deleted = 0 AND fdb.language = \'fr\'');
    //$query->leftJoin('field_data_body', 'fdb', 'fdb.entity_id = n.nid');
    //$query->leftJoin('field_data_field_chapo', 'fdfc', 'fdfc.entity_id = n.nid');



    //$query->condition('n.language', 'fr');
    //$query->condition('fdb.bundle', 'article');
    //$query->condition('fdb.deleted', '0');
    //$query->condition('fdfc.bundle', 'article');
    //$query->condition('fdfc.deleted', '0');

    //$query->orderBy('n.nid', 'DESC');
    //$query->range(0,100);
     // echo $query->__toString() . "\n";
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
    $fields = [
      'id' => $this->t('Country Identifier'),
      'nom' => $this->t('Country Label'),
      'iso1' => $this->t('Code iso1'),
      'iso2' => $this->t('Code iso2'),
      'iso3' => $this->t('Code iso3'),
      'synonymes' => $this->t('Synonymes'),
      'order' => $this->t('Order'),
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