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
 *   id = "extract_contact_entities"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_tags:
 *   plugin: extract_contact_entities
 *   source: tags
 * @endcode
 *
 */
class ReunirExtractContactEntities extends ProcessPluginBase {
  /**
   * Assign the roles to the user during the user migration action.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    //var_dump("Level 1");
    //var_dump($value);
    if(
      is_array($value) &&  
      count($value) == 2 &&  
      is_string($value[0]) && 
      is_string($value[1])
      ){

        $merged_value = [
          'target_id' => $value[0], 
          'target_revision_id' => $value[1]
        ];
      }
    else{
      $merged_value = [];
    }
  
    return $merged_value;
  }
}

