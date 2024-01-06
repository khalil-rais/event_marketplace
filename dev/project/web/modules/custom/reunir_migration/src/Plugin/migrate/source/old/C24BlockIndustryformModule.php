<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_industryform_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockIndustryformModule extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('bean', 'bean')
      ->fields('bean',['bid', 'delta', 'label', 'uid','created','changed'])
      ->fields('block',['title'])
    ;
    $query->leftJoin('block','block','bean.bid = block.bid');
    $query->condition('bean.type', 'industryform_module');


    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {

    // Fetching the taxonomy. Special processing required as they are multiple.
    $query = $this->select('field_data_field_dm_industryform_product', 'tags')
      ->fields('tags');
    $query->condition('tags.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = $values['field_dm_industryform_product_tid'];
      }
    }
    $row->setSourceProperty('field_dm_industryform_product_tid', $tags_list);
    $row->setDestinationProperty('field_dm_industryform_product', $row->getSourceProperty('field_dm_industryform_product_tid'));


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
      'field_dm_industryform_product_tid' => $this->t('Product ID'),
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
