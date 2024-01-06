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
 *   id = "c24_unserialize_link"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_tags:
 *   plugin: c24_unserialize_link
 *   source: tags
 * @endcode
 *
 */
class C24UnserializeLink extends ProcessPluginBase {
  /**
   * Assign the roles to the user during the user migration action.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (!empty($row->getSourceProperty('attributes'))){
      $attributes = unserialize($row->getSourceProperty('attributes'));
      return $attributes;
    }
    elseif (!empty($value)){
      return unserialize($value);
    }
    else{
      return $value;
    }
  }
}
