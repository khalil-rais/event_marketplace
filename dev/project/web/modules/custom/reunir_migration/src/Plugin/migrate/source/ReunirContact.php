<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_contact",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirContact extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('catalogue_contact', 'n')->distinct();

    $query->fields('n', [
      'id',
      'etablissement_id',
      'nom_prenom',
      'telephone', 
      'portable',
      'email',
      'fax',
    ]);
    //$query->fields('catalogue_typecontact',['id']);
    $query->addField('catalogue_typecontact','id','catalogue_typecontact_id');
    $query->leftJoin('catalogue_typecontact', 'catalogue_typecontact','catalogue_typecontact.id = n.type_id');
    
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {


    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    $fields = [
      'nom_prenom' => $this->t('Nom et Prénom'),
      'catalogue_typecontact_id' => $this->t('Poste'),
    ];
    return $fields;
  }
  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['id']['type'] = 'integer';
    return $ids;
  }

}