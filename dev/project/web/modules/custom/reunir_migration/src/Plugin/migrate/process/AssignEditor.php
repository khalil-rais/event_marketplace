<?php

namespace Drupal\reunir_migration\Plugin\migrate\process;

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
 *   id = "assign_editor"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_tags:
 *   plugin: assign_editor
 *   source: tags
 * @endcode
 *
 */
class AssignEditor extends ProcessPluginBase {
  /**
   * Assign the roles to the user during the user migration action.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {

    $user = user_load_by_name('editeur');
    return $user->id();

  }
}
