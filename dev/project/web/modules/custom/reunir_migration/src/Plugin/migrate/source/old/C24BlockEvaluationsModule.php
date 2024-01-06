<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_evaluations_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockEvaluationsModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])


      ->fields('field_data_field_is_default_content',['field_is_default_content_value'])
      ->fields('field_data_field_dm_settings',['field_dm_settings_value'])
      ->fields('field_data_field_provider_id',['field_provider_id_value'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');

    $query->leftJoin('field_data_field_is_default_content', 'field_data_field_is_default_content',
      'bean.bid = field_data_field_is_default_content.entity_id');
    $query->leftJoin('field_data_field_dm_settings', 'field_data_field_dm_settings',
      'bean.bid = field_data_field_dm_settings.entity_id');
    $query->leftJoin('field_data_field_provider_id', 'field_data_field_provider_id',
      'bean.bid = field_data_field_provider_id.entity_id');


    $query->condition('bean.type', 'evaluations_module');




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
      'field_is_default_content_value' => $this->t('Is Default Content'),
      'field_dm_settings_value' => $this->t('Module-Settings'),
      'field_provider_id_value' => $this->t('Provider-ID'),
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
