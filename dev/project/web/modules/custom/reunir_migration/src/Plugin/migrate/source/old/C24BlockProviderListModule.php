<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_providerlist_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockProviderListModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])


      ->fields('field_data_field_dm_settings',['field_dm_settings_value'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');

    $query->leftJoin('field_data_field_dm_settings', 'field_data_field_dm_settings',
      'bean.bid = field_data_field_dm_settings.entity_id');


    $query->condition('bean.type', 'providerlist_module');




    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    // Fetching the parargraphs attached to the block.
    // Special processing required as they are multiple.
    $query = $this->select('field_data_field_provider_blacklist', 'prgrph')
      ->fields('prgrph',['field_provider_blacklist_value']);
    $query->condition('prgrph.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = ['value' => $values['field_provider_blacklist_value']];
      }
    }
    $row->setSourceProperty('field_provider_blacklist', $tags_list);
    $row->setDestinationProperty('field_provider_blacklist', $row->getSourceProperty('field_provider_blacklist_target_id'));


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
      'field_data_field_dm_settings_value' => $this->t('Module-Settings'),
      'field_provider_blacklist_value' => $this->t('Blacklisted Provider'),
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
