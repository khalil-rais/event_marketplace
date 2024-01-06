<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_addons_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockAddonsModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])

      ->fields('field_data_field_dm_settings',['field_dm_settings_value'])
      ->fields('field_data_field_provider_id',['field_provider_id_value'])
      ->fields('field_data_field_dm_addons_title',['field_dm_addons_title_value','field_dm_addons_title_format'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');

    $query->leftJoin('field_data_field_dm_settings', 'field_data_field_dm_settings',
      'bean.bid = field_data_field_dm_settings.entity_id');
    $query->leftJoin('field_data_field_provider_id', 'field_data_field_provider_id',
      'bean.bid = field_data_field_provider_id.entity_id');
    $query->leftJoin('field_data_field_dm_addons_title', 'field_data_field_dm_addons_title',
      'bean.bid = field_data_field_dm_addons_title.entity_id');


    $query->condition('bean.type', 'addons_module');




    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    // Fetching the parargraphs attached to the block.
    // Special processing required as they are multiple.
    $query = $this->select('field_data_field_dm_addons_addons', 'prgrph')
      ->fields('prgrph',['field_dm_addons_addons_value']);
    $query->condition('prgrph.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = ['value' => $values['field_dm_addons_addons_value']];
      }
    }
    $row->setSourceProperty('field_dm_addons_addons', $tags_list);
    $row->setDestinationProperty('field_dm_addons_addons', $row->getSourceProperty('field_dm_addons_addons_target_id'));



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
      'field_dm_addons_addons_value' => $this->t('AddOns'),
      'field_dm_settings_value' => $this->t('Module-Settings'),
      'field_data_field_dm_addons_title_value' => $this->t('Pm Title Value'),
      'field_data_field_dm_addons_title_format' => $this->t('Pm Format Value'),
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
