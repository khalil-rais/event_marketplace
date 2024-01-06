<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_counselor_list_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockCounselorListModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])
      ->fields('field_data_field_couns_header',['field_couns_header_value','field_couns_header_format'])
      ->fields('field_data_field_couns_item_style',['field_couns_item_style_value'])
      ->fields('field_data_field_couns_style_vt_d',['field_couns_style_vt_d_value'])
      ->fields('field_data_field_couns_style_vt_m',['field_couns_style_vt_m_value'])
      ->fields('field_data_field_couns_acc_title_m',['field_couns_acc_title_m_value'])
      ->fields('field_data_field_couns_acc_title_m',['field_couns_acc_title_m_format'])
      ->fields('field_data_field_couns_filter_type',['field_couns_filter_type_value'])
      ->fields('field_data_field_couns_list_settings',['field_couns_list_settings_value'])
      ->fields('field_data_field_couns_list_show_link',['field_couns_list_show_link_value'])
      ->fields('field_data_field_couns_list_link',['field_couns_list_link_url'])
      ->fields('field_data_field_couns_list_link',['field_couns_list_link_title'])
      ->fields('field_data_field_couns_list_link',['field_couns_list_link_attributes'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');

    $query->leftJoin('field_data_field_couns_header', 'field_data_field_couns_header',
            'bean.bid = field_data_field_couns_header.entity_id');

    $query->leftJoin('field_data_field_couns_item_style', 'field_data_field_couns_item_style',
            'bean.bid = field_data_field_couns_item_style.entity_id');

    $query->leftJoin('field_data_field_couns_style_vt_d', 'field_data_field_couns_style_vt_d',
            'bean.bid = field_data_field_couns_style_vt_d.entity_id');

    $query->leftJoin('field_data_field_couns_acc_title_d', 'field_data_field_couns_acc_title_d',
            'bean.bid = field_data_field_couns_acc_title_d.entity_id');

    $query->leftJoin('field_data_field_couns_style_vt_m', 'field_data_field_couns_style_vt_m',
            'bean.bid = field_data_field_couns_style_vt_m.entity_id');

    $query->leftJoin('field_data_field_couns_acc_title_m', 'field_data_field_couns_acc_title_m',
            'bean.bid = field_data_field_couns_acc_title_m.entity_id');

    $query->leftJoin('field_data_field_couns_filter_type', 'field_data_field_couns_filter_type',
            'bean.bid = field_data_field_couns_filter_type.entity_id');

    $query->leftJoin('field_data_field_couns_list_settings', 'field_data_field_couns_list_settings',
            'bean.bid = field_data_field_couns_list_settings.entity_id');

    $query->leftJoin('field_data_field_couns_list_show_link', 'field_data_field_couns_list_show_link',
            'bean.bid = field_data_field_couns_list_show_link.entity_id');

    $query->leftJoin('field_data_field_couns_list_link', 'field_data_field_couns_list_link',
        'bean.bid = field_data_field_couns_list_link.entity_id');
    $query->condition('bean.type', 'counselor_list_module');


/*    $query->leftJoin('field_data_field_file_image_alt_text', 'field_data_field_file_image_alt_text',
        'fm.fid = field_data_field_file_image_alt_text.entity_id');
    $query->leftJoin('field_data_field_file_image_title_text', 'field_data_field_file_image_title_text',
        'fm.fid = field_data_field_file_image_title_text.entity_id');
    $query->leftJoin('field_data_field_hide_file_in_lists', 'field_data_field_hide_file_in_lists',
        'fm.fid = field_data_field_hide_file_in_lists.entity_id');
    $query->orderBy('fm.timestamp');*/
/*
 Typical Query:

select

bean.bid,
bean.delta,
bean.label,
block.title,

field_data_field_couns_item_style.field_couns_item_style_value,
field_data_field_couns_style_vt_d.field_couns_style_vt_d_value,
field_data_field_couns_style_vt_m.field_couns_style_vt_m_value,
field_data_field_couns_acc_title_m.field_couns_acc_title_m_value,
field_data_field_couns_acc_title_m.field_couns_acc_title_m_format,
field_data_field_couns_filter_type.field_couns_filter_type_value,
field_data_field_couns_filter_cat.field_couns_filter_cat_target_id,
field_data_field_couns_filter_product.field_couns_filter_product_target_id,
field_data_field_couns_list_settings.field_couns_list_settings_value,
field_data_field_couns_list_show_link.field_couns_list_show_link_value,
field_data_field_couns_list_link.field_couns_list_link_url,
field_data_field_couns_list_link.field_couns_list_link_title,
field_data_field_couns_list_link.field_couns_list_link_attributes

from bean
left join block
on
bean.bid = block.bid
left join field_data_field_couns_header
on
bean.bid = field_data_field_couns_header.entity_id

left join field_data_field_couns_item_style
on
bean.bid = field_data_field_couns_item_style.entity_id

left join field_data_field_couns_style_vt_d
on
bean.bid = field_data_field_couns_style_vt_d.entity_id

left join field_data_field_couns_acc_title_d
on
bean.bid = field_data_field_couns_acc_title_d.entity_id

left join field_data_field_couns_style_vt_m
on
bean.bid = field_data_field_couns_style_vt_m.entity_id

left join field_data_field_couns_acc_title_m
on
bean.bid = field_data_field_couns_acc_title_m.entity_id

left join field_data_field_couns_filter_type
on
bean.bid = field_data_field_couns_filter_type.entity_id

left join field_data_field_couns_filter_cat
on
bean.bid = field_data_field_couns_filter_cat.entity_id

left join field_data_field_couns_filter_product
on
bean.bid = field_data_field_couns_filter_product.entity_id

left join field_data_field_couns_list_settings
on
bean.bid = field_data_field_couns_list_settings.entity_id

left join field_data_field_couns_list_show_link
on
bean.bid = field_data_field_couns_list_show_link.entity_id

left join field_data_field_couns_list_link
on
bean.bid = field_data_field_couns_list_link.entity_id


where bean.type = 'counselor_list_module'
limit 10;
 *
 */
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {

    // Fetching the taxonomy. Special processing required as they are multiple.
    $query = $this->select('field_data_field_couns_filter_cat', 'tags')
      ->fields('tags');
    $query->condition('tags.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = $values['field_couns_filter_cat_target_id'];
      }
    }
    $row->setSourceProperty('field_couns_filter_cat_target_id', $tags_list);
    $row->setDestinationProperty('field_data_field_couns_filter_cat', $row->getSourceProperty('field_couns_filter_cat_target_id'));

    // Fetching another taxonomy. Special processing required as they are multiple.
    $query = $this->select('field_data_field_couns_filter_product', 'tags')
      ->fields('tags');
    $query->condition('tags.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = $values['field_couns_filter_product_target_id'];
      }
    }
    $row->setSourceProperty('field_couns_filter_product_target_id', $tags_list);
    $row->setDestinationProperty('field_couns_filter_product', $row->getSourceProperty('field_couns_filter_product_target_id'));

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
      'field_couns_header_value' => $this->t('Counselor Header Value'),
      'field_couns_header_format' => $this->t('Counselor Header Format'),
      'field_couns_style_vt_d_value' => $this->t('View-Type Desktop'),
      'field_couns_style_vt_m_value' => $this->t('View-Type Mobile'),
      'field_couns_acc_title_m_value' => $this->t('Title Mobile Value'),
      'field_couns_acc_title_m_format' => $this->t('Title Mobile Format'),
      'field_couns_acc_title_d_value' => $this->t('Title Desktop Value'),
      'field_couns_acc_title_d_format' => $this->t('Title Desktop Format'),
      'field_couns_filter_type_value' => $this->t('Filter-Type'),
      'field_couns_list_settings_value' => $this->t('List Settings'),
      'field_couns_list_show_link_value' => $this->t('Show Link'),
      'field_couns_list_link_url' => $this->t('Link Settings URL'),
      'field_couns_list_link_title' => $this->t('Link Settings Title'),
      'field_couns_list_link_attributes' => $this->t('Link Settings Attributes'),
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
