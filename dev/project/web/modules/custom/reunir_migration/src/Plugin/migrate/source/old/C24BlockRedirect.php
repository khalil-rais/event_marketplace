<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_redirect",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockRedirect extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])


      ->fields('field_data_field_redirect_active',['field_redirect_active_value'])
      ->fields('field_data_field_redirect_su',['field_redirect_su_value'])
      ->fields('field_data_field_redirect_tu',['field_redirect_tu_value'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');

    $query->leftJoin('field_data_field_redirect_active', 'field_data_field_redirect_active',
      'bean.bid = field_data_field_redirect_active.entity_id');
    $query->leftJoin('field_data_field_redirect_su', 'field_data_field_redirect_su',
      'bean.bid = field_data_field_redirect_su.entity_id');
    $query->leftJoin('field_data_field_redirect_tu', 'field_data_field_redirect_tu',
      'bean.bid = field_data_field_redirect_tu.entity_id');


    $query->condition('bean.type', 'redirect');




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
      'field_redirect_active_value' => $this->t('Active'),
      'field_redirect_su_value' => $this->t('Source-Url'),
      'field_redirect_tu_value' => $this->t('Target-Url'),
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
