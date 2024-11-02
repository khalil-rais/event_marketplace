<?php

namespace Drupal\reunir_crm\Services;

use Drupal\paragraphs\Entity\Paragraph;
use Drupal\Core\Database\Connection;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;

class ReunirCrm {

  /**
   * The database service.
   *
   * @var \Drupal\Core\Database\Connection
   */
  protected $database;

  private const FRONT_PAGE_ID = "26634";

  public function __construct(Connection $database) {
    $this->database = $database;
  }

  private function getCrmPromotion($category = 2) {
    $today = date('Y-m-d H:i:s');
    $rows = [];
      
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    $query = $db->select('t_WebBanner', 't_WebBanner');
    $query->fields('t_WebBanner', ['file_name','redirect_url','display_stats','start_date','end_date','id']);
    $query->condition('t_WebBanner.type_id', $category);
    $query->condition('t_WebBanner.status_id', 1);
    $query->condition('t_WebBanner.start_date', $today,'<=');
    $query->condition('t_WebBanner.end_date', $today,'>=');

    // Execute the request
    $tag_name = $query->distinct()->execute()->fetchAll();
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
    foreach ($tag_name as $val){
      $nodePath = $this->getNodePath($val->redirect_url);
      if(!empty($nodePath)){
        if (preg_match('/node\/(\d+)/', $nodePath, $matches)) {
          $nodePath = \Drupal::entityTypeManager()->getStorage('node')->load($matches[1]);
          if(!empty($nodePath)){
            $nodePath = $nodePath->label();
          }
          else{
            $nodePath = '';
          }
        }
      }

      $rows[] = [
        'file_name' => $val->file_name,
        'redirect_url' => $val->redirect_url,
        'display_stats' => $val->display_stats,
        'title' => $nodePath,
        'start_date' => $val->start_date,
        'end_date' => $val->end_date,
        'id' => $val->id,
      ];

      // Update the carousel statistics
      $this->updateCarouselStatistics($rows);
    }
    return $rows;
  }

  // Transform standard URL to a node path
  private function getNodePath($redirectUrl){
    $nodePath = '';
    
    if(!empty($redirectUrl)){
      $nodePath = explode('/',$redirectUrl);
      if(is_array($nodePath)){
        $nodePath = end($nodePath);
        $nodePath = \Drupal::service('path_alias.manager')->getPathByAlias('/' . $nodePath);      
      }
    }

    return $nodePath;
  }

  // Transform standard URL to a node path
  private function getNodeIdFromPath($redirectUrl){
    $nodePath = '';
    
    if(!empty($redirectUrl)){
      $nodePath = explode('/',$redirectUrl);
      if(is_array($nodePath)){
        $nodePath = end($nodePath);
        // ddl($nodePath,"Transform standard URL to a node path 0");
        $nodePath = \Drupal::service('path_alias.manager')->getPathByAlias('/' . $nodePath);
        // ddl($nodePath,"Transform standard URL to a node path 1");
        if(!empty($nodePath)){
          if (preg_match('/node\/(\d+)/', $nodePath, $matches)) {
            if(!empty($matches[1])){
              //ddl($matches[1], "Transform standard URL to a node path 2");
              return $matches[1];
            }
          }
        }
      }
    }

    return $nodePath;
  }

  // Hover through the rows to update the statistics
  private function updateCarouselStatistics($rows){
    //$pageUrl = '/node/26637';
    $pageUrl = '/node/' . self::FRONT_PAGE_ID;
    // Loop through the rows
    foreach($rows as $row){
      // Extract the page canonic url

      // Get the front page statistics between the start and the end date.
      $startingDate = $row['start_date'];
      $endingDate = $row['end_date'];
      if(!empty($startingDate) && !empty($endingDate)){
        $pageVisitors = $this->getPageVisitors($pageUrl, $startingDate, $endingDate);
        // Database update.
        $updatedRows = $this->updateCarouselStatisticRow($pageVisitors, $row);        
      }
    }
  }

  // Extract how many visits accessed to the pageUrl during the two dates.
  private function getPageVisitors($pageUrl, $startingDate, $endingDate){
      $startingDate = strtotime($startingDate);	
      $endingDate = strtotime($endingDate);

      //$query = $this->database->select('visitors', 'v');
      $query = $this->database->select('visitors_raw', 'v');
      $query->fields('v', ['visitors_id']);
      $query->condition('visitors_path', $pageUrl);
      $query->condition('visitors_date_time', $endingDate,'<=');
      $query->condition('visitors_date_time', $startingDate, '>=');
      $results = $query->execute()->fetchAll();
      return count($results);
  }

  // Update the database row with the pageVisitors statistic.
  private function updateCarouselStatisticRow($pageVisitors, $row){
    $num_updated = 0;
    // Do not update the database if the page visits is reduced.
    if(isset($row['id']) && 
      $pageVisitors > intval($row['display_stats'])){
      \Drupal\Core\Database\Database::setActiveConnection('crm');
      $db = \Drupal\Core\Database\Database::getConnection();

      $num_updated = $db->update('t_WebBanner')
        ->fields([
          'display_stats' => $pageVisitors,
      ])
      ->condition('id', $row['id'])
      ->execute();

      // Stop the connection
      \Drupal\Core\Database\Database::setActiveConnection();
    }
    return $num_updated;
  }

  // Remove the carousel item paragraph entry if it is not in the row
  private function fetchParagraphInRows($paragraph,&$crmRows){
    $elementFound = false;
    $field_link_mono_1 = $paragraph->get('field_link_mono_1')->getValue();
    $field_text_long_mono_1 = $paragraph->get('field_text_long_mono_1')->getValue();
    $field_image_mono_1 = $paragraph->get('field_image_mono_1')->getValue();
    // Get the image file name.
    if(isset($field_image_mono_1[0]['target_id'])){
      $field_image_mono_1 = \Drupal::entityTypeManager()->getStorage('file')->
                load($field_image_mono_1[0]['target_id']);
      if(!empty($field_image_mono_1)){
        $field_image_mono_1 = $field_image_mono_1->getFilename();
      }
      else{
        $field_image_mono_1 = '';
      }
    }
    else{
      $field_image_mono_1 = '';
    }

    $i = 0;
    // Is there an entry in the crmRows identical to the current paragraph item.
    while($i < count($crmRows) && !$elementFound){
      // Relax condition to consider that the carrousel item is the crm item.
      /*if(isset($field_link_mono_1) &&
      isset($crmRows[$i]['redirect_url']) &&
      $field_link_mono_1[0]['uri'] == $crmRows[$i]['redirect_url'] &&
      isset($field_text_long_mono_1) &&
      $field_text_long_mono_1[0]['value'] == $crmRows[$i]['title'] &&
      $field_image_mono_1 == $crmRows[$i]['file_name']){*/
      if(isset($field_link_mono_1) &&
      isset($crmRows[$i]['redirect_url']) &&
      $field_link_mono_1[0]['uri'] == $crmRows[$i]['redirect_url']){
        $elementFound = true;
        unset($crmRows[$i]);
      }
      $i++;
    }
    return $elementFound;
  }

