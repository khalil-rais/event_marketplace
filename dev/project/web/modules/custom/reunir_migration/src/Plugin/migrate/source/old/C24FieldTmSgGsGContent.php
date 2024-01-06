<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_field_tm_sg_gs_g_content",
*   source_module = "c24_migrate",
 * )
 */
class C24FieldTmSgGsGContent extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('field_data_field_tm_sg_gs_g_content', 'multifield')
      ->fields('multifield')

    ;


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
      'field_tm_sg_gs_g_content_id' => $this->t('Multifield ID'),
      'field_tm_sg_gs_g_content_field_tm_gs_title_value' => $this->t('Title Value'),
      'field_tm_sg_gs_g_content_field_tm_gs_title_format' => $this->t('Title Format'),
      'field_tm_sg_gs_g_content_field_tm_gs_subtitle_value' => $this->t('Subtitle Value'),
      'field_tm_sg_gs_g_content_field_tm_gs_subtitle_format' => $this->t('Subtitle Format'),
      'field_tm_sg_gs_g_content_field_tm_gs_content_value' => $this->t('Content Value'),
      'field_tm_sg_gs_g_content_field_tm_gs_content_format' => $this->t('Content Format'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['field_tm_sg_gs_g_content_id']['type'] = 'integer';
    return $ids;
  }


}
