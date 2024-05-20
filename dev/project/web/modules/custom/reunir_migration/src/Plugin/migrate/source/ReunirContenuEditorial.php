<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_contenu_editorial",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirContenuEditorial extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('catalogue_contenueditorial', 'n')->distinct();

    $query->fields('n', [        
      'fiche_id',
      /*'texte',
      'zipcode',
      'name',
      'changed',
      'promote',
      'sticky',
      'uid',*/
    ]);
    $query->fields('catalogue_contenueditorialtranslation', [        
      'id',
    ]);
    $query->fields('catalogue_etablissement', [        
      'type',
    ]);

    $query->leftJoin('catalogue_contenueditorialtranslation', 'catalogue_contenueditorialtranslation', 'n.id = catalogue_contenueditorialtranslation.model_id');
    $query->leftJoin('catalogue_etablissement', 'catalogue_etablissement', 'n.fiche_id = catalogue_etablissement.fiche_id');
    $query->leftJoin('catalogue_fiche', 'catalogue_fiche','catalogue_fiche.id = catalogue_etablissement.fiche_id');
    //$query->condition('n.fiche_id', ['9045'], 'IN');
    $query->condition('n.type', '1', '<>');
    $query->condition('catalogue_fiche.display', 1);
    //$query->condition('catalogue_etablissement.type', ['4', '5'], 'NOT IN');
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
    //$query->fields('fdb', ['body_value', 'language', 'body_format']);
    //$query->fields('fdfc', ['field_chapo_value']);
    //$query->leftJoin('field_data_title_field', 'frtf', 'frtf.entity_id = n.nid AND frtf.bundle = \'article\' AND frtf.deleted = 0 AND frtf.language = \'fr\'');
    //$query->fields('frtf', ['title_field_value', 'language']);
    //$query->leftJoin('entity_translation', 'et', 'et.entity_id = n.nid AND et.entity_type = \'node\' AND et.language = \'fr\'');
   // $query->fields('frtf', ['title_field_value', 'language']);
    //$query->leftJoin('field_data_body', 'fdb', 'fdb.entity_id = n.nid AND fdb.bundle = \'article\' AND fdb.deleted = 0 AND fdb.language = \'fr\'');
    //$query->leftJoin('field_data_body', 'fdb', 'fdb.entity_id = n.nid');
    //$query->leftJoin('field_data_field_chapo', 'fdfc', 'fdfc.entity_id = n.nid');



    
    //$query->condition('fdb.bundle', 'article');
    //$query->condition('fdb.deleted', '0');
    //$query->condition('fdfc.bundle', 'article');
    //$query->condition('fdfc.deleted', '0');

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
    $type = $row->getSourceProperty('type');
    $tags_list_ordered = [];
    if ($type >= 1 && $type <= 10){
      if (isset($tags_list[2])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>La situation</h3>" . $tags_list[2]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[7])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>La restauration</h3>" . $tags_list[7]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[8])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>L'hébergement</h3>" . $tags_list[8]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[9])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les loisirs</h3>" . $tags_list[9]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[6])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les équipements</h3>" . $tags_list[6]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[10])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les services</h3>" . $tags_list[10]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[11])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les tarifs</h3>" . $tags_list[11]['value'], 
          'format' => 'full_html'
        ];
      }
      
    }
    elseif ($type == 11){
      if (isset($tags_list[2])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les services et prestations</h3>" . $tags_list[2]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[3])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les atouts</h3>" . $tags_list[3]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[7])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les références</h3>" . $tags_list[7]['value'], 
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[8])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Rayon d’action géographique</h3>" . $tags_list[8]['value'],
          'format' => 'full_html'
        ];
      }      
    }
    elseif ($type == 12){
      if (isset($tags_list[2])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les services et prestations</h3>" . $tags_list[2]['value'],
          'format' => 'full_html'
        ];
      }
          
      if (isset($tags_list[3])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les atouts</h3>" . $tags_list[3]['value'],
          'format' => 'full_html'
        ];
      }
          
      if (isset($tags_list[7])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les références</h3>" . $tags_list[7]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[8])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Destinations et lignes opérées</h3>" . $tags_list[8]['value'],
          'format' => 'full_html'
        ];
      }
    }
    elseif ($type == 13){

      if (isset($tags_list[2])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les services et prestations</h3>" . $tags_list[2]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[3])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les atouts</h3>" . $tags_list[3]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[7])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les références</h3>" . $tags_list[7]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[8])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>DMC et destinations</h3>" . $tags_list[8]['value'],
          'format' => 'full_html'
        ];
      }

    }
    elseif ($type == 14){
      if (isset($tags_list[2])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les services et prestations</h3>" . $tags_list[2]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[3])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les atouts</h3>" . $tags_list[3]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[7])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les références</h3>" . $tags_list[7]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[8])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Hôtels et destinations</h3>" . $tags_list[8]['value'],
          'format' => 'full_html'
        ];
      }
    }
    elseif ($type == 15){
      if (isset($tags_list[2])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les services et prestations</h3>" . $tags_list[2]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[3])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les atouts</h3>" . $tags_list[3]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[7])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Les références</h3>" . $tags_list[7]['value'],
          'format' => 'full_html'
        ];
      }

      if (isset($tags_list[8])){
        $tags_list_ordered [] = [
          'value' => "<h3 class='card-title'>Rayon d’action géographique</h3>" . $tags_list[8]['value'],
          'format' => 'full_html'
        ];
      }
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