  // Removes the different paragraphs from the field_paragraph_multi_1 Carrousel
  // from the specified node. 
  public function removeCRMImageFromEntity($nodeId, &$crmRows){
    $node = \Drupal::entityTypeManager()->getStorage('node')->load($nodeId);
    $field_paragraph_multi_1 = $node->get('field_paragraph_multi_1');
    $field_paragraph_multi_1_value = $node->get('field_paragraph_multi_1')->getValue();

    if(is_array($field_paragraph_multi_1_value)){
      for($i=count($field_paragraph_multi_1_value) - 1; $i >= 0 ; $i--){
        // Remove CRM items only
        $paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')
                      ->load($field_paragraph_multi_1_value[$i]['target_id']);
        if(isset($paragraph)){
          $field_boolean_mono_1 = $paragraph->get('field_boolean_mono_1')
                                  ->getValue();
          if($field_boolean_mono_1[0]['value'] == '1'){
            // Remove the carousel item paragraph entry if it is not in the row
            // If the carousel is identical to the row entry, remove it from the row
            if(!$this->fetchParagraphInRows($paragraph,$crmRows)){
              $field_paragraph_multi_1->removeItem($i);
              // Remove the image entity
              $field_image_mono_1 = $paragraph->get('field_image_mono_1')->getValue();
              if(isset($field_image_mono_1[0]['target_id'])){
                $file = \Drupal::entityTypeManager()->getStorage('file')->load($field_image_mono_1[0]['target_id']);
                $file->delete();
              }
              // Remove the carousel paragraph entity
              $paragraph->delete();
            }
          }
        }
      }
    }
    $node->save();
  }

  public function addCRMImageToEntity($nodeId, $crmRows){
    $image_source_prefix = 'https://static2.reunir.com/images/banner/';
    $carouselList = [];
    $image_data = '';
    
    $node = \Drupal::entityTypeManager()->getStorage('node')->load($nodeId);
    $field_paragraph_multi_1 = $node->get('field_paragraph_multi_1')->getValue();

    foreach($crmRows as $crmItem){
      // Create a new paragraph element
      $paragraph = Paragraph::create(['type' => 'carrousel_item',]);
      $paragraph->set('field_boolean_mono_1', true); 
      $paragraph->set('field_text_alignement', '2');

      //Image field
      if(!empty($crmItem['file_name'])){
        $image_source_path = $image_source_prefix . $crmItem['file_name'];
        $image_target_path = 'public://carrousel-images/' . $crmItem['file_name'];
        if($image_data = file_get_contents ($image_source_path)){
          //$image_data = file_get_contents ($image_source_path);
          $image_alt = $crmItem['title'];
          $image_object = \Drupal::service('file.repository')
                            ->writeData($image_data, $image_target_path);
          $paragraph->set('field_image_mono_1', [
              'target_id' => $image_object->id(),
              'alt' => $image_alt,
              'title' => $image_alt,
          ]);
        }
      }

      // Set field_link_mono_1
      if(!empty($crmItem['redirect_url'])){
        $paragraph->set('field_link_mono_1', [
          'uri' => $crmItem['redirect_url'],      
          'title' => $crmItem['title'],      
          'options' => [
            'attributes' => [      
              'target' => '_blank',
              'alt' => $crmItem['title'],
            ]
          ]      
        ]
        );  
      }
    
      // Set field_text_long_mono_1
      if(!empty($image_data)){
        $paragraph->set('field_text_long_mono_1', $crmItem['title']);
        $paragraph->isNew();
        $paragraph->save();	
        $field_paragraph_multi_1[] = [
          'target_id' => $paragraph->id(),
          'target_revision_id' => $paragraph->getRevisionId(),
        ];
      }
      
    }

    // Assign the paragraphs to the node
    $node->set('field_paragraph_multi_1', $field_paragraph_multi_1);
    $node->save();
  }

  public function updateCoupDeCoeur(){
    // Get the list of CoupDeCoeur rows.
    $crmRows = $this->getCrmPromotion(3);
    // \Drupal::logger('reunir_crm')->notice("Update the paragraph fiche en grille 1.");

    // Get the paragraph fiche en grille.
    $prgrphFicheEnGrille = $this->getFicheEnGrille(self::FRONT_PAGE_ID);
    // \Drupal::logger('reunir_crm')->notice("Update the paragraph fiche en grille 2.");

    // Update the paragraph fiche en grille.
    if(isset($prgrphFicheEnGrille)){
      // \Drupal::logger('reunir_crm')->notice("Update the paragraph fiche en grille 3.");
      $this->updateFicheEnGrille($crmRows, $prgrphFicheEnGrille);
      // \Drupal::logger('reunir_crm')->notice("Update the paragraph fiche en grille 4.");

      // Update the cache of the paragraph id and node id
      \Drupal::service('cache_tags.invalidator')->invalidateTags(['node:' . self::FRONT_PAGE_ID]);
      \Drupal::service('cache_tags.invalidator')->invalidateTags(['paragraph:' . $prgrphFicheEnGrille->id()]);
    }
  }

  // Get the paragraph fiche en grille.
  private function getFicheEnGrille($nodeId){
    // Load the node.
    $node = \Drupal::entityTypeManager()->getStorage('node')
              ->load($nodeId);
    // Load the editorial field.
    if(isset($node)){
      $field_paragraph_multi_2 = $node->get('field_paragraph_multi_2')
                                    ->getValue();
      if(is_array($field_paragraph_multi_2)){
        $editorialItemFound = false;
        $i = 0;
        while($i < count($field_paragraph_multi_2) && !$editorialItemFound){
          if(isset($field_paragraph_multi_2[$i]['target_id'])){
            $multi2Item = \Drupal::entityTypeManager()->getStorage('paragraph')
                            ->load($field_paragraph_multi_2[$i]['target_id']);
            if($multi2Item->bundle() == 'fiche_grille'){
              $editorialItemFound = true;
              break;
            }
          }
          $i++;
        }
        if($editorialItemFound){
          return $multi2Item;
        }
      }
    }
    return null;
  }

