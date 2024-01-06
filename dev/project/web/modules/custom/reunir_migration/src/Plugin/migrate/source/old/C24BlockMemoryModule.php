<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_memory_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockMemoryModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])
      ->fields('field_data_field_active_color',['field_active_color_rgb'])
      ->fields('field_data_field_hover_color',['field_hover_color_rgb'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');
    $query->leftJoin('field_data_field_active_color', 'field_data_field_active_color',
      'bean.bid = field_data_field_active_color.entity_id');
    $query->leftJoin('field_data_field_hover_color', 'field_data_field_hover_color',
      'bean.bid = field_data_field_hover_color.entity_id');
    $query->condition('bean.type', 'memory_module');
/*
select

bean.bid,
bean.delta,
bean.label,
block.title,
field_data_field_dm_settings.field_dm_settings_value


from bean
left join block
on
bean.bid = block.bid
left join field_data_field_couns_header
on
bean.bid = field_data_field_couns_header.entity_id

left join field_data_field_dm_settings
on
bean.bid = field_data_field_dm_settings.entity_id
where bean.type = 'linkbox_module'
limit 10;

 */
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    // Fetching the parargraphs attached to the block.
    // Special processing required as they are multiple.
    $query = $this->select('field_data_field_memory_items', 'prgrph')
      ->fields('prgrph',['field_memory_items_value']);
    $query->condition('prgrph.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = ['value' => $values['field_memory_items_value']];
      }
    }
    $row->setSourceProperty('field_memory_items', $tags_list);
    $row->setDestinationProperty('field_memory_items', $row->getSourceProperty('field_memory_items'));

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
      'field_active_color_rgb' => $this->t('Active Color'),
      'field_hover_color_rgb' => $this->t('Hover Color'),
      'field_memory_items_value' => $this->t('Memory-Items'),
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
