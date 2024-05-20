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
 *   id = "extract_editor_entities"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_tags:
 *   plugin: extract_editor_entities
 *   source: tags
 * @endcode
 *
 */
class ReunirExtractEditorEntities extends ProcessPluginBase {
  /**
   * Assign the roles to the user during the user migration action.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if(count($value) == 2 && is_array($value[0]) && is_array($value[1])){
      $merged_value = array_merge([$value[0]], $value[1]);
    }
    else{
      $merged_value = $value;
    }
    $merged_paragraph = [];
    foreach($merged_value as $item){
      if (
        isset($item[0]) &&
        isset($item[1]) &&
        is_string($item[0]) &&
        is_string($item[1])
      ){
        $merged_paragraph []= [
          'target_id' => $item[0], 
          'target_revision_id' => $item[1]
        ];
      }
      elseif (is_array($item)){
        foreach($item as $subItem){
          if (
            isset($subItem[0]) &&
            isset($subItem[1]) &&
            is_string($subItem[0]) &&
            is_string($subItem[1])
          ){
            $merged_paragraph []= [
              'target_id' => $subItem[0],
              'target_revision_id' => $subItem[1]
            ];
          }
        }
      }
    }
    return $merged_paragraph;
  }
}

