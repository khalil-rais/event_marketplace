<?php

namespace Drupal\c24_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "c24_block_product_promotion_module",
*   source_module = "c24_migrate",
 * )
 */
class C24BlockProductPromotionModule extends SqlBase {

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

    $query->condition('bean.type', 'product_promotion_module');

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {

    // Fetching the taxonomy. Special processing required as they are multiple.
    $query = $this->select('field_data_field_product_promo_products', 'tags')
      ->fields('tags');
    $query->condition('tags.entity_id', $row->getSourceProperty('bid'));

    $tags = $query->execute()->fetchAll();
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        $tags_list[] = $values['field_product_promo_products_tid'];
      }
    }
    $row->setSourceProperty('field_product_promo_products_tid', $tags_list);
    $row->setDestinationProperty('field_data_field_product_promo_products', $row->getSourceProperty('field_product_promo_products_tid'));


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
      'field_data_field_product_promo_products_tid' => $this->t('Products'),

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