  // Update the paragraph fiche en grille.
  private function updateFicheEnGrille($crmRows, $prgrphFicheEnGrille){
    // Update the crmRows with node id
    foreach($crmRows as $key => $crmRowItem){
      if(!empty($crmRowItem['redirect_url'])){
        $crmRows[$key]['nid'] = $this->getNodeIdFromPath($crmRowItem['redirect_url']);
      }
    }

    // Loop through the prgrphFicheEnGrille items
    if(!empty($prgrphFicheEnGrille)){
      $field_content_multi_1 = $prgrphFicheEnGrille->get('field_content_multi_1')
                                  ->getValue();
      if(!empty($field_content_multi_1)){
        for($i=count($field_content_multi_1) - 1; $i >= 0 ; $i--){
          $foundInCrmRows = false;
          $j = count($crmRows) - 1;
          while($j >= 0 && !$foundInCrmRows){
            // if the current item exists in the crmRows, 
            // the related item in the crmRows should be removed.            
            if(!empty($crmRows[$j]['nid']) && 
            $field_content_multi_1[$i]['target_id'] == $crmRows[$j]['nid']
            ){
              unset($crmRows[$j]['nid']);
            }
            $j --;
          }
          // if the current item does not exist in the crmRows.
          if(!$foundInCrmRows){
            // remove it from the paragraph items.
            unset($field_content_multi_1[$i]);
          }
        }
      }
    }

    // Loop through the crmRows
    foreach($crmRows as $crmRowItem){
      if(isset($crmRowItem['nid']) && is_numeric($crmRowItem['nid'])){
        $field_content_multi_1[] = ['target_id' => $crmRowItem['nid']];
      }      
    }

    $prgrphFicheEnGrille->set('field_content_multi_1',$field_content_multi_1);
    // To be re-activated later.
    $prgrphFicheEnGrille->save();
  }

  public function updateHomePageCarousel(){

    // Get the list of CRM rows to be updated.
    $crmRows = $this->getCrmPromotion(2);
    // Remove from the node the paragraphs outdated and from the CRM rows the rows already provided.
    $this->removeCRMImageFromEntity(self::FRONT_PAGE_ID, $crmRows);
    // Add the CRM rows to the carousel.
    if(count($crmRows) > 0){
      $this->addCRMImageToEntity(self::FRONT_PAGE_ID, $crmRows);
    }    
  }

  private function setConvertDate($field_date){
    $output = '';
    if(!empty($field_date)){
      $output =  new DrupalDateTime($field_date, 'Europe/Paris');
      $field_my_date =  $output->setTimezone(
          new \DateTimeZone('UTC')
        )->format('Y-m-d');
      $field_my_time =  $output->setTimezone(
          new \DateTimeZone('UTC')
        )->format('H:i:s');
      $output = $field_my_date . 'T' . $field_my_time;
    }
    return $output;

  }

  // Add the promotions left to Promotion Entities.
  private function addTop5FromCrm($top5List){
    // CRM Top5 List
    foreach($top5List as $top5){
      // Get the title of the establishment.
      $nodeFiche = \Drupal::entityTypeManager()->getStorage('node')->load($top5['field_etablissement']);

      //The article is a machine name of a bundle of a content type.
      $top_destination = \Drupal::entityTypeManager()->getStorage('top_destination')->create([
        'label' => 'CRM: ' . $nodeFiche->label(),
        // Editeur User
        'uid' => '9',
        'status' => 1,
        "field_capacite_maximale" => $top5['field_capacite_maximale'],
        "field_capacite" => $top5['field_capacite'],
        "field_date_debut" => $this->setConvertDate($top5['field_date_debut']),
        "field_date_fin" => $this->setConvertDate($top5['field_date_fin']),
        "field_lieu" => $top5['field_lieu'],
        "field_section_affichage" => $top5['field_section_affichage'],
        "field_etablissement" => $top5['field_etablissement'],
        'field_boolean_mono_1' => 1,
      ]);
      $top_destination->save();
    }
  }  

  public function updateTop5(){
    // Get the list of Top5 to be updated.
    $top5 = $this->getTop5FromCrm();

    // Remove from the top5 the ones that are already implemented.
    $this->removeTop5Input($top5);

    // Add the promotions left to Promotion Entities.
    $this->addTop5FromCrm($top5);

  }

