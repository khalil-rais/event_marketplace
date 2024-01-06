<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_comp_city_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockCompCityModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])
      ->fields('field_data_field_comp_city_display_type',['field_comp_city_display_type_value'])

      ->fields('field_data_field_comp_city_display_type',['field_comp_city_display_type_value'])
      ->fields('field_data_field_comp_city_map_size',['field_comp_city_map_size_value'])
      ->fields('field_data_field_comp_city_selected_product',['field_comp_city_selected_product_value'])
      ->fields('field_data_field_comp_city_title',['field_comp_city_title_value','field_comp_city_title_format'])
      ->fields('field_data_field_comp_city_text',['field_comp_city_text_value','field_comp_city_text_format'])

    ;

    $query->leftJoin('block','block','bean.bid = block.bid');

    $query->leftJoin('field_data_field_comp_city_display_type', 'field_data_field_comp_city_display_type',
      'bean.bid = field_data_field_comp_city_display_type.entity_id');
    $query->leftJoin('field_data_field_comp_city_map_size', 'field_data_field_comp_city_map_size',
      'bean.bid = field_data_field_comp_city_map_size.entity_id');
    $query->leftJoin('field_data_field_comp_city_selected_product', 'field_data_field_comp_city_selected_product',
      'bean.bid = field_data_field_comp_city_selected_product.entity_id');
    $query->leftJoin('field_data_field_comp_city_title', 'field_data_field_comp_city_title',
      'bean.bid = field_data_field_comp_city_title.entity_id');
    $query->leftJoin('field_data_field_comp_city_text', 'field_data_field_comp_city_text',
      'bean.bid = field_data_field_comp_city_text.entity_id');

    $query->condition('bean.type', 'comp_city_module');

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

      'field_comp_city_display_type_value' => $this->t('Display-Type'),
      'field_comp_city_map_size_value' => $this->t('Map-Size'),
      'field_comp_city_selected_product_value' => $this->t('Selected-Product'),
      'field_comp_city_title_value' => $this->t('Title Value'),
      'field_comp_city_title_format' => $this->t('Title Format'),
      'field_data_field_comp_city_value' => $this->t('Text Value'),
      'field_data_field_comp_city_format' => $this->t('Text Value'),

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
