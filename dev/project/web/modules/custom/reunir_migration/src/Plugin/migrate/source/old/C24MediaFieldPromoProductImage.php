<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_media_field_promo_product_image",
*   source_module = "c24_migrate",
 * )
 */
class C24MediaFieldPromoProductImage extends SqlBase {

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
    $query = $this->select('field_data_field_promo_product_image', 'fimg')
      ->fields('fimg')
      ->fields('file_managed',['uid'])
      ->fields('file_managed',['status'])
      ->fields('file_managed',['timestamp']);
    $query->leftJoin('file_managed', 'file_managed',
      'fimg.field_promo_product_image_fid = file_managed.fid');
/*
 Typical Query:
  select
  field_data_field_promo_product_image.*,
  file_managed.uid
  from
  field_data_field_promo_product_image
    left join
  file_managed
    on
  field_data_field_promo_product_image.field_promo_product_image_fid = file_managed.fid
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
      'field_promo_product_image_fid' => $this->t('File ID'),
      'uid' => $this->t('The {users}.uid who added the file. If set to 0, this file was added by an anonymous user.'),
      'status' => $this->t('The published status of a file.'),
      'timestamp' => $this->t('The time that the file was added.'),
      'bundle' => $this->t('Media Bundle'),
      'entity_id' => $this->t('Media id'),
      'field_promo_product_image_alt' => $this->t('Media Alt'),
      'field_promo_product_image_title' => $this->t('Media Title'),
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
