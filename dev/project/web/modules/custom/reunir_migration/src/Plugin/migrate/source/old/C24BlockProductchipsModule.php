<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_productchips_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockProductchipsModule extends SqlBase {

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

    $query->condition('bean.type', 'productchips_module');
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
where bean.type = 'productchips_module'
limit 10;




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

    // Fetching the taxonomy. Special processing required as they are multiple.
    $query = $this->select('field_data_field_dm_pc_dyn', 'tags')
      ->fields('tags');
    $query->condition('tags.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = $values['field_dm_pc_dyn_tid'];
      }
    }
    $row->setSourceProperty('field_dm_pc_dyn_tid', $tags_list);
    $row->setDestinationProperty('field_data_field_dm_pc_dyn', $row->getSourceProperty('field_dm_pc_dyn_tid'));

    // Fetching another taxonomy. Special processing required as they are multiple.
    $query = $this->select('field_data_field_dm_pc_man', 'tags')
      ->fields('tags');
    $query->condition('tags.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = $values['field_dm_pc_man_tid'];
      }
    }
    $row->setSourceProperty('field_dm_pc_man_tid', $tags_list);
    $row->setDestinationProperty('field_dm_pc_man', $row->getSourceProperty('field_dm_pc_man_tid'));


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
      'field_data_field_news_count_desktop_value' => $this->t('News Count Desktop'),
      'field_data_field_news_count_mobile_value' => $this->t('News Count Mobile'),
      'field_data_field_news_title_value' => $this->t('News Title'),
      'field_news_type_value' => $this->t('News Title'),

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
