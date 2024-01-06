<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_media_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockMediaModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])
      ->fields('field_data_field_media_apply_hover',['field_media_apply_hover_value'])
      //->fields('field_data_field_media_mod_items',['field_media_mod_items_value'])
      ->fields('field_data_field_media_mod_title_d',['field_media_mod_title_d_value','field_media_mod_title_d_format'])
      ->fields('field_data_field_media_mod_title_m',['field_media_mod_title_m_value','field_media_mod_title_m_format'])
      ->fields('field_data_field_media_mod_vt_d',['field_media_mod_vt_d_value'])
      ->fields('field_data_field_media_mod_vt_m',['field_media_mod_vt_m_value'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');
    $query->leftJoin('field_data_field_media_apply_hover', 'field_data_field_media_apply_hover',
      'bean.bid = field_data_field_media_apply_hover.entity_id');
    //$query->leftJoin('field_data_field_media_mod_items', 'field_data_field_media_mod_items',
      //'bean.bid = field_data_field_media_mod_items.entity_id');
    $query->leftJoin('field_data_field_media_mod_title_d', 'field_data_field_media_mod_title_d',
            'bean.bid = field_data_field_media_mod_title_d.entity_id');
    $query->leftJoin('field_data_field_media_mod_title_m', 'field_data_field_media_mod_title_m',
      'bean.bid = field_data_field_media_mod_title_m.entity_id');
    $query->leftJoin('field_data_field_media_mod_vt_d', 'field_data_field_media_mod_vt_d',
      'bean.bid = field_data_field_media_mod_vt_d.entity_id');
    $query->leftJoin('field_data_field_media_mod_vt_m', 'field_data_field_media_mod_vt_m',
      'bean.bid = field_data_field_media_mod_vt_m.entity_id');
    $query->condition('bean.type', 'media_module');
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
    $query = $this->select('field_data_field_media_mod_items', 'prgrph')
      ->fields('prgrph',['field_media_mod_items_value']);
    $query->condition('prgrph.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = ['value' => $values['field_media_mod_items_value']];
      }
    }
    $row->setSourceProperty('field_media_mod_items', $tags_list);
    $row->setDestinationProperty('field_media_mod_items', $row->getSourceProperty('field_couns_filter_cat_target_id'));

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
      'field_media_apply_hover_value' => $this->t('Apply hover effect'),
      'field_media_mod_items' => $this->t('Content'),
      'field_media_mod_title_d_value' => $this->t('Title'),
      'field_media_mod_title_m_value' => $this->t('Title'),
      'field_media_mod_vt_d_value' => $this->t('View-Type'),
      'field_media_mod_vt_m_value' => $this->t('View-Type'),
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
