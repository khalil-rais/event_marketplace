<?php

namespace Drupal\c24_migration\Plugin\migrate\process;

use Drupal\migrate\MigrateException;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;
use Drupal\node\Entity\Node;
use Drupal\user\Entity\Role;





/**
 * Perform custom value transformations.
 *
 * @MigrateProcessPlugin(
 *   id = "get_media_dest"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_tags:
 *   plugin: get_media_dest
 *   source: field_img_set
 * @endcode
 *
 */
class GetMediaDest extends ProcessPluginBase {
  /**
   * Assign the roles to the user during the user migration action.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Extract the term id.
    if (!empty($row->getSourceProperty('item_id'))){
      // Connect to the database
      \Drupal\Core\Database\Database::setActiveConnection('mariadb');
      $db = \Drupal\Core\Database\Database::getConnection();

      $item_id = $row->getSourceProperty('item_id');

      $query =  $db->select('migrate_map_c24_media_field_img_set_img', 'media')
        ->fields('media')
        ->fields('media__field_media_image',['field_media_image_target_id']);

      $query->leftJoin('media__field_media_image', 'media__field_media_image',
        'media.destid1 = media__field_media_image.entity_id');
      $query->condition('media.sourceid1', $item_id);

      // Execute the request
      $meda_id = $query->distinct()->execute()->fetchAll();
      // Stop the connection
      \Drupal\Core\Database\Database::setActiveConnection();
      foreach ($meda_id as $val){
        return $val->field_media_image_target_id;
      }
    }
    else{
      // No pat is found, we return empty string.
      return '';
    }
  }
}
