<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_contenu_editorial_large",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirContenuEditorialLarge extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('catalogue_contenueditorialtranslation', 'prgrph')
      ->fields('prgrph',['id','texte']);

    $query->fields('catalogue_contenueditorial',['type']);
    $query->leftJoin(
      'catalogue_contenueditorial', 
      'catalogue_contenueditorial', 
      'catalogue_contenueditorial.id = prgrph.model_id'
    );
    $query->condition('catalogue_contenueditorial.type', ['4', '5'], 'IN');
    $query->condition('prgrph.texte', '', '<>');    
   // $query->condition('catalogue_contenueditorial.fiche_id', ['9379'], 'IN');
    $query->orderBy('catalogue_contenueditorial.type', 'ASC');

    $query->distinct();

/*
 select distinct     
 catalogue_contenueditorial.id,     
 catalogue_contenueditorial.fiche_id,   
 catalogue_contenueditorial.type,   
 catalogue_contenueditorialtranslation.id   
  from 
 catalogue_contenueditorial     
 left join     catalogue_contenueditorialtranslation     on      catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id     
 
 where 
 catalogue_contenueditorial.fiche_id = '9379'     
 and catalogue_contenueditorialtranslation.texte != ''
 and     catalogue_contenueditorial.type  in ('4', '5');
    

*/

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    $texte = $row->getSourceProperty('texte');
    if (!empty($texte)){
      $row->setSourceProperty('texte','<h3>Les espaces de réunion</h3>' . $texte);
    }
    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    $fields = [
      'texte' => $this->t('Description'),
      'fiche_id' => $this->t('Identifiant Fiche'),
      'id' => $this->t('Identifiant Contenu'),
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