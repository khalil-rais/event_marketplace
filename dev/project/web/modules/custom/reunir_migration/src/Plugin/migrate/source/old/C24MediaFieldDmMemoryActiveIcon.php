<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_media_field_dm_memory_active_icon",
*   source_module = "c24_migrate",
 * )
 */
class C24MediaFieldDmMemoryActiveIcon extends SqlBase {

  /**
   * The public file directory path.
   *
   * @var string
   */
  protected $publicPath;

  /**
   * The private file directory path, if any.
   *
   * @var string
   */
  protected $privatePath = "/private";

  /**
   * The temporary file directory path.
   *
   * @var string
   */
  protected $temporaryPath;

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('field_data_field_dm_memory_active_icon', 'fimg')
      ->fields('fimg')
      ->fields('file_managed',['uid'])
      ->fields('file_managed',['status'])
      ->fields('file_managed',['timestamp']);
    $query->leftJoin('file_managed', 'file_managed',
      'fimg.field_dm_memory_active_icon_fid = file_managed.fid');
/*
 Typical Query:
  select
  file_managed.fid,
  file_managed.uid,
  field_data_field_file_image_alt_text.field_file_image_alt_text_value,
  field_data_field_file_image_title_text.field_file_image_title_text_value,
  field_data_field_hide_file_in_lists.field_hide_file_in_lists_value ,
  field_data_field_file_structure_tags.field_file_structure_tags_tid
  from
  file_managed
    left join
  field_data_field_file_image_alt_text
    on
  file_managed.fid = field_data_field_file_image_alt_text.entity_id
    left join
  field_data_field_file_image_title_text
    on
  file_managed.fid = field_data_field_file_image_title_text.entity_id
    left join
  field_data_field_hide_file_in_lists
    on
  file_managed.fid = field_data_field_hide_file_in_lists.entity_id
    left join
  field_data_field_file_structure_tags
    on
  file_managed.fid = field_data_field_file_structure_tags.entity_id
  limit 100;

 *
 */
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    $row->setSourceProperty('bundle', 'image');
    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'field_dm_memory_active_icon_fid' => $this->t('File ID'),
      'uid' => $this->t('The {users}.uid who added the file. If set to 0, this file was added by an anonymous user.'),
      'status' => $this->t('The published status of a file.'),
      'timestamp' => $this->t('The time that the file was added.'),
      'bundle' => $this->t('Media Bundle'),
      'entity_id' => $this->t('Media id'),
      'field_dm_memory_active_icon_alt' => $this->t('Media Alt'),
      'field_dm_memory_active_icon_title' => $this->t('Media Title'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['entity_id']['type'] = 'integer';
    return $ids;
  }


}
