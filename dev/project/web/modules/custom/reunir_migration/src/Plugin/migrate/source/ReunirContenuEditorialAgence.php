<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_contenu_editorial_agence",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirContenuEditorialAgence extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('catalogue_contenueditorial', 'n')->distinct();

    $query->fields('n', [        
      'fiche_id',
    ]);
    $query->fields('catalogue_contenueditorialtranslation', [        
      'id',
    ]);
    $query->fields('catalogue_prestataire', [        
      'id',
    ]);

    $query->leftJoin('catalogue_contenueditorialtranslation', 'catalogue_contenueditorialtranslation', 'n.id = catalogue_contenueditorialtranslation.model_id');
    $query->leftJoin('catalogue_prestataire', 'catalogue_prestataire', 'n.fiche_id = catalogue_prestataire.fiche_id');
    $query->leftJoin('catalogue_fiche', 'catalogue_fiche','catalogue_fiche.id = catalogue_prestataire.fiche_id');
    $query->isNotNull('catalogue_prestataire.id');
    $query->condition('catalogue_fiche.display', 1);
//    $query->condition('n.fiche_id', '8204');
    $query->distinct();

/*
 select distinct     
 catalogue_contenueditorial.id,     
 catalogue_contenueditorial.fiche_id,   
 catalogue_contenueditorial.type,   
 catalogue_contenueditorialtranslation.id,     
 catalogue_etablissement.type     
 from 
 catalogue_contenueditorial     
 left join     catalogue_contenueditorialtranslation     on      catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id     
 left join     catalogue_etablissement     on      catalogue_contenueditorial.fiche_id = catalogue_etablissement.fiche_id     
 where 
 catalogue_contenueditorial.fiche_id = '9379'     
 and     catalogue_contenueditorial.type != '1';
    

*/

    //$query->orderBy('n.nid', 'DESC');
    //$query->range(0,100);
     // echo $query->__toString() . "\n";
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    // Fetching the editorial texts attached to a fiche_id
    $query = $this->select('catalogue_contenueditorialtranslation', 'prgrph')
      ->fields('prgrph',['texte']);

    $query->fields('catalogue_contenueditorial',['type']);
    $query->leftJoin(
      'catalogue_contenueditorial', 
      'catalogue_contenueditorial', 
      'prgrph.model_id = catalogue_contenueditorial.id');
    $query->condition('catalogue_contenueditorial.fiche_id', $row->getSourceProperty('fiche_id'));
    $query->condition('catalogue_contenueditorial.type', '1', '<>');

    $tags = $query->execute()->fetchAll();  
    $tags_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        if(isset($values['type'])){
          $tags_list[$values['type']] = [
            'value' => $values['texte']
          ];
        }
      }
    }
    // Order the text depending on the venue type.
    //$type = intval($row->getSourceProperty('type'));
    $tags_list_ordered = [];
    // 1. Presentation
    // 10. Nos services 
    // 14. Nos atouts 
    // 15. Nos références 
    // 16. Notre rayon d'action géographique 
        
    if(isset($tags_list[10]) && !empty($tags_list[10]['value'])){
      $tags_list_ordered [] = [
        'value' => "<h3 class='card-title'>Nos services</h3>" . $tags_list[10]['value'], 
        'format' => 'full_html'
      ];
    }

    if(isset($tags_list[14]) && !empty($tags_list[14]['value'])){
      $tags_list_ordered [] = [
        'value' => "<h3 class='card-title'>Nos atouts</h3>" . $tags_list[14]['value'], 
        'format' => 'full_html'
      ];
    }

    if(isset($tags_list[15]) && !empty($tags_list[15]['value'])){
      $tags_list_ordered [] = [
        'value' => "<h3 class='card-title'>Nos références</h3>" . $tags_list[15]['value'], 
        'format' => 'full_html'
      ];
    }

    if(isset($tags_list[16]) && !empty($tags_list[16]['value'])){
      $tags_list_ordered [] = [
        'value' => "<h3 class='card-title'>Notre rayon d'action géographique</h3>" . $tags_list[16]['value'], 
        'format' => 'full_html'
      ];
    }

    $tags_list = $tags_list_ordered;
    $row->setSourceProperty('texte', $tags_list);
    $row->setDestinationProperty('texte', $row->getSourceProperty('texte'));


    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    $fields = [
      'texte' => $this->t('Description'),
      'fiche_id' => $this->t('Identifiant Fiche'),
    ];
    return $fields;
  }
  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['fiche_id']['type'] = 'integer';
    return $ids;
  }

}