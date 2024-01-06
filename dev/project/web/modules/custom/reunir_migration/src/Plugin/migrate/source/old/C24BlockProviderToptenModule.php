<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_provider_topten_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockProviderToptenModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])

      ->fields('field_data_field_dm_provider_tt_type',['field_dm_provider_tt_type_value'])
      ->fields('field_data_field_dm_provider_tt_eco',['field_dm_provider_tt_eco_value'])
      ->fields('field_data_field_dm_provider_tt_headline',['field_dm_provider_tt_headline_value'])
      ->fields('field_data_field_dm_provider_tt_helplabel',['field_dm_provider_tt_helplabel_value'])
      ->fields('field_data_field_dm_provider_tt_helptext',['field_dm_provider_tt_helptext_value','field_dm_provider_tt_helptext_format'])
      ->fields('field_data_field_dm_provider_tt_mode',['field_dm_provider_tt_mode_value'])
      ->fields('field_data_field_dm_settings',['field_dm_settings_value'])
      ->fields('field_data_field_dm_provider_tt_month',['field_dm_provider_tt_month_value'])
      ->fields('field_data_field_dm_provider_tt_product',['field_dm_provider_tt_product_value'])
      ->fields('field_data_field_dm_provider_tt_ss',['field_dm_provider_tt_ss_value'])
      ->fields('field_data_field_dm_provider_tt_sb',['field_dm_provider_tt_sb_value'])
      ->fields('field_data_field_dm_provider_tt_spn',['field_dm_provider_tt_spn_value'])
      ->fields('field_data_field_dm_provider_tt_sorting',['field_dm_provider_tt_sorting_value'])
      ->fields('field_data_field_dm_provider_tt_title',['field_dm_provider_tt_title_value','field_dm_provider_tt_title_format'])
      ->fields('field_data_field_dm_provider_tt_year',['field_dm_provider_tt_year_value'])
    ;

    $query->leftJoin('block','block','bean.bid = block.bid');
    $query->leftJoin('field_data_field_dm_provider_tt_type', 'field_data_field_dm_provider_tt_type',
      'bean.bid = field_data_field_dm_provider_tt_type.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_eco', 'field_data_field_dm_provider_tt_eco',
      'bean.bid = field_data_field_dm_provider_tt_eco.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_headline', 'field_data_field_dm_provider_tt_headline',
      'bean.bid = field_data_field_dm_provider_tt_headline.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_helplabel', 'field_data_field_dm_provider_tt_helplabel',
      'bean.bid = field_data_field_dm_provider_tt_helplabel.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_helptext', 'field_data_field_dm_provider_tt_helptext',
      'bean.bid = field_data_field_dm_provider_tt_helptext.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_mode', 'field_data_field_dm_provider_tt_mode',
      'bean.bid = field_data_field_dm_provider_tt_mode.entity_id');
    $query->leftJoin('field_data_field_dm_settings', 'field_data_field_dm_settings',
      'bean.bid = field_data_field_dm_settings.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_month', 'field_data_field_dm_provider_tt_month',
      'bean.bid = field_data_field_dm_provider_tt_month.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_product', 'field_data_field_dm_provider_tt_product',
      'bean.bid = field_data_field_dm_provider_tt_product.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_ss', 'field_data_field_dm_provider_tt_ss',
      'bean.bid = field_data_field_dm_provider_tt_ss.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_sb', 'field_data_field_dm_provider_tt_sb',
      'bean.bid = field_data_field_dm_provider_tt_sb.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_spn', 'field_data_field_dm_provider_tt_spn',
      'bean.bid = field_data_field_dm_provider_tt_spn.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_sorting', 'field_data_field_dm_provider_tt_sorting',
      'bean.bid = field_data_field_dm_provider_tt_sorting.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_title', 'field_data_field_dm_provider_tt_title',
      'bean.bid = field_data_field_dm_provider_tt_title.entity_id');
    $query->leftJoin('field_data_field_dm_provider_tt_year', 'field_data_field_dm_provider_tt_year',
      'bean.bid = field_data_field_dm_provider_tt_year.entity_id');

    $query->condition('bean.type', 'provider_topten_module');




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
      'field_data_field_dm_provider_tt_type_value' => $this->t('Content Type'),
      'field_data_field_dm_provider_tt_eco_value' => $this->t('Eco'),
      'field_data_field_dm_provider_tt_headline_value' => $this->t('Headline'),
      'field_data_field_dm_provider_tt_helplabel_value' => $this->t('Helptext Label'),
      'field_data_field_dm_provider_tt_helptext_value' => $this->t('Helptext'),
      'field_data_field_dm_provider_tt_mode_value' => $this->t('Mode'),
      'field_data_field_dm_settings_value' => $this->t('Module-Settings'),
      'field_data_field_dm_provider_tt_month_value' => $this->t('Month'),
      'field_data_field_dm_provider_tt_product_value' => $this->t('Product'),
      'field_data_field_dm_provider_tt_ss_value' => $this->t('Month'),
      'field_data_field_dm_provider_tt_sb_value' => $this->t('Show Bonuses'),
      'field_data_field_dm_provider_tt_spn_value' => $this->t('Show Provider Name'),
      'field_data_field_dm_provider_tt_sorting_value' => $this->t('Sorting'),
      'field_dm_provider_tt_title_value' => $this->t('Title Value'),
      'field_dm_provider_tt_title_format' => $this->t('Title Format'),
      'field_data_field_dm_provider_tt_year' => $this->t('Year'),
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
