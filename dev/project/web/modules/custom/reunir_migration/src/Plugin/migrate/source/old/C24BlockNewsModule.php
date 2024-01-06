<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_news_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockNewsModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])
      ->fields('field_data_field_news_count_desktop',['field_news_count_desktop_value'])
      ->fields('field_data_field_news_count_mobile',['field_news_count_mobile_value'])
      ->fields('field_data_field_news_type',['field_news_type_value'])

      ->fields('field_data_field_news_title',['field_news_title_value','field_news_title_format'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');
    $query->leftJoin('field_data_field_news_count_desktop', 'field_data_field_news_count_desktop',
      'bean.bid = field_data_field_news_count_desktop.entity_id');
    $query->leftJoin('field_data_field_news_count_mobile', 'field_data_field_news_count_mobile',
      'bean.bid = field_data_field_news_count_mobile.entity_id');
    $query->leftJoin('field_data_field_news_title', 'field_data_field_news_title',
      'bean.bid = field_data_field_news_title.entity_id');
    $query->leftJoin('field_data_field_news_type', 'field_data_field_news_type',
      'bean.bid = field_data_field_news_type.entity_id');
    $query->condition('bean.type', 'news_module');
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
