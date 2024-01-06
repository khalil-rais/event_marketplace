<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_managed_files",
*   source_module = "c24_migrate",
 * )
 */
class C24ManagedFiles extends SqlBase {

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
    $query = $this->select('file_managed', 'fm')
      ->fields('fm')
      ->fields('field_data_field_file_image_alt_text',['field_file_image_alt_text_value'])
      ->fields('field_data_field_file_image_title_text',['field_file_image_title_text_value'])
      ->fields('field_data_field_hide_file_in_lists',['field_hide_file_in_lists_value']);
      //->fields('field_data_field_file_structure_tags',['field_file_structure_tags_tid']);
    $query->leftJoin('field_data_field_file_image_alt_text', 'field_data_field_file_image_alt_text',
        'fm.fid = field_data_field_file_image_alt_text.entity_id');
    $query->leftJoin('field_data_field_file_image_title_text', 'field_data_field_file_image_title_text',
        'fm.fid = field_data_field_file_image_title_text.entity_id');
    $query->leftJoin('field_data_field_hide_file_in_lists', 'field_data_field_hide_file_in_lists',
        'fm.fid = field_data_field_hide_file_in_lists.entity_id');
    $query->orderBy('fm.timestamp');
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

    // Fetching the taxonomy. Special processing required as they are multiple.
    $query = $this->select('field_data_field_file_structure_tags', 'tags')
      ->fields('tags');
    $query->condition('tags.entity_id', $row->getSourceProperty('fid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = $values['field_file_structure_tags_tid'];
      }
    }
    $row->setSourceProperty('field_file_structure_tags_tid', $tags_list);
    $row->setDestinationProperty('field_file_structure_tags', $row->getSourceProperty('field_file_structure_tags_tid'));

    // Compute the filepath property, which is a physical representation of
    // the URI relative to the Drupal root.
    $path = str_replace(['public:/', 'private:/', 'temporary:/'], [$this->publicPath, $this->privatePath, $this->temporaryPath], $row->getSourceProperty('uri'));
    // At this point, $path could be an absolute path or a relative path,
    // depending on how the scheme's variable was set. So we need to shear out
    // the source_base_path in order to make them all relative.
    $path = str_replace($this->configuration['constants']['source_base_path'], NULL, $path);
    //dump($row->getSource());


    $row->setSourceProperty('filepath', $path);
    $row->setDestinationProperty('type', $row->getSourceProperty('type'));
    $row->setDestinationProperty('uid', $row->getSourceProperty('uid'));
    $row->setDestinationProperty('field_image_alt_text', $row->getSourceProperty('field_image_alt_text'));
    $row->setDestinationProperty('field_image_title_text', $row->getSourceProperty('field_image_title_text'));
    // Transforming the source into boolean.
    $field_hide_file_in_lists = $row->getSourceProperty('field_hide_file_in_lists');
    if (empty($field_hide_file_in_lists) || $field_hide_file_in_lists !== true){
      $field_hide_file_in_lists = false;
    }
    else{
      $field_hide_file_in_lists = true;
    }
    $row->setSourceProperty('field_hide_file_in_lists', $field_hide_file_in_lists);
    $row->setDestinationProperty('field_hide_file_in_lists', $row->getSourceProperty('field_hide_file_in_lists'));

    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'fid' => $this->t('File ID'),
      'uid' => $this->t('The {users}.uid who added the file. If set to 0, this file was added by an anonymous user.'),
      'filename' => $this->t('File name'),
      'filepath' => $this->t('File path'),
      'filemime' => $this->t('File MIME Type'),
      'status' => $this->t('The published status of a file.'),
      'timestamp' => $this->t('The time that the file was added.'),
      'field_file_image_alt_text_value' => $this->t('Alt Text'),
      'field_hide_file_in_lists_value' => $this->t('Hide From List'),
      'field_file_structure_tags_tid' => $this->t('Structure-Tags'),
      'field_file_image_title_text_value' => $this->t('Title Text'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['fid']['type'] = 'integer';
    return $ids;
  }


}
