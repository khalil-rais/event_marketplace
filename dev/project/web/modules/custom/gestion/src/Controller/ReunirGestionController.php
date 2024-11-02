<?php

declare(strict_types = 1);

namespace Drupal\gestion\Controller;


use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Drupal\Core\Url;

/**
 * Manage invoice access and generation.
 */
class ReunirGestionController extends ControllerBase {

  /**
   * @param $region_id
   * @param $region_label
   * @return array
   */
  public function etablissement_region($region_id, $region_label): RedirectResponse
  {
    
    if(is_numeric($region_id)){
      // Lookup new id from the migration tables
      $lookup = \Drupal::service('migrate.lookup');
      $lookupOuput = $lookup->lookup('reunir_region', [$region_id]);
      //$path = '/etablissement?field_taxo_mono_1_target_id[]=' . $lookupOuput[0]['tid'];
      $path = $lookupOuput[0]['tid'];
      if(is_numeric($path)){
        $url = Url::fromRoute(
          'view.recherche_lieux_seminaires.page_1', [
            'view_id' => 'recherche_lieux_seminaires',
            'display_id' => 'page_1',
          ],
          [
            'query' => [
              'field_taxo_mono_1_target_id[]' => $path,
            ]
          ]
        );
        return new RedirectResponse($url->toString());
      }
    }
    $url = Url::fromRoute(
      'view.recherche_lieux_seminaires.page_1', [
        'view_id' => 'recherche_lieux_seminaires',
        'display_id' => 'page_1',
      ],
    );
    return new RedirectResponse($url->toString());
  }

  /**
   * @param $departement_id
   * @param $departement_label
   * @return array
   */
  public function etablissement_departement($departement_id, $departement_label): RedirectResponse
  {
    
    if(is_numeric($departement_id)){
      // Lookup new id from the migration tables
      $lookup = \Drupal::service('migrate.lookup');
      $lookupOuput = $lookup->lookup('reunir_departement', [$departement_id]);
      //$path = '/etablissement?field_taxo_mono_2_target_id[]=' . $lookupOuput[0]['tid'];
      $path = $lookupOuput[0]['tid'];
      if(is_numeric($path)){
        $url = Url::fromRoute(
          'view.recherche_lieux_seminaires.page_1', [
            'view_id' => 'recherche_lieux_seminaires',
            'display_id' => 'page_1',
          ],
          [
            'query' => [
              'field_taxo_mono_2_target_id[]' => $path,
            ]
          ]
        );
        return new RedirectResponse($url->toString());
      }
    }
    $url = Url::fromRoute(
      'view.recherche_lieux_seminaires.page_1', [
        'view_id' => 'recherche_lieux_seminaires',
        'display_id' => 'page_1',
      ],
    );
    return new RedirectResponse($url->toString());
  }

  /**
   * @param $ville_id
   * @param $ville_label
   * @return array
   */
  //public function content($name)
  public function etablissement_ville($ville_id, $ville_label): RedirectResponse
  {
    if(is_numeric($ville_id)){
      // Lookup new id from the migration tables
      $lookup = \Drupal::service('migrate.lookup');
      $lookupOuput = $lookup->lookup('reunir_ville', [$ville_id]);
      $path = $lookupOuput[0]['tid'];
      if(is_numeric($path)){
        $url = Url::fromRoute(
          'view.recherche_lieux_seminaires.page_1', [
            'view_id' => 'recherche_lieux_seminaires',
            'display_id' => 'page_1',
          ],
          [
            'query' => [
              'field_taxo_mono_4_target_id[]' => $path,
            ]
          ]
        );
        return new RedirectResponse($url->toString());
      }
    }
    $url = Url::fromRoute(
      'view.recherche_lieux_seminaires.page_1', [
        'view_id' => 'recherche_lieux_seminaires',
        'display_id' => 'page_1',
      ],
    );
    return new RedirectResponse($url->toString());
  }

