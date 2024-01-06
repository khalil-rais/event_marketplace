<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_fueloil",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockFueloil extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])
      ->fields('field_data_field_dm_fueloil_header',['field_dm_fueloil_header_value','field_dm_fueloil_header_format'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');

    $query->leftJoin('field_data_field_dm_fueloil_header', 'field_data_field_dm_fueloil_header',
            'bean.bid = field_data_field_dm_fueloil_header.entity_id');

    $query->condition('bean.type', 'fueloil');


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
    return [
      'bid' => $this->t('Block ID'),
      'delta' => $this->t('Block delta ID'),
      'uid' => $this->t('User Id'),
      'created' => $this->t('Creation Date'),
      'changed' => $this->t('Change Date'),
      'label' => $this->t('Label'),
      'title' => $this->t('Title'),
      'field_couns_item_style_value' => $this->t('File ID'),
      'field_dm_fueloil_header_value' => $this->t('Header Value'),
      'field_dm_fueloil_header_format' => $this->t('Header Format'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['bid']['type'] = 'integer';
    return $ids;
  }


}
