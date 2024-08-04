<?php

namespace Drupal\reunir_crm\Services;

use Drupal\paragraphs\Entity\Paragraph;


class ReunirCrm {

  public function getCrmCarousel() {
    $today = date('Y-m-d H:i:s');
    $rows = [];
      
    \Drupal\Core\Database\Database::setActiveConnection('crm');
    $db = \Drupal\Core\Database\Database::getConnection();
    $query = $db->select('t_WebBanner', 't_WebBanner');
    $query->fields('t_WebBanner', ['file_name','redirect_url','display_stats']);
    $query->condition('t_WebBanner.type_id', 2);
    $query->condition('t_WebBanner.status_id', 1);
    $query->condition('t_WebBanner.start_date', $today,'<=');
    $query->condition('t_WebBanner.end_date', $today,'>=');

    // Execute the request
    $tag_name = $query->distinct()->execute()->fetchAll();
    // Stop the connection
    \Drupal\Core\Database\Database::setActiveConnection();
    foreach ($tag_name as $val){
      if(!empty($val->redirect_url)){
        $nodePath = explode('/',$val->redirect_url);
        if(is_array($nodePath)){
          $nodePath = end($nodePath);
          $nodePath = \Drupal::service('path_alias.manager')->getPathByAlias('/' . $nodePath);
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
        }
        else{
          $nodePath = '';
        }
      }
      $rows[] = [
        'file_name' => $val->file_name,
        'redirect_url' => $val->redirect_url,
        'display_stats' => $val->display_stats,
        'title' => $nodePath,
      ];
    }
    return $rows;
  }