  // Remove from the top5 the ones that are already implemented.
  private function removeTop5Input(&$top5){
    // Load the current promotion entities.
    $query = \Drupal::entityQuery('top_destination');
    $now = new DrupalDateTime('now');
    $query->condition('field_date_debut', $now->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT), '<=');
    $query->condition('field_date_fin', $now->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT), '>=');
    $query->condition('status', 1);
    $query->condition('field_boolean_mono_1', 1);
    $query->accessCheck(TRUE);
    $destination_ids = $query->execute();
    $destinations = \Drupal::entityTypeManager()->getStorage('top_destination')->loadMultiple($destination_ids); //process the nodes however is desired
    $result = [];
    $promoteNodes = [];
    // Extracting the destinations.
    foreach($destinations as $destination){
      $comparingResult = $this->searchInCRMRows($destination, $top5);
      if(!$comparingResult){
        // This active entity is no longer part of CRM Row.
        // So Deactivate it.
        $destination->set('status', 0);
        $destination->save();

      }
    }
  }

  // Convert and set the date
  private function setDateWithTz($field_date_field){
    $field_date = '' ;
    if(!empty($field_date_field)){
      $field_date =  new DrupalDateTime(
        $field_date_field[0]['value'], 'UTC');
      $field_date =  $field_date->setTimezone(
          new \DateTimeZone('Europe/Paris')
        )->format('Y-m-d H:i:s');
    }
    return $field_date;
  }

  // Check if destination exists in top5
  // and remove it from the top5 if it exists
  private function searchInCRMRows($destination, &$top5){
    
    $field_capacite_maximale = !empty($destination->get('field_capacite_maximale')->getValue()) ? $destination->get('field_capacite_maximale')->getValue() : [['value' => '']];
    $field_capacite = !empty($destination->get('field_capacite')->getValue()) ? $destination->get('field_capacite')->getValue() : [['value' => '']];
    $field_date_debut = $this->setDateWithTz($destination->get('field_date_debut')->getValue());
    $field_date_fin = $this->setDateWithTz($destination->get('field_date_fin')->getValue());
    $field_lieu = !empty($destination->get('field_lieu')->getValue()) ? $destination->get('field_lieu')->getValue() : [['target_id' => '']];
    $field_section_affichage = !empty($destination->get('field_section_affichage')->getValue()) ? $destination->get('field_section_affichage')->getValue() : [['value' => '']];
    $field_etablissement = !empty($destination->get('field_etablissement')->getValue()) ? $destination->get('field_etablissement')->getValue() : [['target_id' => '']];
    $foundInTop5 = false;
    $capacite = [
      '25' => ['min' => '', 'max' => '25'],
      '50' => ['min' => '25', 'max' => '50'],
      '100' => ['min' => '50', 'max' => '100'],
      '400' => ['min' => '100', 'max' => '400'],
      '500' => ['min' => '400', 'max' => ''],
    ];
    $section_affichage = [
      '0' => 'top_five',
      '1' => 'first_page',
    ];

    $i = count($top5) - 1;

    $entity = [
      "field_capacite_maximale" => $field_capacite_maximale[0]['value'],
      "field_capacite" => $field_capacite[0]['value'],
      "field_date_debut" => $field_date_debut,
      "field_date_fin" => $field_date_fin,
      "field_lieu" =>  $field_lieu[0]['target_id'],
      "field_section_affichage" => $field_section_affichage[0]['value'],
      "field_etablissement" => $field_etablissement[0]['target_id'],
    ];
    
    $top5Keys = array_keys($top5);
    while($i >= 0 && !$foundInTop5){
      if(
        $entity['field_capacite_maximale'] == $top5[$top5Keys[$i]]['field_capacite_maximale'] &&
        $entity['field_capacite'] == $top5[$top5Keys[$i]]['field_capacite'] &&
        $entity['field_date_debut'] == $top5[$top5Keys[$i]]['field_date_debut'] &&
        $entity['field_date_fin'] == $top5[$top5Keys[$i]]['field_date_fin'] &&
        $entity['field_lieu'] == $top5[$top5Keys[$i]]['field_lieu'] &&
        $entity['field_section_affichage'] == $top5[$top5Keys[$i]]['field_section_affichage'] &&
        $entity['field_etablissement'] == $top5[$top5Keys[$i]]['field_etablissement']
      ){
        $foundInTop5 = true;
        unset($top5[$top5Keys[$i]]);
      }
      $i --;
    }    

    return $foundInTop5;

  }

  // Get the list of Top5 to be updated.
  private function getTop5FromCrm(){
    $today = date('Y-m-d');
    $capacite = [
      '25' => ['min' => '', 'max' => '25'],
      '50' => ['min' => '25', 'max' => '50'],
      '100' => ['min' => '50', 'max' => '100'],
      '400' => ['min' => '100', 'max' => '400'],
      '500' => ['min' => '400', 'max' => ''],
    ];
    $rows = [];
    $section_affichage = [
      '0' => 'top_five',
      '1' => 'first_page',
    ];
      
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    $query = $db->select('t_VenueFR_top5', 't_VenueFR_top5');
    $query->fields('t_VenueFR_top5', [
      'idInUrl',
      'capacityId',
      'regionId',
      'departementId ',
      'villeId',
      'date_from',
      'date_to',
      'first_page_only',
    ]);
    $query->condition('t_VenueFR_top5.date_from', $today,'<=');
    $query->condition('t_VenueFR_top5.date_to', $today,'>=');

    // Execute the request
    $tag_name = $query->distinct()->execute()->fetchAll();
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
    foreach ($tag_name as $val){
      // Récupération de l'identifiant de la ville.
      $lookup = \Drupal::service('migrate.lookup');
      $lieu = '';
      if ($val->villeId != '0'){                
        $lookupOuput = $lookup->lookup('reunir_ville', [$val->villeId]);
        if(isset($lookupOuput[0]['tid'])){
          $lieu = $lookupOuput[0]['tid'];
        }    
      }
      elseif($val->departementId != '0'){                
        $lookupOuput = $lookup->lookup('reunir_departement', [$val->departementId]);
        if(isset($lookupOuput[0]['tid'])){
          $lieu = $lookupOuput[0]['tid'];
        }    
      }
      elseif($val->regionId != '0'){                
        $lookupOuput = $lookup->lookup('reunir_region', [$val->regionId]);
        if(isset($lookupOuput[0]['tid'])){
          $lieu = $lookupOuput[0]['tid'];
        }    
      }

      // Getting the id of fiche based on dossier id.
      $nid = '';
      $query = \Drupal::entityQuery('node'); 
      $query->condition('field_text_mono_10', $val->idInUrl); 
      $query->accessCheck(TRUE);
      $node_ids = $query->execute();
      $nodes = \Drupal::entityTypeManager()->getStorage('node')->loadMultiple($node_ids); //process the nodes however is desired
      $result = [];

      foreach($nodes as $node){
        $nid = $node->id();
      }

      // Filling the output.
      if(!empty($nid) &&
      !empty($lieu)){
        $rows[] = [
          'field_capacite_maximale' => $capacite[$val->capacityId]['max'],
          'field_capacite' =>  $capacite[$val->capacityId]['min'],
          'field_date_debut' => $val->date_from . ' 00:00:00',
          'field_date_fin' => $val->date_to . ' 23:59:59',
          'field_lieu' => $lieu,
          'field_section_affichage' => $section_affichage[$val->first_page_only],
          'field_etablissement' => $nid,
        ];
      }
    }
    return $rows;    
  }

  // Update the statistics for the search result list.
  public function updateSearchResultStats($searchNodeList){
    foreach($searchNodeList as $searchNodeListItem){
      // Extract the numDossier of the related node.
      $numDossier = $this->getNumDossier($searchNodeListItem);
      $ficheId = $this->getFicheId($numDossier);
      if(is_numeric($ficheId)){
        // Update the search stat of the numDossier.
        $this->updateNumDossierSearchStats($ficheId);

      }
    }
  }

  // Get fiche id from the num dossier
  public function getFicheId($numDossier){
    $ficheId='';
    if(is_numeric($numDossier)){

      \Drupal\Core\Database\Database::setActiveConnection('crml');
      $db = \Drupal\Core\Database\Database::getConnection();
      $query = $db->select('catalogue_fiche', 'catalogue_fiche');
      $query->fields('catalogue_fiche', ['__id']);
      $query->leftJoin('
        catalogue_dossier',
        'catalogue_dossier',
        'catalogue_fiche.num_dossier_id = catalogue_dossier.id'
      );
      $query->condition('catalogue_dossier.num_dossier', $numDossier);
      $query->range(0, 1);

      // Execute the request
      $result = $query->distinct()->execute()->fetchAll();
      foreach($result as $resultItem){
        $ficheId = $resultItem->__id;
      }
      // Stop the connection
      \Drupal\Core\Database\Database::setActiveConnection();
    }
    return $ficheId;
  }

  // Get num dossier either from the field or from the URL.
  private function getNumDossier($searchNodeListItem){
    $numDossier = '';

    // Extract the alias from the field
    $node = \Drupal::entityTypeManager()->getStorage('node')->load($searchNodeListItem);
    if(isset($node) && $node->bundle() == 'fiche_etablissement'){
      $field_text_mono_10 = $node->get('field_text_mono_10')->getValue();
      if(isset($field_text_mono_10[0]['value'])){
        return $field_text_mono_10[0]['value'];
      }
      else{
        //Get the alias of the node.
        $alias  = \Drupal::service('path_alias.manager')->getAliasByPath('/node/' . $searchNodeListItem);
        $alias = explode("-", $alias);
        if(count($alias) > 0 &&  is_numeric($alias[count($alias) - 1]) ) {
          return $alias[count($alias) - 1];
        }
      }
    }
    return $numDossier;
  }

  // Update the search stat of the numDossier.
  private function updateNumDossierSearchStats($numDossier, $date = ''){
    $stats = 1;
    if(empty($date)){
      // Example: 2024-06-01
      $date = date("Y-m-d");
    }
    // Check if there is a statistic for numDossier.
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    $query = $db->select('stats_DisplayInSearchResults', 'stats_DisplayInSearchResults');
    $query->fields('stats_DisplayInSearchResults', [
      'count',
    ]);
    $query->condition('date', $date);
    $query->condition('ficheId', $numDossier);

    // Execute the request
    $tag_name = $query->distinct()->execute()->fetchAll();
    if(count($tag_name) > 0){
      $stats = $tag_name[0]->count + 1;
      // Update request
      $db->update('stats_DisplayInSearchResults')
      ->fields([
        'count' => $stats,
      ])
      ->condition('date', $date)
      ->condition('ficheId', $numDossier)
      ->execute();
    }
    else{
      // Insert request
      $result = $db->insert('stats_DisplayInSearchResults')
        ->fields([
          'ficheId' => $numDossier,
          'date' => $date ,
          'count' => $stats,
        ])
        ->execute();

    }
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
  }

  // Update fiche statistics
  public function updateFicheStats($startingDate = ''){

    // Get the stats from the visitors table
    $visitorsStatistics = $this->getDrupalFicheStats($startingDate);

    // Set the stats into the CRM.
    $this->setCRMFicheStats($visitorsStatistics);
  }

  // Get the stats from the raw visitors table
  public function getHostingRawFicheStats($startingDay = ''){

    if(empty($startingDay)){
      $startingDay = date("Y-m-d", strtotime("yesterday"));
    }

    $filterDay = \DateTimeImmutable::createFromFormat("Y-m-d H:i:s", $startingDay ." 00:00:00")->getTimestamp();

    // Check if the database was already filled
    $connection = \Drupal::service('database');
    $query = $connection->select('visitors_raw', 'v');
    $query->fields('v', ['visitors_date_time']);
    $query->condition('visitors_date_time', $filterDay, '>=');
    $results = $query->execute()->fetchAll();

    if(!isset($results) || count($results) == 0){
      // /home/reunir/logs/2024-10/www.reunir.com-31.log.gz
      //$startingDay = "2024-10-31";
      $startingDayList = explode('-', $startingDay);
      if(is_array($startingDayList) && count($startingDayList) == 3){
        $sourceFileName =
        '/home/reunir/logs/' .
        $startingDayList[0] .
        '-' .
        $startingDayList[1] .
        '/www.reunir.com-' .
        $startingDayList[2] .
        '.log.gz';
        $fileName = '/home/reunir/www/www/dev/project/web/sites/default/files/visits/www.reunir.com-' .
        $startingDayList[2] .
        '.log.gz';
        if(!file_exists($sourceFileName)){
          return;
        }
        copy($sourceFileName,$fileName);
        $handle = gzopen($fileName, "r");
        $ip_address = '([\d]{1,3}\.[\d]{1,3}\.[\d]{1,3}\.[\d]{1,3})';
        $log_time = '([\d]{1,2}\/[\S]{3}\/[\d]{4}:[\d]{2}:[\d]{2}:[\d]{2})';
        $http_code = '([\d]{3})';
        $url = '[\s\S]+GET ([[\s\S]+) HTTP[\s\S]+" ' . $http_code . '[\s\S]+ "-" ';
        $navigator = '"([\s\S]+)" 0 0 ';
        $pattern = "/" . $ip_address  . " - - \[" . $log_time . $url . $navigator . "/i";
        if ($handle) {
            $query = $connection->insert('visitors_raw')->fields([
              'visitors_ip',
              'visitors_date_time',
              'visitors_url',
              'visitors_path',
              'visitors_user_agent',
              'route'
            ]);
            while (($line = fgets($handle)) !== false) {
                // process the line read.
                preg_match($pattern, $line,$matches);
                if(isset($matches[0])){
                  if(!str_starts_with($matches[3],'/sites/default/files')){
                    $res = \DateTimeImmutable::createFromFormat(
                      "d/M/Y:H:i:s",
                      $matches[2]
                    );
                    if(!str_contains($matches[3], '/etablissement')){
                      $path = $matches[3];
                      if(str_starts_with($path,'/fr/')){
                        $path = str_replace("/fr", "", $path);
                      }
                      $path = \Drupal::service('path_alias.manager')->getPathByAlias($path);
                      if(str_starts_with($path,'/node')){
                        $record = [
                          'visitors_ip' => $matches[1],
                          'visitors_date_time' => $res->getTimestamp(),
                          'visitors_url' => 'https://reunir.com' . $matches[3],
                          'visitors_path' => $path,
                          'visitors_user_agent' => $matches[5],
                          'route' => 'entity.node.canonical',
                        ] ;
                        $query->values($record);
                      }
                    }
                  }
                }
            }
            $query->execute();
            fclose($handle);
            // Remove the file
            unlink ($fileName);
        }
      }

    }
  }

  // Get the stats from the visitors table
  private function getDrupalFicheStats($startingDay = ''){
    // Get time stamp from date
    //\Drupal::logger('reunir_crm')->notice("Get time stamp from date: " . $startingDay);
    if(empty($startingDay)){
      $startingDay = date("Y-m-d", strtotime("yesterday"));
      //$startingDay = date("Y-m-d");
    }
    //ddl($startingDay,"Get the stats from the visitors table");
    // \Drupal::logger('reunir_crm')->notice("Get the stats from the visitors table: " . $startingDay);
    $res = \DateTimeImmutable::createFromFormat("Y-m-d H:i:s", $startingDay ." 00:00:00");
    $startingDate = \DateTimeImmutable::createFromFormat("Y-m-d H:i:s", $res->format('Y-m-01 00:00:00'))->getTimestamp();
    $endingDate = \DateTimeImmutable::createFromFormat("Y-m-d H:i:s", $res->format('Y-m-t 23:59:59'))->getTimestamp();

    $output = [];
    //$query = $this->database->select('visitors', 'v');
    $query = $this->database->select('visitors_raw', 'v');
    $query->fields('v', ['visitors_path']);
    $query->condition('route', 'entity.node.canonical');
    $query->condition('visitors_date_time', $endingDate,'<=');
    $query->condition('visitors_date_time', $startingDate, '>=');
    $results = $query->execute()->fetchAll();

    foreach ($results as $resultItem){
      //2024-08-14 22:25:23
      // $date = date("Y-m-d H:i:s",$resultItem->visitors_date_time);
      // Getting the num dossier from node path
      $visitors_path = explode("/", $resultItem->visitors_path);
      if(count($visitors_path) == 3 && is_numeric($visitors_path[2])){
        $numDossier = $this->getNumDossier($visitors_path[2]);
        $ficheId = $this->getFicheId($numDossier);
        if(is_numeric($ficheId)){
          if(!isset($output[$ficheId])){
            $output[$ficheId] = [
              'ficheId' => $ficheId,
              'date' => $res->format('Y-m-01') ,
              'count' => 1,
            ];
          }
          else{
            $output[$ficheId]['count'] ++;
          }
        }
      }
    }
    //\Drupal::logger('reunir_crm')->notice("Getting the num dossier from node path: " . var_export($output, true));

    return $output;
  }

  private function get_node_from_alias($pathAlias){
    $nodeUrl = '';
    if(!empty($pathAlias)){
      $nodeUrl = \Drupal::service('path_alias.manager')->getPathByAlias($pathAlias);
      if(!str_starts_with($nodeUrl, '/node/')){
        $nodeUrl = \Drupal::service('path_alias.manager')->getPathByAlias($pathAlias, 'fr');
      }
    }
    return $nodeUrl;
  }

  // Set the stats into the CRM.
  private function setCRMFicheStats($visitorsStatistics){
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    foreach($visitorsStatistics as $visitorItem){
      // We try first to update the row
      $num_updated = $db->update('stats_PageDisplay')
      ->fields([
        'count' => $visitorItem['count'],
      ])
      ->condition('ficheId', $visitorItem['ficheId'])
      ->condition('date', $visitorItem['date'])
      ->execute();

      if($num_updated == 0){
        // We will insert the item
        $result = $db->insert('stats_PageDisplay')
        ->fields([
          'ficheId' => $visitorItem['ficheId'],
          'date' => $visitorItem['date'] ,
          'count' => $visitorItem['count'],
        ])
        ->execute();
      }
    }
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
  }

  // Set the clicks from the home page.
  public function setHomePageClics(){
    // \Drupal::logger('reunir_crm')->notice("Update the statistcs coming from clics in the front page");
    $this->checkHomePageClics();
    // \Drupal::logger('reunir_crm')->notice("After checkHomePageClics");
    $carouselPromotedNodes = [
      'carousel' => [],
      'coup_de_coeur' => [],
    ];

    $visitorsFromHomePageVisits = [
      'carousel' => [],
      'coup_de_coeur' => [],
    ];
    // Get the home page nodes promoted in the carousel.
    $node = \Drupal::entityTypeManager()->getStorage('node')
              ->load(self::FRONT_PAGE_ID);

    $field_paragraph_multi_1_value = $node->get('field_paragraph_multi_1')->getValue();
    // \Drupal::logger('reunir_crm')->notice("field_paragraph_multi_1_value: " . var_export($field_paragraph_multi_1_value, true));
    if(is_array($field_paragraph_multi_1_value)){
      // \Drupal::logger('reunir_crm')->notice("Check point 1");
      for($i=0; $i < count($field_paragraph_multi_1_value) ; $i++){
        // \Drupal::logger('reunir_crm')->notice("Check point 2");
        $paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')
            ->load($field_paragraph_multi_1_value[$i]['target_id']);
        if(isset($paragraph)){
          // \Drupal::logger('reunir_crm')->notice("Check point 3");
          $field_link_mono_1 = $paragraph->get('field_link_mono_1')->getValue();
          if(isset($field_link_mono_1[0]['uri'])){
            // \Drupal::logger('reunir_crm')->notice("Check point 4: " . var_export($field_link_mono_1, true));
            if(str_starts_with($field_link_mono_1[0]['uri'], 'internal:')){
              //\Drupal::logger('reunir_crm')->notice("Check point 5: " . var_export(\Drupal\Core\Url::fromUri($field_link_mono_1[0]['uri']),true));
              $pathAlias = str_replace("internal:", "", $field_link_mono_1[0]['uri']);
              $nodeUrl = $this->get_node_from_alias($pathAlias);
              if(!str_starts_with($nodeUrl, '/node/')){
                break;
              }
              $carouselPromotedNodes['carousel'][] = $nodeUrl;
            }
            elseif(str_starts_with($field_link_mono_1[0]['uri'], 'entity:')){
              // \Drupal::logger('reunir_crm')->notice("Check point 6");
              $carouselPromotedNodes['carousel'][] = str_replace("entity:", "/", $field_link_mono_1[0]['uri']);
            }
            elseif(str_starts_with($field_link_mono_1[0]['uri'], 'https://www.reunir.com/fr/')){
              // \Drupal::logger('reunir_crm')->notice("Check point 7");
              $nodeUrl = str_replace("https://www.reunir.com/fr/", "", $field_link_mono_1[0]['uri']);
              $nodeUrl = $this->get_node_from_alias($nodeUrl);
              //$nodeUrl = \Drupal\Core\Url::fromUri('internal:/' . $nodeUrl)->getRouteParameters();
              if(str_starts_with($nodeUrl, '/node/')){
                // \Drupal::logger('reunir_crm')->notice("Check point 8");
                $carouselPromotedNodes['carousel'][] = $nodeUrl;
              }
            }
          }
        }
      }
    }
    // \Drupal::logger('reunir_crm')->notice("Before: Get the home page nodes promoted in the coup de coeur.");

    // Get the home page nodes promoted in the coup de coeur.
    $field_paragraph_multi_2 = $node->get('field_paragraph_multi_2')
                                  ->getValue();
    // \Drupal::logger('reunir_crm')->notice("field_paragraph_multi_2: " . var_export($field_paragraph_multi_2, true));
    foreach($field_paragraph_multi_2 as $composantEditorial){
      if(isset($composantEditorial['target_id'])){
        $composant = \Drupal::entityTypeManager()->getStorage('paragraph')
                      ->load($composantEditorial['target_id']);
        if($composant->bundle() == 'fiche_grille'){
          $field_content_multi_1 = $composant->get('field_content_multi_1')
                                      ->getValue();
          if(!empty($field_content_multi_1)){
            foreach($field_content_multi_1 as $destinationNode){
              if(isset($destinationNode['target_id'])){
                $carouselPromotedNodes['coup_de_coeur'][] = '/node/' . $destinationNode['target_id'];
              }
            }
          }
        }
      }
    }

    // Set the inspection date for yesterday.
    $startingDay = date("Y-m-d", strtotime("yesterday"));
    // \Drupal::logger('reunir_crm')->notice("startingDay: " . var_export($startingDay, true));
    $res = \DateTimeImmutable::createFromFormat("Y-m-d H:i:s", $startingDay ." 00:00:00");
    $startingDate = \DateTimeImmutable::createFromFormat("Y-m-d H:i:s", $res->format('Y-m-01 00:00:00'))->getTimestamp();
    $endingDate = \DateTimeImmutable::createFromFormat("Y-m-d H:i:s", $res->format('Y-m-t 23:59:59'))->getTimestamp();

    $referrer = [
      'https://www.reunir.com/fr',
      'https://www.reunir.com/en'
    ];
    // Get from the Drupal database all the yesterday access related to the node with home referrer.
    // \Drupal::logger('reunir_crm')->notice("Get from the Drupal database all the yesterday access related to the node with home referrer." . var_export($carouselPromotedNodes, true));
    if(!empty($carouselPromotedNodes['carousel'])){
      $visitorsFromHomePageVisits['carousel'] = $this->getPageVisitorsReferrer($carouselPromotedNodes['carousel'], $startingDate, $endingDate, $referrer);
    }
/*
array:1 [▼
  0 => "https://www.reunir.com/fr"
]

    select visitors_path, visitors_date_time
    from visitors
    where 
    bot != '1'
    and 
    visitors_path in ('/node/26498', '/node/26186', '/node/25850', '/node/25716')    
    and 
    visitors_date_time <= 1724450400
    and 
    visitors_date_time >= 1724364000
    and 
    visitors_referer in ('https://www.reunir.com/fr', 'https://www.reunir.com/en')
    ;

    select visitors_path, visitors_date_time
    from visitors
    where 
    bot != '1'
    and 
    visitors_path in ('/node/26356', '/node/26589', '/node/25773')    
    and 
    visitors_referer in ('https://www.reunir.com/fr', 'https://www.reunir.com/en')
    ;

    select visitors_path, visitors_date_time
    from visitors
    where 
    bot != '1'
    and 
    visitors_referer in ('https://www.reunir.com/fr', 'https://www.reunir.com/en')
    and
    route = 'entity.node.canonical'
    order by visitors_date_time desc
    limit 10
    ;

    select visitors_path, visitors_date_time
    from visitors
    where 
    bot != '1'
    and 
    visitors_date_time <= 1724544000
    and 
    visitors_date_time >= 1724457600
    and
    route = 'entity.node.canonical'
    order by visitors_date_time desc
    limit 15;
*/

    // \Drupal::logger('reunir_crm')->notice("Carrousel Promoted Nodes." . var_export($carouselPromotedNodes, true));
    if(!empty($carouselPromotedNodes['coup_de_coeur'])){
      $visitorsFromHomePageVisits['coup_de_coeur'] = $this->getPageVisitorsReferrer($carouselPromotedNodes['coup_de_coeur'], $startingDate, $endingDate, $referrer);
    }

    // Insert into the CRM database the referring entries from carousel.
    // \Drupal::logger('reunir_crm')->notice("Visitors from home page visits." . var_export($visitorsFromHomePageVisits, true));
    if(!empty($visitorsFromHomePageVisits['carousel'])){
      $this->updateCRMStatsCarousel($visitorsFromHomePageVisits['carousel']);
    }

    // Insert into the CRM database the referring entries from coup de coeur.
    if(!empty($visitorsFromHomePageVisits['coup_de_coeur'])){
      $this->updateCRMStatsCarousel($visitorsFromHomePageVisits['coup_de_coeur']);
    }

  }

  // Extract how many visits accessed to the pageUrl during the two dates.
  private function getPageVisitorsReferrer($pageUrlList, $startingDate, $endingDate, $referrer){
    $output = [];
    $date = date("Y-m-d", $startingDate);

    $query = $this->database->select('visitors', 'v');
    $query->fields('v', ['visitors_path', 'visitors_date_time']);
    $query->condition('bot', 1, '<>');
    $query->condition('visitors_path', $pageUrlList, 'IN');
    $query->condition('visitors_date_time', $endingDate,'<=');
    $query->condition('visitors_date_time', $startingDate, '>=');
    $query->condition('visitors_referer', $referrer, 'IN');
    $results = $query->execute()->fetchAll();

    foreach ($results as $resultItem){
      if(isset($resultItem->visitors_path)){
        if(isset($output[$resultItem->visitors_path])){
          $output[$resultItem->visitors_path]['count'] ++;
        }
        else{
          // Getting the num dossier from node path
          $visitors_path = explode("/", $resultItem->visitors_path);
          if(count($visitors_path) == 3 && is_numeric($visitors_path[2])){
            $numDossier = $this->getNumDossier($visitors_path[2]);
            $ficheId = $this->getFicheId($numDossier);
            if(is_numeric($ficheId) &&
              !empty($resultItem->visitors_date_time)
            ){
              // Get the date from the timestamp
              $output[$resultItem->visitors_path]= [
                'count' => 1,
                'ficheId' => $ficheId,
                'date' => $date,
                'venueId' => 0,
              ];
            }
          }
        }
      }
    }
    // \Drupal::logger('reunir_crm')->notice("Extract how many visits accessed to the pageUrl during the two dates.: " . var_export($output, true));
    return $output;
  }

  // Insert into the CRM database the referring entries from carousel.
  private function updateCRMStatsCarousel($visitorsFromHomePageVisits){
    // Check if there is a statistic for numDossier.
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    // Insert request
    $query = $db->insert('stats_CarouselClick')
        ->fields(['count', 'ficheId', 'date', 'venueId']);
    foreach ($visitorsFromHomePageVisits as $record) {
      $query->values($record);
    }
    $query->execute();
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
  }

  private function checkHomePageClics(){
    $startingDate = date('Y-m-01', strtotime("yesterday"));
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();

    $query = $db->delete('stats_CarouselClick');
    $query->condition('stats_CarouselClick.date', $startingDate);
    $query->execute();
    \Drupal\Core\Database\Database::setActiveConnection();
  }

  // Update the statistics when the user clics the external website link.
  public function updatePageClickWebsite($numDossier){
    if(!is_numeric($numDossier)){
      return ;
    }
    // Get the current counter
    $date = date("Y-m-01");
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    $query = $db->select('stats_PageClickWebsite', 'stats_PageClickWebsite');
    $query->fields('stats_PageClickWebsite', ['count', 'id']);
    $query->condition('stats_PageClickWebsite.ficheId', $numDossier);
    $query->condition('stats_PageClickWebsite.date', $date);
    $result = $query->distinct()->execute()->fetchAll();

    if(count($result)==0){
      // We insert a new row
      $result = $db->insert('stats_PageClickWebsite')
        ->fields([
          'ficheId' => $numDossier,
          'date' => $date ,
          'count' => 1,
        ])
        ->execute();
    }
    else{
      // We increnment the counter of the existing row.
      foreach($result as $resultItem){
        $num_updated = $db->update('stats_PageClickWebsite')
          ->fields([
            'count' => $resultItem->count + 1,
        ])
        ->condition('id', $resultItem->id)
        ->execute();
      }
    }
  }

  // Get the source traffic data between two intervals.
  private function getVisitorsTraffic($startingDate, $endingDate){
    $output = [];

    //$query = $this->database->select('visitors', 'v');
    $query = $this->database->select('visitors_raw', 'v');
    $query->fields('v', ['visitors_date_time', 'visitors_ip', 'visitors_path']);
    $query->condition('route', 'entity.node.canonical');
    $query->condition('visitors_date_time', $endingDate,'<=');
    $query->condition('visitors_date_time', $startingDate, '>=');
    $results = $query->execute()->fetchAll();

    foreach ($results as $resultItem){
      //2024-08-14 22:25:23
      $date = date("Y-m-d H:i:s",$resultItem->visitors_date_time);
      // Getting the num dossier from node path
      $visitors_path = explode("/", $resultItem->visitors_path);
      if(count($visitors_path) == 3 && is_numeric($visitors_path[2])){
        $numDossier = $this->getNumDossier($visitors_path[2]);
        if(!empty($numDossier)){
          $output[] = [
            'date' => $date,
            'ipAddress' => $resultItem->visitors_ip,
            'sessionId' => '',
            'userId' => 0,
            'numDossier' => $numDossier,
            'isp' => '',
            'network' => '',
          ];
        }
      }
    }
    return $output;
  }

  // Set the traffic list into visitors table.
  private function setVisitorsTraffic($trafficList){

    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    // Insert request
    $query = $db->insert('stats_PageTraffic')
        ->fields(['date', 'ipAddress', 'sessionId', 'userId', 'numDossier', 'isp', 'network']);
    foreach ($trafficList as $record) {
      $query->values($record);
    }
    $query->execute();
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
  }

  // Check if the visitros traffic entries are already provided.
  private function getCRMVisitorsTraffic($startingDate){
    // SELECT id FROM `stats_PageTraffic` WHERE date > '2024-08-24 00:00:00' limit 1;
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    $query = $db->select('stats_PageTraffic', 'stats_PageTraffic');
    $query->fields('stats_PageTraffic', ['id']);
    $query->condition('stats_PageTraffic.date', $startingDate,'>=');
    $query->range(0, 1);

    // Execute the request
    $result = $query->distinct()->execute()->fetchAll();
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
    return($result);
  }

  // Update the traffic statistics
  public function updatePageTraffic(){
    // Set the inspection date for yesterday.
    $startingDate = strtotime("yesterday");
    $endingDate = $startingDate + 24 * 3600;

    // Check if the visitros traffic entries are already provided.
    \Drupal::logger('reunir_crm')->notice("updatePageTraffic 1.");
    $existingEntries = $this->getCRMVisitorsTraffic(date("Y-m-d", $startingDate));
    if(count($existingEntries) > 0){
      return;
    }
    \Drupal::logger('reunir_crm')->notice("updatePageTraffic 2.");

    // Get the source traffic data between two intervals.
    $trafficList = $this->getVisitorsTraffic($startingDate, $endingDate);
    //ddl($trafficList, "Get the source traffic data between two intervals.");

    // Set the traffic list into visitors table.
    $this->setVisitorsTraffic($trafficList);

  }
}