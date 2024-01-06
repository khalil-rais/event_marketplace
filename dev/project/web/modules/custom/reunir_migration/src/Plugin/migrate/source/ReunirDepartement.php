<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_departement",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirDepartement extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('geo_departement', 'n')->distinct();

    $query->fields('n', [        
      'id',
      'regionId',
      'zipcode',
      'name',
      /*'changed',
      'promote',
      'sticky',
      'uid',*/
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
      'id' => $this->t('Identifiant Departement'),
      'regionId' => $this->t('Region'),
      'zipcode' => $this->t('Zip'),
      'name' => $this->t('Region Label'),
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