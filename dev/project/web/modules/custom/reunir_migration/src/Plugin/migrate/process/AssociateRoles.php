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
 *   id = "associate_roles"
 * )
 *
 * To do custom value transformations use the following:
 *
 * @code
 * field_tags:
 *   plugin: associate_roles
 *   source: tags
 * @endcode
 *
 */
class AssociateRoles extends ProcessPluginBase {
  /**
   * Assign the roles to the user during the user migration action.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {

    $role_entity_list = array();
    if (!empty($row->getSourceProperty('roles'))){

      \Drupal\Core\Database\Database::setActiveConnection('migrate');
      $db = \Drupal\Core\Database\Database::getConnection();

      $query = $db->select('role', 'r');
      $query->fields('r', ['name']);
      $query->condition('r.rid', $row->getSourceProperty('roles'), 'IN');


      $role_d7_ids = $query->distinct()->execute()->fetchAll();
      \Drupal\Core\Database\Database::setActiveConnection();

      $d9_roles = [
        'Content editor' => 'content_editor',
        'Dev-Admin' => 'dev_admin',
        'Administrator' => 'administrator',
        'Developer' => 'developer',
        'SEO-Admin' => 'seo_admin',
        'SEO-Publisher' => 'seo_publisher',
        'SEO-Editor' => 'seo_editor',
        'SEO-Viewer' => 'seo_viewer',
      ];

      foreach ($role_d7_ids as $key2 => $val2){
        if (!empty($d9_roles[$val2->name])){
          $role_entity_list[] =  $d9_roles[$val2->name];
        }
      }

      return($role_entity_list);
    }
    else{
      return $value;
    }
  }
}
