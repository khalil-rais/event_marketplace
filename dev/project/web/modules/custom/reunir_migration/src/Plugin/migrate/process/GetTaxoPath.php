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
 *   id = "get_taxo_path"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_tags:
 *   plugin: get_taxo_path
 *   source: tags
 * @endcode
 *
 */
class GetTaxoPath extends ProcessPluginBase {
  /**
   * Assign the roles to the user during the user migration action.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Extract the term id.
    if (!empty($row->getSourceProperty('tid'))){
      // Connect to the database
      \Drupal\Core\Database\Database::setActiveConnection('migrate');
      $db = \Drupal\Core\Database\Database::getConnection();

      // Prepare the request
      $query = $db->select('url_alias', 'url_alias');
      $query->fields('url_alias', ['alias']);
      $query->condition('url_alias.source', 'taxonomy/term/' . $row->getSourceProperty('tid'));

      // Execute the request
      $url_alias = $query->distinct()->execute()->fetchAll();
      // Stop the connection
      \Drupal\Core\Database\Database::setActiveConnection();
      foreach ($url_alias as $val){
        return $val->alias;
      }
    }
    else{
      // No pat is found, we return empty string.
      return '';
    }
  }
}