  private function fetchParagraphInRows($paragraph,&$crmRows){
    $elementFound = false;
    $field_link_mono_1 = $paragraph->get('field_link_mono_1')->getValue();
    $field_text_long_mono_1 = $paragraph->get('field_text_long_mono_1')->getValue();
    $field_image_mono_1 = $paragraph->get('field_image_mono_1')->getValue();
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
        $paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')->load($field_paragraph_multi_1_value[$i]['target_id']);
        if(isset($paragraph)){
          $field_boolean_mono_1 = $paragraph->get('field_boolean_mono_1')->getValue();
          if($field_boolean_mono_1[0]['value'] == '1'){
            // Remove the carousel item paragraph entry if it is not in the row          
            if(!$this->fetchParagraphInRows($paragraph,$crmRows)){
              $field_paragraph_multi_1->removeItem($i);
            }          
            // If the carousel is identical to the row entry, remove it from the row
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

  public function updateHomePageCarousel(){

    // Get the list of CRM rows to be updated.
    $crmRows = $this->getCrmCarousel();
    // Remove from the node the paragraphs outdated and from the CRM rows the rows already provided.
    $this->removeCRMImageFromEntity('26637', $crmRows);
    // Add the CRM rows to the carousel.
    if(count($crmRows) > 0){
      $this->addCRMImageToEntity('26637', $crmRows);
    }
        
        
    // Information on file
    /*$file = \Drupal::entityTypeManager()->getStorage('file')->load('107727');
    ddl($file->getFilename(),"updateHomePageCarousel file");*/    

    //ddl($this->getCrmCarousel(),'updateHomePageCarousel 100');

    //$paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')->load('120639');
    //$paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')->load('120627');
    //$paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')->load('120628');
    //$paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')->load('120629');    


    // Supprimer les carrousels
    /*$node = \Drupal::entityTypeManager()->getStorage('node')->load('26637');
    $field_paragraph_multi_1 = $node->get('field_paragraph_multi_1');
    $field_paragraph_multi_1_value = $node->get('field_paragraph_multi_1')->getValue();
    //ddl(array_keys($field_paragraph_multi_1_value),"updateHomePageCarousel 21");
    if(is_array($field_paragraph_multi_1_value)){
      for($i=0; $i < count($field_paragraph_multi_1_value); $i++){
        $field_paragraph_multi_1->removeItem(0);
      }
    }
    $node->save();*/
    // Display the values
    //ddl($field_paragraph_multi_1, "updateHomePageCarousel 10");
    //$field_paragraph_multi_1->delete();
    //$node->save();
    //$node->set('field_paragraph_multi_1', $field_paragraph_multi_1);



    // Identifiant du carousel de la page échantillon.    
    /*$node = \Drupal::entityTypeManager()->getStorage('node')->load('26637');
    $field_paragraph_multi_1 = $node->get('field_paragraph_multi_1')->getValue();
    $paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')->load('120639');
    $field_paragraph_multi_1[] = [
      'target_id' => $paragraph->id(),
      'target_revision_id' => $paragraph->getRevisionId(),
    ];
    $node->set('field_paragraph_multi_1', $field_paragraph_multi_1);
    $node->save();*/


    //ddl($node->get('field_paragraph_multi_1')->getValue(),"updateHomePageCarousel 1");

    
    /*$current = $node->get('NODE_FIELD_NAME')->getValue();
    $current[] = array(
        'target_id' => $paragraph->id(),
        'target_revision_id' => $paragraph->getRevisionId(),
      );
    $node->set('NODE_FIELD_NAME', $current);
    $node->save();*/    

    

    /*
    $image_source_path = 'https://static2.reunir.com/images/banner/20240802050359_20200825152855.jpg';
    $image_target_path = 'public://carrousel-images/peff.jpg';
    $image_data = file_get_contents ($image_source_path);
    $image_alt = 'some alt text';
    $image_object = \Drupal::service('file.repository')
                      ->writeData($image_data, $image_target_path);
    $paragraph = \Drupal::entityTypeManager()
                    ->getStorage('paragraph')->load('120639');
    $paragraph->set('field_image_mono_1', [
        'target_id' => $image_object->id(),
        'alt' => $image_alt,
        'title' => $image_alt,
    ]);
    $paragraph->save();
    */

    /*    
    $paragraph = \Drupal::entityTypeManager()->getStorage('paragraph')->load('120639');
    $field_boolean_mono_1 = $paragraph->get('field_boolean_mono_1')->getValue();
    $field_link_mono_1 = $paragraph->get('field_link_mono_1')->getValue();
    $field_text_long_mono_1 = $paragraph->get('field_text_long_mono_1')->getValue();
    $field_image_mono_1 = $paragraph->get('field_image_mono_1')->getValue();
    $field_text_alignement = $paragraph->get('field_text_alignement')->getValue();
    ddl($field_text_alignement,"updateHomePageCarousel 6");
    */

        // Ajout du champ alignement
    /*
    $paragraph->set('field_text_alignement', '2'); 
    $paragraph->save();*/

    // Set field_boolean_mono_1
    //$paragraph->set('field_boolean_mono_1', true); 

    // Set field_link_mono_1
    /*$paragraph->set('field_link_mono_1', [
      'uri' => 'https://google.com',      
      'title' => 'Title',      
      'options' => [
        'attributes' => [      
          'target' => '_blank',
          'alt' => 'my link',
        ]
      ]      
      ]
    ); 
    */

    // Set field_text_long_mono_1
    //$paragraph->set('field_text_long_mono_1', 'My first CRM Example'); 
    //$paragraph->save();

    // Set field_image_mono_1

    /*
    // $node = \Drupal::entityTypeManager()->getStorage('node')->load('26637');
    // ddl($node->get('field_paragraph_multi_1')->getValue(),"updateHomePageCarousel");

    // Create a new paragraph element
    $paragraph = Paragraph::create(['type' => 'carrousel_item',]);
    //$paragraph->set('TEXT_FIELD_NAME', $content); 
    $paragraph->set('field_boolean_mono_1', true); 
    
    //if ($fid) {
    //  $file = file_load($fid);
    //  $paragraph->set('IMAGE_FIELD_NAME', $file);
    //}
    $paragraph->isNew();
    $paragraph->save();	
    ddl("New paragraph with id " . $paragraph->id() . " is created.","updateHomePageCarousel");
    */

      
    // Grab any existing paragraphs from the node, and add this one 
    /*$current = $node->get('NODE_FIELD_NAME')->getValue();
    $current[] = array(
        'target_id' => $paragraph->id(),
        'target_revision_id' => $paragraph->getRevisionId(),
      );
    $node->set('NODE_FIELD_NAME', $current);
    $node->save();*/
    
    
  }

}