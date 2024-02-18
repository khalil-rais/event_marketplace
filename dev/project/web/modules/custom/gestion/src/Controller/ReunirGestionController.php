<?php

declare(strict_types = 1);

namespace Drupal\gestion\Controller;


use Drupal\Core\Controller\ControllerBase;

/**
 * Manage invoice access and generation.
 */
class ReunirGestionController extends ControllerBase {

  /**
   * @param $name
   * @return array
   */
  //public function content($name)
  public function debug($name)
  {
    $lookup = \Drupal::service('migrate.lookup');
    $lookupOuput = $lookup->lookup('reunir_ville', [16]);
    ddl($lookupOuput,"ReunirGestionController:debug");
/*
array:1 [▼
  0 => array:1 [▼
    "tid" => "623"
  ]
]
*/
    return [
      '#type' => 'markup',
      '#markup' => $this->t('Hello @name .', array('@name' => $name)),
    ];
  }


  /**
   * @param $name
   * @return array
   */
  //public function content($name)
  public function debug2($name)
  {
    $entity = \Drupal::entityTypeManager()->getStorage('node')->load(98);
    $field_paragraph_multi_2 = $entity->get('field_paragraph_multi_2')->getValue();
    foreach($field_paragraph_multi_2 as $key => $value){
      if (isset($value['target_id'])){
        $contenu_editorial = \Drupal::entityTypeManager()->getStorage('paragraph')->load($value['target_id']);
        if(isset($contenu_editorial)){
          if($contenu_editorial->bundle() == 'texte_libre'){
            foreach ($contenu_editorial->get('field_html_mono_1')->getValue() as $field_html_mono_1){
              if(isset($field_html_mono_1['value'])){
                //dpm($field_html_mono_1['value']);
                preg_match_all('/<h3>(.*?)<\/h3>/s', $field_html_mono_1['value'], $matches);
                //dpm($matches);
              }
            }
            //dpm($contenu_editorial->get('field_html_mono_1')->getValue());
          }
          elseif($contenu_editorial->bundle() == 'bi_paragraphe'){
            foreach ($contenu_editorial->get('field_html_multi_1')->getValue() as $field_html_multi_1){
              if(isset($field_html_multi_1['value'])){
                //'#<\s*?code\b[^>]*>(.*?)</code\b[^>]*>#s'
                //'#<\s*?h3\b[^>]*>(.*?)</h3\b[^>]*>#s'
                //$output = $this->getTextBetweenTags($field_html_multi_1['value'], 'h3');
                $output = $this->getTextBetweenTags($field_html_multi_1['value'], ['h2','h3']);
                if(!empty($output)){
                }
                
                // dpm($field_html_multi_1['value']);
                dpm($output);
                /*$matches = [];
                $output = preg_match_all('#<\s*?h3\b[^>]*>(.*?)</h3\b[^>]*>#s', $field_html_multi_1['value'], $matches);
                dpm($output);*/
              }
            }
            /*preg_match_all('/<h3>(.*?)<\/h3>/s', $contenu_editorial->get('field_html_multi_1')->getValue(), $matches);
            dpm($matches);
            dpm($contenu_editorial->get('field_html_multi_1')->getValue());*/
          }
          // dpm($contenu_editorial->bundle());
        }
        else{
          dpm($value['target_id'] . " is not found");
        }
      }
      //
    }
    dpm($field_paragraph_multi_2);


    return [
      '#type' => 'markup',
      '#markup' => $this->t('Hello @name .', array('@name' => $name)),
    ];
  }

  public function getTextBetweenTags($string, $tagnames) {
    foreach($tagnames as $tagname){
      $pattern = "/<$tagname ?.*>(.*)<\/$tagname>/";
      preg_match($pattern, $string, $matches);
      if(isset($matches[1])){
        return $matches[1];
      }
    }
    return '';
  }


  public function etablissement()
  {
    $name = "karamba";
    return [
      '#type' => 'markup',
      '#markup' => $this->t('Hello @name .', array('@name' => $name)),
    ];
  }
}