  /**
   * @param $name
   * @return array
   */
  //public function content($name)
  public function debug_route($name): RedirectResponse
  {
    $route_name = 'view.recherche_lieux_seminaires.page_1';
    $route_params = [
      "view_id" => "recherche_lieux_seminaires",
      "display_id" => "page_1"
    ];

    $path = \Drupal\Core\Url::fromRoute($route_name, $route_params)->toString();
    $response = new RedirectResponse($path);
    $response->send();

    /*
    $route_name = 'view.recherche_lieux_seminaires.page_1';
    $route_params = [
      "view_id" => "recherche_lieux_seminaires",
      "display_id" => "page_1"
    ];
    $this->redirect($route_name, $route_params);
    */
    /*
    return [
      '#type' => 'markup',
      '#markup' => $this->t('Hello @name .', array('@name' => $name)),
    ];*/
  }


  /**
   * @param $name
   * @return array
   */
  //public function content($name)
  public function debug($name)
  {
    // Process the visitors file
/*
    $crmService = \Drupal::service('reunir_crm.ReunirCrm');
    $crmService->updatePageTraffic();
    //$crmService->getHostingRawFicheStats();
*/
    // Route to specific node.
    //  	/www_forward/14591/
    /*
    ddl("Route to specific node","Debug 2");

    $query = \Drupal::entityQuery('path_alias');
    //https://www.reunir.com/fr/domaines-saint-endreol-golf-spa-resort-2136
    $query->condition('path', '2136', 'CONTAINS'); //searching the title for a search term
    $query->accessCheck(TRUE);
    $path_ids = $query->execute();
    var_dump($path_ids);
    ddl($path_ids,"debug output");*/

    //return $this->redirect('entity.node.canonical', ['node' => '26589']);

    /*$routeName = 'entity.node.canonical';
    //$routeParameters = ['node' => $nodeId];
    $routeParameters = ['node' => '26589'];
    $url = \Drupal::url($routeName, $routeParameters);
    return new RedirectResponse($url);*/

    //Extracting the taxonomy having specific names
    /*
    $query = \Drupal::entityQuery('taxonomy_term');
    $query->condition('name', 'Paris', 'CONTAINS'); //searching the title for a search term
    $query->condition('vid', ['ville', 'departement', 'region'], 'IN'); //searching the title for a search term
    $query->accessCheck(TRUE);
    $term_ids = $query->execute();
    $terms = \Drupal\taxonomy\Entity\Term::loadMultiple($term_ids);  //process the nodes however is desired
    $result = [];
    foreach($terms as $term){
        //$result[] = $term->id();
        $result[] = $term->bundle();
    }
    ddl($result, "Debug 2 ");
    */

    /*
    $query = \Drupal::entityQuery('node')
      ->condition('type', 'fiche_etablissement')
      ->condition('field_taxo_mono_4', 887)
      //->condition('nid', '98', '<>')      
      ->accessCheck(TRUE);
    $results = $query->execute();
    //ddl(count($results), "count result");
    // Loading the nodes info
    foreach($results as $value){
      $node = \Drupal::entityTypeManager()->getStorage('node')->load($value);
      ddl($node->id(), 'node id2');
      if(!empty($node->get('field_image_multi_1')->getValue())){
        $field_image_multi_1 = $node->get('field_image_multi_1')->getValue()[0]['target_id'];
        //$file = \Drupal\file\Entity\File::load($fid);
        $file = \Drupal::entityTypeManager()->getStorage('file')->load($field_image_multi_1);
        $alias = \Drupal::service('path_alias.manager')->getAliasByPath('/node/'.$node->id());
        //ddl($file->getFileUri(), 'file presentation');
      }
      if(!empty($node->get('field_tags')->getValue())){
        $field_tags = $node->get('field_tags')->getValue();
        if(!empty($field_tags)){
          foreach($field_tags as $field_tags_value){
            if(isset($field_tags_value['target_id'])){
              $taxo = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($field_tags_value['target_id']);
              if(!empty($taxo->get('field_image_mono')->getValue())){
                ddl($taxo->get('field_image_mono')->getValue(),"field_image_mono");
              }
            }
          }
        }        
      }
      //ddl($node->get('field_image_multi_1')->getValue(),'field_image_multi_1');
      //ddl($node->get('field_tags')->getValue(),'field_tags');      
    }
    //ddl($results,"fiche_etablissement 2");
    */

    /*
    $lookup = \Drupal::service('migrate.lookup');
    $lookupOuput = $lookup->lookup('reunir_ville', [16]);
    ddl($lookupOuput,"ReunirGestionController:debug");*/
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
