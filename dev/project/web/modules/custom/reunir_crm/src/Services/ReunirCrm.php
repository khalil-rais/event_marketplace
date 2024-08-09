<?php

namespace Drupal\reunir_crm\Services;

use Drupal\paragraphs\Entity\Paragraph;
use Drupal\Core\Database\Connection;

class ReunirCrm {

  /**
   * The database service.
   *
   * @var \Drupal\Core\Database\Connection
   */
  protected $database;

  const FRONT_PAGE_ID = "26637";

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
        $nodePath = \Drupal::service('path_alias.manager')->getPathByAlias('/' . $nodePath);
        if(!empty($nodePath)){
          if (preg_match('/node\/(\d+)/', $nodePath, $matches)) {
            if(!empty($matches[1])){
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
    //public function getPageVisitors($pageUrl, $startingDate, $endingDate){
      $startingDate = strtotime($startingDate);	
      $endingDate = strtotime($endingDate);

      $query = $this->database->select('visitors', 'v');
      $query->fields('v', ['visitors_id']);
      $query->condition('bot', 1, '<>');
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
      if(isset($field_link_mono_1) &&
      $field_link_mono_1[0]['uri'] == $crmRows[$i]['redirect_url'] &&
      isset($field_text_long_mono_1) &&
      $field_text_long_mono_1[0]['value'] == $crmRows[$i]['title'] &&
      $field_image_mono_1 == $crmRows[$i]['file_name']){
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
        $image_data = file_get_contents ($image_source_path);
        $image_alt = $crmItem['title'];
        $image_object = \Drupal::service('file.repository')
                          ->writeData($image_data, $image_target_path);
        $paragraph->set('field_image_mono_1', [
            'target_id' => $image_object->id(),
            'alt' => $image_alt,
            'title' => $image_alt,
        ]);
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
      $paragraph->set('field_text_long_mono_1', $crmItem['title']);
      $paragraph->isNew();
      $paragraph->save();	
      
      $field_paragraph_multi_1[] = [
        'target_id' => $paragraph->id(),
        'target_revision_id' => $paragraph->getRevisionId(),
      ];
    }

    // Assign the paragraphs to the node
    $node->set('field_paragraph_multi_1', $field_paragraph_multi_1);
    $node->save();
  }

  public function updateCoupDeCoeur(){
    // Get the list of CoupDeCoeur rows.
    $crmRows = $this->getCrmPromotion(3);

    // Get the paragraph fiche en grille.
    $prgrphFicheEnGrille = $this->getFicheEnGrille(self::FRONT_PAGE_ID);

    // Update the paragraph fiche en grille.
    $this->updateFicheEnGrille($crmRows, $prgrphFicheEnGrille);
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
      if(isset($crmRowItem['nid'])){
        $field_content_multi_1[] = $crmRowItem['nid'];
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
}