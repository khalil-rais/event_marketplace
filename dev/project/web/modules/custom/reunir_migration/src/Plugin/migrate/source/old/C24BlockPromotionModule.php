<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_promotion_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockPromotionModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])

     // ->fields('field_data_field_pm_boxes',['field_pm_boxes_value'])
      ->fields('field_data_field_pm_title',['field_pm_title_value','field_pm_title_format'])


    ;

    $query->leftJoin('block','block','bean.bid = block.bid');
    //$query->leftJoin('field_data_field_field_pm_boxes', 'field_data_field_field_pm_boxes',
    //  'bean.bid = field_data_field_field_pm_boxes.entity_id');
    $query->leftJoin('field_data_field_pm_title', 'field_data_field_pm_title',
      'bean.bid = field_data_field_pm_title.entity_id');

    $query->condition('bean.type', 'promotion_module');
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


    // Fetching the parargraphs attached to the block.
    // Special processing required as they are multiple.
    $query = $this->select('field_data_field_pm_boxes', 'prgrph')
      ->fields('prgrph',['field_pm_boxes_value']);
    $query->condition('prgrph.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = ['value' => $values['field_pm_boxes_value']];
      }
    }
    $row->setSourceProperty('field_pm_boxes', $tags_list);
    $row->setDestinationProperty('field_pm_boxes', $row->getSourceProperty('field_pm_boxes'));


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
      'field_data_field_pm_title_value' => $this->t('Pm Title Value'),
      'field_data_field_pm_title_format' => $this->t('Pm Format Value'),
      'field_pm_boxes_value' => $this->t('Pm Boxes'),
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
