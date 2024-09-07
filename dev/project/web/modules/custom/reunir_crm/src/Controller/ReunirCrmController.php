<?php

declare(strict_types = 1);

namespace Drupal\reunir_crm\Controller;


use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Drupal\visitors\VisitorsReportInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Routing\TrustedRedirectResponse;
use Drupal\Core\Url;

/**
 * Manage invoice access and generation.
 */
class ReunirCrmController extends ControllerBase {

  /**
   * The report service.
   *
   * @var \Drupal\visitors\VisitorsReportInterface
   */
  protected $report;

  /**
   * The database service.
   *
   * @var \Drupal\Core\Database\Connection
   */
  protected $database;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): ReunirCrmController {
    return new self(
      $container->get('visitors.report'),
      $container->get('database')

    );
  }

  /**
   * Constructs a Hours object.
   *
   * @param \Drupal\visitors\VisitorsReportInterface $report_service
   *   The report service.
   */
  public function __construct(VisitorsReportInterface $report_service, Connection $database) {

    $this->report = $report_service;
    $this->database = $database;

  }

  // Update Coup de Coeur.
  public function coup_de_coeur(){
    $crmService = \Drupal::service('reunir_crm.ReunirCrm');
    $crmService->updateCoupDeCoeur();
    return [
      '#type' => 'markup',
      '#markup' => 'Mise à jour de la section coup de cœur effectuée.',
    ];
  }

  // Update Home Page Carousel.
  public function carrousel_crm(){
    $crmService = \Drupal::service('reunir_crm.ReunirCrm');
    $crmService->updateHomePageCarousel();
    return [
      '#type' => 'markup',
      '#markup' => 'Mise à jour de la section carrousel effectuée.',
    ];
  }

  // Redirect to website related to the node dossier.
  public function visitFicheSite($numDossier){
    // Load the node having the numDossier
    //www_forward'

    $query = \Drupal::entityQuery('node')
    ->condition('type', 'fiche_etablissement')
    ->condition('field_text_mono_10', $numDossier)
    ->accessCheck(TRUE);
    $results = $query->execute();

    $output = [];

    foreach($results as $value){
      // Extract the node.
      $node = \Drupal::entityTypeManager()->getStorage('node')->load($value);
      // Load the establishment website link
      if(!empty($node->get('field_link_mono_1')->getValue())){
        $field_link_mono_1 = $node->get('field_link_mono_1')->getValue();
        if(!empty($field_link_mono_1[0]['uri'])){
          // Update the statistics when the user clics the external website link.
          $crmService = \Drupal::service('reunir_crm.ReunirCrm');
          $ficheId = $crmService->getFicheId($numDossier);
          $crmService->updatePageClickWebsite($ficheId);
          // Redirect to the establishment website link
          return new TrustedRedirectResponse($field_link_mono_1[0]['uri']);
        }
      }
    }
    // Redirect to the home page
    return $this->redirect('<front>');

  }

  public function debug($name = 'test')
  {
    $url = Url::fromRoute(
      'view.recherche_lieux_seminaires.page_1', [
        'view_id' => 'recherche_lieux_seminaires', 
        'display_id' => 'page_1',
      ],
      [
        'query' => [
          'field_taxo_mono_4_target_id[]' => 4588,
        ]
      ]
    );

    return new RedirectResponse($url->toString());
    // Update the traffic statistics
    // $crmService = \Drupal::service('reunir_crm.ReunirCrm');
    // $crmService->updateCoupDeCoeur();
    //$crmService->updatePageTraffic();

    // Update the clics statistics
    /*
    $crmService = \Drupal::service('reunir_crm.ReunirCrm');
    $crmService->setHomePageClics();*/

    // Update fiche statistics
    /*$crmService = \Drupal::service('reunir_crm.ReunirCrm');
    $crmService->updateFicheStats();*/

    // Update Top5
    /*$crmService = \Drupal::service('reunir_crm.ReunirCrm');
    $crmService->updateTop5();*/

    // Update Coup de Coeur.
    //$crmService = \Drupal::service('reunir_crm.ReunirCrm');
    //$crmService->updateCoupDeCoeur();

    // Update Home Page Carousel.
    /*$crmService = \Drupal::service('reunir_crm.ReunirCrm');
    $crmService->updateHomePageCarousel();*/

    //updateHomePageCarousel
    //$crmService->getPageVisitors('/node/26634', '', '');

    //$nodePath = $crmService->getNodePath('https://reunir.com/en/accueil_crm');
    //ddl($nodePath,"Node Path");

    /*$row = ['id' => 5747, 'display_stats' => 5];
    $pageVisitors = 10;
    $updatedRows = $crmService->updateCarouselStatisticRow($pageVisitors, $row);
    ddl($updatedRows,"debug updated rows");*/


    /*
      $crmService = \Drupal::service('reunir_crm.ReunirCrm');
      $crmService->updateHomePageCarousel();
    */

/*    
      // Connect to the database      
      \Drupal\Core\Database\Database::setActiveConnection('crm');
      $db = \Drupal\Core\Database\Database::getConnection();

      $today = date('Y-m-d H:i:s');      
      $query = $db->select('t_WebBanner', 't_WebBanner');
      $query->fields('t_WebBanner', ['tag_name']);
      $query->condition('t_WebBanner.type_id', 2);
      $query->condition('t_WebBanner.start_date', $today,'<=');
      $query->condition('t_WebBanner.end_date', $today,'>=');

      // Execute the request
      $tag_name = $query->distinct()->execute()->fetchAll();
      // Stop the connection
      \Drupal\Core\Database\Database::setActiveConnection();
      foreach ($tag_name as $val){
        $rows[] = [$val->tag_name];
      }
      //ddl($rows,"Listing Rows");
      \Drupal::logger('reunir-crm')->notice(var_export($rows,true));
*/      

/*
    $query = $this->database->select('visitors', 'v');
    $query->fields('v', ['visitors_url']);
    // $query->condition('bot', 1, '<>');
    // $query->addExpression('COUNT(DISTINCT visitor_id)', 'count');
    // $query->addExpression(
    //   visitors_date_format_sql('visitors_date_time', '%d'), 'day'
    // );
    // $query->groupBy('day');
    // visitors_date_filter_sql_condition($query);
    // 
    // if (!is_null($header)) {
    //   $query
    //     ->extend('Drupal\Core\Database\Query\TableSortExtender')
    //     ->orderByHeader($header);
    // }

    $results = $query->execute()->fetchAll();
    $rows = [];
    $i = 0;

    foreach ($results as $data) {
      $rows[] = $data;
    }
    ddl($rows,"Listing Visitors");
*/

    /*$query = \Drupal::entityQuery('path_alias');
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


}
