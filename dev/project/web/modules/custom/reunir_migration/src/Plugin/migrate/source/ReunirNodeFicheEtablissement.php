<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_node_fiche_etablissement",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirNodeFicheEtablissement extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('catalogue_etablissement', 'n')->distinct();

    $query->fields('n', [        
      'nom',
      'id',
      'region',
      'departement_id',
      'adresse_ligne1',
      'adresse_ligne2',
      'code_postal',
      'ville',
      'ville_id',
      'pays_id',
      'email',
      'web',
      'accomodation',
      'nb_chambres',
      'nb_salles',
      'en_ville',
      'video_youtube',
      'fax',
      'telephone',
      'etoiles',
      'longitude',
      'latitude',
      'fiche_id',
      'type',
      'nb_amphis',
      'nb_auditoriums',
      'groupe_id',
    ]);

    $query->fields('geo_pays',['iso1']);
    $query->fields('catalogue_contenueditorialtranslation',['texte']);
    $query->fields('catalogue_fiche',['pdf','surface','display','slug','num_dossier_id']);
    $query->addField('catalogue_fiche','id','catalogue_fiche_id');
    $query->fields('catalogue_dossier',['num_dossier']);
    $query->fields('catalogue_etablissementtranslation',['parking']);
    
    $query->leftJoin('geo_pays', 'geo_pays','n.pays_id = geo_pays.id');
    $query->leftJoin('catalogue_contenueditorial', 'catalogue_contenueditorial','n.fiche_id = catalogue_contenueditorial.fiche_id');
    $query->leftJoin('catalogue_contenueditorialtranslation', 'catalogue_contenueditorialtranslation','catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id');
    $query->leftJoin('catalogue_fiche', 'catalogue_fiche','catalogue_fiche.id = n.fiche_id');
    $query->leftJoin('catalogue_dossier', 'catalogue_dossier','catalogue_fiche.num_dossier_id = catalogue_dossier.id');
    $query->leftJoin('catalogue_etablissementtranslation', 'catalogue_etablissementtranslation','catalogue_etablissementtranslation.model_id = n.id');
    $query->leftJoin('catalogue_millesime', 'catalogue_millesime','catalogue_millesime.id = catalogue_fiche.millesime_id');


    //$query->condition('n.id', ['8891885'], 'IN');
    //$query->condition('num_dossier', ['336','1229'], 'IN');
    $query->condition('num_dossier', ['454','1382','6048','11300','15563','15594','15724','15738','15739','15740','15753','99999'], 'Not IN');
    $query->isNotNull('n.nom');
    $query->condition('catalogue_contenueditorial.type', '1');
    $query->condition('catalogue_millesime.contentType', 'web');
    $query->condition('catalogue_etablissementtranslation.language_id', '1');
    //$query->condition('num_dossier', ['2629'], 'IN');

    //$query->condition('catalogue_fiche.display', 1);
    //$Group = $query->orConditionGroup()
    //->condition('catalogue_millesime.contentType', 'web')
    //->condition('catalogue_fiche.webOnly', 1);
    //$query->condition($Group);    

    //$query->orderBy('n.nid', 'DESC');
    //$query->range(0,100);
    // echo $query->__toString() . "\n";

    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {

    // Remove entries whose title is empty.
    //var_dump("prepareRow 1");
    $nom = $row->getSourceProperty('nom');
    if(empty($nom)){
      //var_dump("Empty name");
      return false;
    }


    // Check if the id is the max of the list
    //var_dump("prepareRow 2");
    if(empty($row->getSourceProperty('num_dossier'))){
      //var_dump("Empty num dossier");
      return false;
    }
    $query = $this->select('catalogue_etablissement', 'catalogue_etablissement');
    $query->fields('catalogue_dossier',['num_dossier']);
    $query->addExpression('MAX([catalogue_etablissement].[id])', 'id');

    $query->leftJoin('catalogue_fiche', 'catalogue_fiche','catalogue_fiche.id = catalogue_etablissement.fiche_id');
    $query->leftJoin('catalogue_dossier', 'catalogue_dossier','catalogue_dossier.id = catalogue_fiche.num_dossier_id');
    $query->leftJoin('catalogue_contenueditorial', 'catalogue_contenueditorial','catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id');

    $query->condition('catalogue_dossier.num_dossier', [$row->getSourceProperty('num_dossier')], 'IN');
    $query->condition('catalogue_contenueditorial.type', '1');

    $tags = $query->execute()->fetchAll();
    if(isset($tags[0]['id'])){
      if($tags[0]['id'] != $row->getSourceProperty('id')){
        //This is not the max so we will reject it
        //var_dump($row->getSourceProperty('id') . " is False.");
        return false;
      }
    }
    //var_dump($row->getSourceProperty('id') . " is Max for: " . $row->getSourceProperty('num_dossier'));

    // Extracting the number of stars.
    //var_dump("prepareRow 3");
    $etoiles = $row->getSourceProperty('etoiles');
    if ($etoiles == 0){
      $row->setSourceProperty('etoiles','');
    }

    $longitude = $row->getSourceProperty('longitude');
    if ($longitude == 0){
      $row->setSourceProperty('longitude','');
    }

    $latitude = $row->getSourceProperty('latitude');
    if ($latitude == 0){
      $row->setSourceProperty('latitude','');
    }

    $body = $row->getSourceProperty('texte');
    if(!empty($body)){
      $summary = $body;
      $body = '<div class="title">Présentation du lieu</div>' . 
      '<div class="black-description">' .
      $body .
      '</div>';
      
      $row->setSourceProperty('texte',$body);

      //Extract the summary
      //var_dump("prepareRow 4");
      $array_of_words = explode(" ", trim(preg_replace('!\s+!', ' ', strip_tags($summary))));
      $number_of_letters = 0;
      $word_index = 0;
      $summary = '';
      while($word_index < count($array_of_words) && strlen($summary) < 200){
        $summary .= ' ' . $array_of_words[$word_index];
        $word_index ++;
      }      
      $summary .= '...' ;
      $row->setSourceProperty('summary',$summary);
      $row->setDestinationProperty('summary', $row->getSourceProperty('summary'));
    }

    $web = $row->getSourceProperty('web');
    if(!empty($web)){
      if (! str_starts_with($web, 'http')) {
        $web = 'http://' . $web;
        $row->setSourceProperty('web',$web);
      }
    }

    $display = $row->getSourceProperty('display');
    if(!empty($display) && $display == 1){
      $row->setSourceProperty('display',true);
    }
    else{
      $row->setSourceProperty('display',false);
    }

    $surface = $row->getSourceProperty('surface');
    /*
      1: Double page
      2: Page
      3: Demi-page
      4: Quart de page
      5: Light
      6: Web
      7: Gratuit
      8: Indéfini
    */
    if(!empty($surface) && ($surface == 7 || $surface == 3)){
      $row->setSourceProperty('surface',true);
    }
    else{
      $row->setSourceProperty('surface',false);
    }

    // Extraction des informations sur la salle.
    //var_dump("prepareRow 5");
    $query = $this->select('catalogue_salle', 'prgrph')
      ->fields('prgrph',['id','index']);
    $query->condition('prgrph.fiche_id', $row->getSourceProperty('fiche_id'));


    $tags = $query->execute()->fetchAll();
    $tags_ordered = [];    
    if(count($tags) > 0){
      foreach ($tags as $values){
        if(isset($values['index'])){
          $tags_ordered[$values['index']] = [
            'value' => $values['id']
          ];
        }
      }
      ksort($tags_ordered);
    }
    $row->setSourceProperty('salle_infos', $tags_ordered);
    $row->setDestinationProperty('salle_infos', $row->getSourceProperty('salle_infos'));

    // Extraction des images Carroussel.
    //var_dump("prepareRow 6");
    $fiche_id = $row->getSourceProperty('fiche_id');
    if(!empty($row->getSourceProperty('num_dossier'))){
        $query = $this->select('catalogue_picture', 'fm')
        ->fields('fm',['id','ranking_score']);
        //$query->condition('fm.numDossier', ['15581', '15583'], 'IN');
        //$query->condition('fm.fiche_id', $fiche_id);
        $query->condition('fm.numDossier', $row->getSourceProperty('num_dossier'));
        $tags = $query->execute()->fetchAll();
        $tags_ordered = [];      
        if(count($tags) > 0){
          foreach ($tags as $values){
            if(isset($values['ranking_score'])){
              if(!isset($tags_ordered[$values['ranking_score']])){
                $tags_ordered[$values['ranking_score']] = [
                  'value' => $values['id']
                ];
              }
              else{
                $tags_ordered[] = [
                  'value' => $values['id']
                ];
              }
            }
          }
          ksort($tags_ordered);
        }
        // Cancel the insertion as there are no images.
        else{
          //var_dump("Cancel: no images for " . $row->getSourceProperty('num_dossier'));
          return false;
        }
        $row->setSourceProperty('list_images', $tags_ordered);
        $row->setDestinationProperty('list_images', $row->getSourceProperty('list_images'));
    }
    else{
      //var_dump("Cancel: no fiches");
      return false;
    }

    //Extracting the Meeting Facilities meeting_facilities_id
    $fiche_id = $row->getSourceProperty('fiche_id');
    if(!empty($fiche_id)){
      $query = $this->select('catalogue_contenueditorialtranslation', 'prgrph')
      ->fields('prgrph',['id']);
      $query->leftJoin(
      'catalogue_contenueditorial', 
      'catalogue_contenueditorial', 
      'prgrph.model_id = catalogue_contenueditorial.id');
      $query->condition('catalogue_contenueditorial.fiche_id', $fiche_id);
      $query->condition('catalogue_contenueditorial.type', ['4', '5'], 'IN');
      $query->orderBy('catalogue_contenueditorial.type', 'ASC');
      $tags = $query->execute()->fetchAll();
        $tags_ordered = [];      
        if(count($tags) > 0){
          foreach ($tags as $values){
            if(isset($values['id'])){
              $tags_ordered[] = [$values['id']];
            }
          }
        }
        $row->setSourceProperty('meeting_facilities_id', $tags_ordered);
        $row->setDestinationProperty('meeting_facilities_id', $row->getSourceProperty('meeting_facilities_id'));
    }    

    //Extracting the slug
    $slug = $row->getSourceProperty('slug');
    if(!empty($slug)){
      $num_dossier = $row->getSourceProperty('num_dossier');
      if(!empty($num_dossier)){
        $row->setSourceProperty('slug','/' . $slug . '-' . $num_dossier);
      }
      else{
        $row->setSourceProperty('slug','/' . $slug );
      }
    }

    //Extracting the group logos
    //var_dump("prepareRow 9");
    $num_dossier = $row->getSourceProperty('num_dossier');
    if(!empty($num_dossier)){
      $file_source = [];
      $logos = [
        'logo',
        'logo1',
        'logo2',
      ];
      $logos_test = [
        'logo_test_id',
        'logo1_test_id',
        'logo2_test_id',
      ];
      //$prefix = '/home/reunirse/www/dev/reunir/dev/';
      $prefix = '/home/reunir/www/www/dev/';

      $query = $this->select('catalogue_etablissement', 'n')
      ->fields('n',['id','logo','logo1','logo2',
      'logo_test_id','logo1_test_id','logo2_test_id']);

      $query->leftJoin(
      'catalogue_fiche',
      'catalogue_fiche',
      'catalogue_fiche.id = n.fiche_id');
      $query->leftJoin(
      'catalogue_dossier',
      'catalogue_dossier',
      'catalogue_dossier.id = catalogue_fiche.num_dossier_id');

      $query->condition('catalogue_dossier.num_dossier', $num_dossier);
      // Condition ajoutée car il ne faut pas multiplier les logos.
      $query->condition('n.id', $row->getSourceProperty('id'));
      $tags = $query->execute()->fetchAll();

      $tags_ordered = [];
      if(count($tags) > 0){
        $file_source = [];
        foreach ($tags as $values){
          //Parcourir les logos de base
          foreach ($logos as $logosValue){
            if(!empty($values[$logosValue])){
              $file_name = explode(".", $values[$logosValue]);
              if(isset($file_name[0]) && file_exists($prefix . $values[$logosValue])){
                $file_source[strtolower($file_name[0])] = [
                  'source' => $prefix . $values[$logosValue],
                  'title' => '',
                  'alt' => '',
                ];
              }
            }
          }
        }

        //Parcourir les logos test
        foreach ($tags as $values){
          foreach ($logos_test as $logosValue){
            if(!empty($values[$logosValue])){
              $query = $this->select('catalogue_logo', 'n')
              ->fields('n',['image_web','label']);
              $query->condition('n.id', $values[$logosValue]);
              $tags_tmp = $query->execute()->fetchAll();
              if(count($tags_tmp) > 0){
                //var_dump("Query Result");
                //var_dump($tags_tmp);
                foreach ($tags_tmp as $tags_tmp_value){
                  $file_name = explode(".", $tags_tmp_value['image_web']);
                  if(isset($file_name[0]) && file_exists($prefix . $tags_tmp_value['image_web']) )
                  $file_source[strtolower($file_name[0])] = [
                    'source' => $prefix . $tags_tmp_value['image_web'],
                    'title' => $tags_tmp_value['label'] ? $tags_tmp_value['label']: '',
                    'alt' => $tags_tmp_value['label'] ? $tags_tmp_value['label']: '',
                  ];
                }
              }
            }
          }
        }
      }
      if(!empty($file_source)){
        $file_source =  array_values($file_source);
        $row->setSourceProperty('file_source', $file_source);
      }
    }

  //Extracting of fiches ids
  if(!empty($num_dossier)){

    $query = $this->select('catalogue_contenueditorial', 'n');

    $query->fields('n', [
      'fiche_id',
    ]);

    $query->leftJoin(
      'catalogue_etablissement',
      'catalogue_etablissement',
      'catalogue_etablissement.fiche_id = n.fiche_id'
    );
    $query->leftJoin(
      'catalogue_fiche',
      'catalogue_fiche',
      'catalogue_fiche.id = catalogue_etablissement.fiche_id'
    );
    $query->leftJoin(
      'catalogue_dossier',
      'catalogue_dossier',
      'catalogue_dossier.id = catalogue_fiche.num_dossier_id'
    );


    //$query->condition('n.fiche_id', ['9379'], 'IN');
    $query->condition('n.type', '1', '<>');
    $query->condition('catalogue_dossier.num_dossier', $num_dossier);
    $query->condition('catalogue_fiche.display', '1');
    //$query->condition('catalogue_etablissement.fiche_id', $row->getSourceProperty('fiche_id'));

    $query->condition('n.type', '1', '<>');
    $query->orderBy('n.fiche_id', 'ASC');

    $query->distinct();

    $tags = $query->execute()->fetchAll();

    $tags_ordered = [];
    $fiche_id_list = [];
    if(count($tags) > 0){
      foreach ($tags as $values){
        // add the fiche id into a list
        $fiche_id_list[] = $values['fiche_id'];
        //$fiche_id_list[0] = $values['fiche_id'];
      }
    }
    //$fiche_id_list = '835';
    $row->setSourceProperty('fiche_id_list', $fiche_id_list);
  }

  //Ajout du prefixe pour le fichier pdf
  //var_dump("prepareRow 10");
  if(!empty($row->getSourceProperty('pdf')) && file_exists($prefix . $row->getSourceProperty('pdf'))){
    $row->setSourceProperty('pdf', $prefix . $row->getSourceProperty('pdf'));
  }
  elseif(file_exists($prefix . 'uploads/fiches/' . $num_dossier . '/pdf/' . $num_dossier . '.pdf')) {
    $row->setSourceProperty('pdf', $prefix . 'uploads/fiches/' . $num_dossier . '/pdf/' . $num_dossier . '.pdf');
  }

  //Ajout des informations des personnes de contact
  //var_dump("prepareRow 11");
  if(!empty($row->getSourceProperty('id'))){

    $query = $this->select('catalogue_contact', 'catalogue_contact')
    ->fields('catalogue_contact',['id','etablissement_id','nom_prenom','telephone', 'portable','email','fax'])
    ->fields('catalogue_typecontact',['nom']);
    $query->leftJoin(
    'catalogue_typecontact',
    'catalogue_typecontact',
    'catalogue_typecontact.id = catalogue_contact.type_id');
    $query->condition('catalogue_contact.etablissement_id', $row->getSourceProperty('id'));
    $query->condition('catalogue_typecontact.language_id', '1');

    $tags = $query->execute()->fetchAll();
    $contact_id_list = [];
    if(count($tags) > 0){
      //var_dump("contact tags");
      //var_dump($tags);
      foreach ($tags as $values){
        // add the fiche id into a list
        $contact_id_list[] = $values['id'];
      }
    }
    $row->setSourceProperty('contact_id', $contact_id_list);
    //$row->setDestinationProperty('meeting_facilities_id', $row->getSourceProperty('meeting_facilities_id'));
  }

    

    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    $fields = [
      'nom' => $this->t('Etablissement title'),
      'region' => $this->t('Region'),
      'departement_id' => $this->t('Department'),
      'adresse_ligne1' => $this->t('Adresse Ligne 1'),
      'adresse_ligne2' => $this->t('Adresse Ligne 2'),
      'code_postal' => $this->t('Code Postal'),
      'ville' => $this->t('Ville'),
      'iso1' => $this->t('Code Pays'),
      'ville_id' => $this->t('Identifiant Ville'),
      'pays_id' => $this->t('Identifiant Pays'),
      'email' => $this->t('E-Mail'),
      'web' => $this->t('Site web'),
      'accomodation' => $this->t('Nbr Persons'),
      'nb_chambres' => $this->t('Nbr Chambres'),
      'nb_salles' => $this->t('Nbr Salles'),
      'en_ville' => $this->t('In City'),
      'video_youtube' => $this->t('Youtube Video Code'),
      'fax' => $this->t('Fax'),
      'telephone' => $this->t('Telephone'),
      'etoiles' => $this->t('Stars'),
      'longitude' => $this->t('Longitude'),
      'latitude' => $this->t('Latitude'),
      'texte' => $this->t('Presentation'),
      'fiche_id' => $this->t('Identifiant Fiche'),
      'display' => $this->t('Is Published'),
      'type' => $this->t('Type de Lieu'),
      'surface' => $this->t('Surface Gratuite'),
      'salle_infos' => $this->t('Informations Salles'),
      'list_images' => $this->t('Liste des Images'),
      'pdf' => $this->t('Brochure'),
      'groupe_id' => $this->t('Groupe id'),
    ];
    return $fields;
  }

/*



        'country_code' => [
          'type' => 'varchar',
          'length' => 2,
        ],
        'administrative_area' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'locality' => [
          'type' => 'varchar',
          'length' => 255,
        ],

        

        'sorting_code' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'address_line3' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'organization' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'given_name' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'additional_name' => [
          'type' => 'varchar',
          'length' => 255,
        ],
        'family_name' => [
          'type' => 'varchar',
          'length' => 255,
        ],


*/

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['id']['type'] = 'integer';
    return $ids;
  }

}

/*
MariaDB [migrate]> 
select * from catalogue_fiche left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
left join 

where num_dossier = 1013 ;
+------+------+--------------+---------+----------------+------+---------+---------+-----------+------+------+---------+---------------------------+-----------------+----------+-----------+-------------+--------------+------+-------------------+------------+------------------+----------------------+-------------+----------------+-------------+---------------------+------------+----------+---------------------+----------+-----------+------------+-------------+----------------+---------------+------------------+------------------+---------------------+---------------+------------+-----------------+--------------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-----------------------------------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------------------------------------------------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+--------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------------+--------------+-------------+------------------------------+------------------+------+-------------+--------------+
| id   | __id | millesime_id | display | num_dossier_id | type | surface | webOnly | batdefdef | page | etat | codeweb | slug                      | have_web_images | surtitre | soustitre | lieu_custom | titre_custom | pdf  | image_vignette_id | editeur_id | editeur_password | ousereunir_main_page | rvs_version | rvs_sibling_id | is_modified | lastModified        | modifiedBy | lockData | lockTime            | lockedBy | syncHdPdf | clientType | textGetDate | textUpdateDate | imagesGetDate | imagesUpdateDate | webImagesGetDate | webImagesUpdateDate | putOnlineDate | batDate    | feedbackBatDate | finalBatDate | presentation                                                                                                                                                                                                                                                          | location                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | trafficAccess                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | meetingFacilities                                                                                                                                                                              | meetingFacilitiesAtCloseProximity | amenities                                                                                                                                                                                                                                                                                                                            | restaurantsBars                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | roomAccommodation                                                                                                                                             | leisureActivities                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | services                                                                                                           | rates                                                                                                                                                                                                                                                                                                | sellingPoints | ourCustomers | areaCovered | tags                         | pictures_updated | id   | num_dossier | commentaires |
+------+------+--------------+---------+----------------+------+---------+---------+-----------+------+------+---------+---------------------------+-----------------+----------+-----------+-------------+--------------+------+-------------------+------------+------------------+----------------------+-------------+----------------+-------------+---------------------+------------+----------+---------------------+----------+-----------+------------+-------------+----------------+---------------+------------------+------------------+---------------------+---------------+------------+-----------------+--------------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-----------------------------------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------------------------------------------------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+--------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------------+--------------+-------------+------------------------------+------------------+------+-------------+--------------+
| 4759 | 4759 |            1 |       0 |           2568 |    1 |       3 |       0 |      NULL |    0 |    0 |    NULL | hotel-amarante-golf-plaza |               0 | NULL     | NULL      | NULL        | NULL         | NULL |             64577 |       NULL | NULL             |                 NULL | PROD        |              0 |           0 | 2013-04-08 08:12:15 |          1 |        0 | 0000-00-00 00:00:00 |        0 |         0 |          0 | 0000-00-00  | 0000-00-00     | 0000-00-00    | 0000-00-00       | 0000-00-00       | 0000-00-00          | 0000-00-00    | 0000-00-00 | 0000-00-00      | 0000-00-00   | <p><span style="background-color: #ffffff;">A 1h de Nice, surplombant le bleu de la mer m&eacute;diterran&eacute;e, un h&ocirc;tel atypique dans un site d'exception pour des r&eacute;unions, s&eacute;minaires ou lancements de produits hors du commun.</span></p> | <p><span style="background-color: #ffffff;">Sur les collines de Sainte-Maxime, l'h&ocirc;tel Amarante Golf Plaza offre un panorama magnifique &agrave; 180&deg; sur la c&eacute;l&egrave;bre baie de Saint-Tropez.Dans ce havre de verdure, calme et volupt&eacute;, 93 chambres et 8 salles de conf&eacute;rence, orient&eacute;es plein sud, baign&eacute;es de lumi&egrave;re, b&eacute;n&eacute;ficient d'une vue imprenable sur les greens et le golfe de Saint-Tropez.</span></p> | <p><span class="Apple-style-span" style="background-color: #ffffff;"><strong>Gare :</strong></span><span style="background-color: #ffffff;">&nbsp;Saint-Rapha&euml;l (22 km).&nbsp;</span><span class="Apple-style-span" style="background-color: #ffffff;"><strong>A&eacute;roports :</strong></span><span style="background-color: #ffffff;">&nbsp;Toulon (56 km), Nice (80 km).</span><span class="Apple-style-span" style="background-color: #ffffff;">&nbsp;<strong>Route :</strong></span><span style="background-color: #ffffff;">&nbsp;A8 sortie Fr&eacute;jus ou Le Muy.</span></p> | <p><span style="background-color: #ffffff;">Lumineux et climatis&eacute;s, ils sont orient&eacute;s plein sud et s'ouvrent sur de larges terrasses, id&eacute;ales pour les pauses.</span></p> |                                   | <p><span class="Apple-style-span" style="background-color: #ffffff;"><strong>Compris dans le forfait :</strong></span><span style="background-color: #ffffff;">&nbsp;paper board, &eacute;cran, eau min&eacute;rale, crayon, papier. Salle pl&eacute;ni&egrave;re&nbsp;: vid&eacute;oprojecteur, micros HF, sonorisation.</span></p> | <p><span style="background-color: #ffffff;">Pascal Pizot propose une cuisine originale et savoureuse rendant hommage aux saveurs m&eacute;ridionales.&laquo;Le Relais Provence&raquo;, magnifique restaurant panoramique sur la baie de Saint-Tropez, &laquo;Le~Saint-Andrews&raquo;, situ&eacute; au milieu des greens, vous accueillent dans un d&eacute;cor raffin&eacute;. Possibilit&eacute; de soir&eacute;es de gala et dansantes avec privatisation du &laquo;Saint-Andrews&raquo;.</span></p> | <p><span style="background-color: #ffffff;">Climatis&eacute;es, elles sont toutes orient&eacute;es plein sud, vue mer et disposent d'une terrasse.</span></p> | <p><span style="background-color: #ffffff;">Le superbe Spa de 14 cabines de soins (produits Phytomer) et le Golf International 18 trous, font de cet &eacute;tablissement un v&eacute;ritable &laquo;resort&raquo;.Libre acc&egrave;s &agrave; la piscine int&eacute;rieure chauff&eacute;e, la piscine ext&eacute;rieure &agrave; d&eacute;bordement, le court de tennis, le sauna, le hammam et la salle de remise en forme.</span><span class="Apple-style-span" style="background-color: #ffffff;"><strong>A proximit&eacute; :</strong>&nbsp;</span><span style="background-color: #ffffff;">nombreuses activit&eacute;s ludiques et sportives sur les plages de la Nartelle (&agrave; 5 mn),</span><span class="Apple-style-span" style="background-color: #ffffff;"><strong>A visiter :</strong>&nbsp;</span><span style="background-color: #ffffff;">Saint-Tropez (liaison bateau 15 mn), l'arri&egrave;re-pays et le Massif des Maures, les villages proven&ccedil;aux, les vignobles.</span></p>                                                       | <p><span style="background-color: #ffffff;">Acc&egrave;s Internet Wifi, blanchisserie, coffre, minibar.</span></p> | <p><span style="background-color: #ffffff;">indicatifs, TTC/pers./jour (&agrave; partir de...)Journ&eacute;e d'&eacute;tude : 50&euro;Semi-r&eacute;sidentiel single : 130&euro; - R&eacute;sidentiel single : 160&euro;</span></p>                                                                  |               |              |             | 7;6;4;3;17;16;14;13;12;10;20 |                0 | 2568 | 1013        | NULL         |
| 5042 | 4759 |            2 |       0 |           2568 |    1 |       3 |       0 |      NULL |  647 |    0 |    NULL | hotel-amarante-golf-plaza |               0 | NULL     | NULL      | NULL        | NULL         | NULL |             64577 |       NULL | NULL             |                 NULL | PROD        |              0 |           0 | 2014-09-17 12:08:52 |          1 |        0 | 0000-00-00 00:00:00 |        0 |         1 |          0 | 0000-00-00  | 0000-00-00     | 0000-00-00    | 0000-00-00       | 0000-00-00       | 0000-00-00          | 0000-00-00    | 0000-00-00 | 0000-00-00      | 0000-00-00   | <p><span style="background-color: #ffffff;">A 1h de Nice, surplombant le bleu de la mer m&eacute;diterran&eacute;e, un h&ocirc;tel atypique dans un site d'exception pour des r&eacute;unions, s&eacute;minaires ou lancements de produits hors du commun.</span></p> | <p><span style="background-color: #ffffff;">Sur les collines de Sainte-Maxime, l'h&ocirc;tel Amarante Golf Plaza offre un panorama magnifique &agrave; 180&deg; sur la c&eacute;l&egrave;bre baie de Saint-Tropez.Dans ce havre de verdure, calme et volupt&eacute;, 93 chambres et 8 salles de conf&eacute;rence, orient&eacute;es plein sud, baign&eacute;es de lumi&egrave;re, b&eacute;n&eacute;ficient d'une vue imprenable sur les greens et le golfe de Saint-Tropez.</span></p> | <p><span class="Apple-style-span" style="background-color: #ffffff;"><strong>Gare :</strong></span><span style="background-color: #ffffff;">&nbsp;Saint-Rapha&euml;l (22 km).&nbsp;</span><span class="Apple-style-span" style="background-color: #ffffff;"><strong>A&eacute;roports :</strong></span><span style="background-color: #ffffff;">&nbsp;Toulon (56 km), Nice (80~km).</span><span class="Apple-style-span" style="background-color: #ffffff;">&nbsp;<strong>Route :</strong></span><span style="background-color: #ffffff;">&nbsp;A8 sortie Fr&eacute;jus ou Le Muy.</span></p> | <p><span style="background-color: #ffffff;">Lumineux et climatis&eacute;s, ils sont orient&eacute;s plein sud et s'ouvrent sur de larges terrasses, id&eacute;ales pour les pauses.</span></p> |                                   | <p><span class="Apple-style-span" style="background-color: #ffffff;"><strong>Compris dans le forfait :</strong></span><span style="background-color: #ffffff;">&nbsp;paper board, &eacute;cran, eau min&eacute;rale, crayon, papier. Salle pl&eacute;ni&egrave;re&nbsp;: vid&eacute;oprojecteur, micros HF, sonorisation.</span></p> | <p><span style="background-color: #ffffff;">Pascal Pizot propose une cuisine originale et savoureuse rendant hommage aux saveurs m&eacute;ridionales.&laquo;Le Relais Provence&raquo;, magnifique restaurant panoramique sur la baie de Saint-Tropez, &laquo;Le~Saint-Andrews&raquo;, situ&eacute; au milieu des greens, vous accueillent dans un d&eacute;cor raffin&eacute;. Possibilit&eacute; de soir&eacute;es de gala et dansantes avec privatisation du &laquo;Saint-Andrews&raquo;.</span></p> | <p><span style="background-color: #ffffff;">Climatis&eacute;es, elles sont toutes orient&eacute;es plein sud, vue mer et disposent d'une terrasse.</span></p> | <p><span style="background-color: #ffffff;">Le superbe Spa de 14 cabines de soins (produits Phytomer) et le Golf International 18 trous font de cet &eacute;tablissement un v&eacute;ritable &laquo;resort&raquo;.Libre acc&egrave;s &agrave; <span style="background-color: #ffffff;">la piscine ext&eacute;rieure &agrave; d&eacute;bordement,</span> &agrave; la piscine int&eacute;rieure chauff&eacute;e, au court de tennis, au sauna, au hammam et &agrave; la salle de remise en forme.</span><span class="Apple-style-span" style="background-color: #ffffff;"><strong>A proximit&eacute; :</strong>&nbsp;</span><span style="background-color: #ffffff;">nombreuses activit&eacute;s ludiques et sportives sur les plages de la Nartelle (&agrave; 5 mn). </span><span class="Apple-style-span" style="background-color: #ffffff;"><strong>A visiter :</strong>&nbsp;</span><span style="background-color: #ffffff;">Saint-Tropez (liaison bateau 15 mn), l'arri&egrave;re-pays et le Massif des Maures, les villages proven&ccedil;aux, les vignobles.</span></p> | <p><span style="background-color: #ffffff;">Acc&egrave;s Internet Wifi, blanchisserie, coffre, minibar.</span></p> | <p><span style="background-color: #ffffff;">indicatifs, TTC/pers./jourJourn&eacute;e d'&eacute;tude : <span style="background-color: #ffffff;">&agrave; partir de</span> 50&euro;R&eacute;sidentiel single : <span style="background-color: #ffffff;">&agrave; partir de</span> 160&euro;</span></p> |               |              | | 3;4;6;7;10;12;13;14;16;17;20 |                0 | 2568 | 1013        | NULL         |
| 7081 | 4759 |            3 |       0 |           2568 |    1 |       2 |       0 |      NULL |  647 |    0 |    NULL | hotel-amarante-golf-plaza |               0 | NULL     | NULL      | NULL        | NULL         | NULL |             64577 |       NULL | NULL             |                 NULL | PROD        |              0 |           0 | 2015-07-03 14:33:49 |         10 |        0 | 0000-00-00 00:00:00 |        0 |         0 |          0 | 0000-00-00  | 0000-00-00     | 0000-00-00    | 0000-00-00       | 0000-00-00       | 0000-00-00          | 0000-00-00    | 0000-00-00 | 0000-00-00      | 0000-00-00   |                                                                                                                                                                                                                                                                       |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                |                                   |                                                                                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |                                                                                                                    |                                                                                                                                                                                                                                                                                                      |               |              |             |                              |                0 | 2568 | 1013        | NULL         |
| 7789 | 4759 |            4 |       0 |           2568 |    1 |       2 |       0 |      NULL |  647 |    0 |    NULL | hotel-amarante-golf-plaza |               0 | NULL     | NULL      | NULL        | NULL         | NULL |             64577 |       NULL | NULL             |                 NULL | PROD        |              0 |           0 | 2016-08-09 08:30:44 |         51 |        0 | 0000-00-00 00:00:00 |        0 |         0 |          0 | 0000-00-00  | 0000-00-00     | 0000-00-00    | 0000-00-00       | 0000-00-00       | 0000-00-00          | 0000-00-00    | 0000-00-00 | 0000-00-00      | 0000-00-00   |                                                                                                                                                                                                                                                                       |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                |                                   |                                                                                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |                                                                                                                    |                                                                                                                                                                                                                                                                                                      |               |              |             |                              |                1 | 2568 | 1013        | NULL         |
| 8989 | 4759 |            5 |       1 |           2568 |    1 |       7 |       1 |      NULL |  647 |    0 |    NULL | hotel-amarante-golf-plaza |               0 | NULL     | NULL      | NULL        | NULL         | NULL |             64577 |       NULL | NULL             |                 NULL | PROD        |              0 |           0 | 2022-01-28 09:46:05 |         51 |        0 | 0000-00-00 00:00:00 |        0 |         0 |          0 | 0000-00-00  | 0000-00-00     | 0000-00-00    | 0000-00-00       | 0000-00-00       | 0000-00-00          | 0000-00-00    | 0000-00-00 | 0000-00-00      | 0000-00-00   |                                                                                                                                                                                                                                                                       |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                |                                   |                                                                                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |                                                                                                                    |                                                                                                                                                                                                                                                                                                      |               |              |             |                              |                0 | 2568 | 1013        | NULL         |
+------+------+--------------+---------+----------------+------+---------+---------+-----------+------+------+---------+---------------------------+-----------------+----------+-----------+-------------+--------------+------+-------------------+------------+------------------+----------------------+-------------+----------------+-------------+---------------------+------------+----------+---------------------+----------+-----------+------------+-------------+----------------+---------------+------------------+------------------+---------------------+---------------+------------+-----------------+--------------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-----------------------------------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------------------------------------------------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+--------------------------------------------------------------------------------------------------------------------+------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------------+--------------+-------------+------------------------------+------------------+------+-------------+--------------+
5 rows in set, 351 warnings (0.229 sec)

MariaDB [migrate]> 


  
    select 
      catalogue_etablissement.nom,
      catalogue_etablissement.id,
      catalogue_etablissement.region,
      catalogue_etablissement.departement_id,
      catalogue_etablissement.adresse_ligne1,
      catalogue_etablissement.adresse_ligne2,
      catalogue_etablissement.code_postal,
      catalogue_etablissement.ville,
      catalogue_etablissement.ville_id,
      catalogue_etablissement.pays_id,
      catalogue_etablissement.email,
      catalogue_etablissement.web,
      catalogue_etablissement.accomodation,
      catalogue_etablissement.nb_chambres,
      catalogue_etablissement.nb_salles,
      catalogue_etablissement.en_ville,
      catalogue_etablissement.video_youtube,
      catalogue_etablissement.fax,
      catalogue_etablissement.telephone,
      catalogue_etablissement.etoiles,
      catalogue_etablissement.longitude,
      catalogue_etablissement.latitude,
      catalogue_etablissement.fiche_id,
      catalogue_etablissement.type,
      geo_pays.iso1,
      catalogue_contenueditorialtranslation.texte,
      catalogue_fiche.surface,
      catalogue_fiche.display,
      catalogue_fiche.slug,
      catalogue_dossier.num_dossier

      from 

      catalogue_etablissement

      left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
      left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
      left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
      left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
      left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
      left join catalogue_millesime on catalogue_millesime.id = catalogue_fiche.millesime_id
      
      where 
      catalogue_contenueditorial.type = '1'
      and
      num_dossier = 2837
      and 
      display = 1
      and
      catalogue_contenueditorialtranslation.language_id = 1
      and
      (catalogue_millesime.contentType ='web' or catalogue_fiche.webOnly = 1);
    
+----------------------------+---------+--------+----------------+------------------+----------------+-------------+---------------+----------+---------+----------------------+---------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+---------------------------+-------------+
| nom                        | id      | region | departement_id | adresse_ligne1   | adresse_ligne2 | code_postal | ville         | ville_id | pays_id | email                | web                       | accomodation | nb_chambres | nb_salles | en_ville | video_youtube | fax            | telephone      | etoiles | longitude | latitude  | fiche_id | type | iso1 | texte                                                                                                                                                                                                                                                                 | surface | display | slug                      | num_dossier |
+----------------------------+---------+--------+----------------+------------------+----------------+-------------+---------------+----------+---------+----------------------+---------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+---------------------------+-------------+
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">A 1h de Nice, surplombant le bleu de la mer m&eacute;diterran&eacute;e, un h&ocirc;tel atypique dans un site d'exception pour des r&eacute;unions, s&eacute;minaires ou lancements de produits hors du commun.</span></p> |       7 |       1 | hotel-amarante-golf-plaza | 1013        |
+----------------------------+---------+--------+----------------+------------------+----------------+-------------+---------------+----------+---------+----------------------+---------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+---------------------------+-------------+

*/


/*

select
*
from
catalogue_picture
where 
fiche_id = 8989


*/


/*

    select 
      catalogue_etablissement.nom,
      catalogue_etablissement.id,
      catalogue_etablissement.region,
      catalogue_etablissement.departement_id,
      catalogue_etablissement.adresse_ligne1,
      catalogue_etablissement.adresse_ligne2,
      catalogue_etablissement.code_postal,
      catalogue_etablissement.ville,
      catalogue_etablissement.ville_id,
      catalogue_etablissement.pays_id,
      catalogue_etablissement.email,
      catalogue_etablissement.web,
      catalogue_etablissement.accomodation,
      catalogue_etablissement.nb_chambres,
      catalogue_etablissement.nb_salles,
      catalogue_etablissement.en_ville,
      catalogue_etablissement.video_youtube,
      catalogue_etablissement.fax,
      catalogue_etablissement.telephone,
      catalogue_etablissement.etoiles,
      catalogue_etablissement.longitude,
      catalogue_etablissement.latitude,
      catalogue_etablissement.fiche_id,
      catalogue_etablissement.type,
      geo_pays.iso1,
      catalogue_contenueditorialtranslation.texte,
      catalogue_fiche.surface,
      catalogue_fiche.display,
      catalogue_fiche.slug,
      catalogue_dossier.num_dossier,
      catalogue_contenueditorial.type

      from 

      catalogue_etablissement

      left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
      left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
      left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
      left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
      left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
      left join catalogue_millesime on catalogue_millesime.id = catalogue_fiche.millesime_id
      
      where 
      num_dossier = 2837
      and 
      display = 1
      and
      catalogue_contenueditorialtranslation.language_id = 1
      and
      (catalogue_millesime.contentType ='web' or catalogue_fiche.webOnly = 1);

*/


/*
+--------------------------------+---------+--------+----------------+-------------------+----------------+-------------+---------------+----------+---------+--------------------+-------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+--------------------------------+-------------+------+
| nom                            | id      | region | departement_id | adresse_ligne1    | adresse_ligne2 | code_postal | ville         | ville_id | pays_id | email              | web                     | accomodation | nb_chambres | nb_salles | en_ville | video_youtube | fax            | telephone      | etoiles | longitude | latitude  | fiche_id | type | iso1 | texte                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | surface | display | slug                           | num_dossier | type |
+--------------------------------+---------+--------+----------------+-------------------+----------------+-------------+---------------+----------+---------+--------------------+-------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+--------------------------------+-------------+------+
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p>Situ&eacute; &agrave; seulement 25 km de Lyon et 15 km de l&rsquo;a&eacute;roport/gare TGV Lyon St-Exup&eacute;ry, au c&oelig;ur d&rsquo;un parc arbor&eacute; de 4 hectares, l&rsquo;h&ocirc;tel Mercure Lyon l&rsquo;Isle d&rsquo;Abeau associe charme et confort.\\Notre &eacute;quipe est &agrave; votre &eacute;coute pour l'organisation de tous vos &eacute;v&eacute;nements.</p>                                                                                                                                                                                                                                                                                                                                                                         |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    1 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p>Facilement accessible, aux portes des Alpes, sur l&rsquo;axe Lyon (25 mn), Grenoble (40 mn) et Chamb&eacute;ry (40 mn), l&rsquo;h&ocirc;tel est directement accessible par la sortie n&deg;6 &laquo;&nbsp;Villefontaine&nbsp;&raquo; de l&rsquo;A43.</p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    2 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p><strong>Gares :</strong> La Verpilli&egrave;re (5 mn), Bourgoin-Jallieu (10 mn), Lyon St-Exup&eacute;ry (15 mn), Lyon Part-Dieu et Lyon Perrache (25 mn).\<strong>A&eacute;roports :</strong> Lyon St-Exup&eacute;ry (15 mn).\<strong>GPS :</strong> N 45&deg;37'38.07'' - E 5&deg;9'59.11''</p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    3 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p>600 m&sup2; d'espaces d'accueil sur un m&ecirc;me niveau, &agrave; la lumi&egrave;re du jour et parfaitement &eacute;quip&eacute;s + 7 salons-bureaux dans les &eacute;tages.</p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    4 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    5 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p><strong>Inclus :</strong> &eacute;cran, vid&eacute;oprojecteur, paperboard, t&eacute;l&eacute;phone et Wifi.\<strong>Sur demande (gratuit) :</strong> TV, lecteur DVD, estrade et pupitre.\<strong>Hors forfait :</strong> &eacute;crans retour et&nbsp;sonorisation dans les salons &laquo;Triumph&raquo; et &laquo;Pontiac&raquo;.</p>                                                                                                                                                                                                                                                                                                                                                                                                                         |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    6 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p>2 restaurants sont &agrave; votre disposition selon vos envies&nbsp;:\-&nbsp;<strong>&laquo; La Belle Epoque &raquo;</strong> : restaurant proposant une cuisine traditionnelle, r&eacute;gionale et savoureuse, pour un moment de restauration dans une atmosph&egrave;re raffin&eacute;e et feutr&eacute;e.&nbsp;Un petit-d&eacute;jeuner buffet est propos&eacute; au restaurant &laquo;&nbsp;La Belle Epoque&nbsp;&raquo; ou servi en chambre.\-&nbsp;<strong>&laquo; Le New Sunset &raquo;</strong> : bar-brasserie offrant une cuisine de saison dans une ambiance conviviale ou simplement vous d&eacute;tendre autour d&rsquo;un cocktail.\\Aux beaux jours, profitez de notre agr&eacute;able terrasse, au bord de la piscine.</p>                      |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    7 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p>L&rsquo;h&ocirc;tel Mercure Lyon l&rsquo;Isle d&rsquo;Abeau, comprend 171 chambres, dont 30 chambres &laquo;&nbsp;Privil&egrave;ges&nbsp;&raquo; (espace de travail, baignoire &agrave; baln&eacute;oth&eacute;rapie) et 50 chambres &laquo;&nbsp;Twins&nbsp;&raquo;.\L&rsquo;&eacute;tablissement propose &eacute;galement 18 appartements ind&eacute;pendants, comprenant un coin cuisine &eacute;quip&eacute;e et un espace s&eacute;jour.\\Toutes les chambres sont insonoris&eacute;es et climatis&eacute;es, &eacute;quip&eacute;es d&rsquo;un &eacute;cran plat, d&rsquo;un minibar, d&rsquo;un plateau courtoisie, d&rsquo;un coffre-fort et du Wifi gratuit.</p>                                                                                        |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    8 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p><strong>Sur place&nbsp;:</strong> parc arbor&eacute; de 4 hectares pour l&rsquo;organisation d&rsquo;activit&eacute;s (en partenariat avec des prestataires), centre de mise en forme Ik&eacute;bana&rsquo; (acc&egrave;s gratuit pour les personnes h&eacute;berg&eacute;es &agrave; l'h&ocirc;tel) : piscines ext&eacute;rieure et int&eacute;rieures, sauna, hammam, jacuzzi, espaces musculation et cardio-training, courts de squash et tennis, cours collectifs,...\<strong>A proximit&eacute; :</strong> Visites (Lyon, Vienne, Cr&eacute;mieu) - Festivals (Jazz &agrave; Vienne, Berlioz) - Ev&egrave;nements (F&ecirc;te des Lumi&egrave;res, Eurexpo) - Sports &amp; Loisirs (Parc Olympique Lyonnais, Walibi, Circuit automobile/karting, golf).</p> |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |    9 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p>R&eacute;ception 24h/24h, Wifi gratuit dans tout l&rsquo;&eacute;tablissement, navette a&eacute;roport (sur r&eacute;servation et selon disponibilit&eacute;s), business center, service d&rsquo;&eacute;tage, blanchisserie, presse quotidienne, parking privatif s&eacute;curis&eacute; de 250 places.</p>                                                                                                                                                                                                                                                                                                                                                                                                                                                     |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |   10 |
| Mercure Lyon Est Villefontaine | 8891554 |     11 |            184 | 20, rue Condorcet |                | 38090       | Villefontaine |      681 |     491 | H1132-SB@accor.com | www.destination-lyon.fr |          400 |         189 |         7 |        0 |               | 04 74 96 81 80 | 04 74 96 80 13 |       4 |  5.166382 | 45.627322 |     9048 |    1 | FR   | <p>indicatifs,<strong> HT</strong>/pers./jour\Journ&eacute;e d'&eacute;tude : &agrave; partir de 50,55&euro;\Location de salle &agrave; partir de 130,00&euro; HT en &frac12; journ&eacute;e et de 213,00&euro; HT en journ&eacute;e\Semi-r&eacute;sidentiel et r&eacute;sidentiel : sur demande</p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                |       7 |       1 | mercure-lyon-est-villefontaine | 1148        |   11 |
+--------------------------------+---------+--------+----------------+-------------------+----------------+-------------+---------------+----------+---------+--------------------+-------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+--------------------------------+-------------+------+
11 rows in set (0.439 sec)
*/

/*
+--------+---------+-------+-----------------+---------------+----------+-----+-------+-----------------------------------------------------+---------+-----------+-----------+-------------------+--------+----+-----+----+----+-------------------------------------------------------------------------------------------------+------------+----------------------------------+----------+
| id     | display | email | parent_fiche_id | premiere_page | web_only | b2c | index | nom                                                 | legende | legende_X | legende_Y | affichage_legende | credit | X  | Y   | W  | H  | imgNew                                                                                          | numDossier | hash                             | renammed |
+--------+---------+-------+-----------------+---------------+----------+-----+-------+-----------------------------------------------------+---------+-----------+-----------+-------------------+--------+----+-----+----+----+-------------------------------------------------------------------------------------------------+------------+----------------------------------+----------+
|   1220 |       1 |  NULL |             324 |             1 |        0 |   0 |  NULL | uploads/fiches/images/02236e.png                    | NULL    |      NULL |      NULL |                 1 |        |  0 | 225 | 90 | 47 | fiches/2236/images/print/charmhotel-la-lauzetane-loisrs-disponibles.png                         |       2236 | a4cdb53a9c4bedc14f5da436548804fc |        1 |
|   1224 |       1 |  NULL |             324 |             1 |        0 |   0 |  NULL | uploads/fiches/images/02236a.png                    | NULL    |      NULL |      NULL |                 1 |        |  0 |  30 | 90 | 50 | fiches/2236/images/print/charmhotel-la-lauzetane-parc-paysager.png                              |       2236 | 567545982768b47dbcae668973012a44 |        1 |
|   1223 |       1 |  NULL |             324 |             1 |        0 |   0 |  NULL | uploads/fiches/images/02236b.png                    | NULL    |      NULL |      NULL |                 1 |        |  0 |  82 | 90 | 30 | fiches/2236/images/print/charmhotel-la-lauzetane-loisir-piscine-exterieure.png                  |       2236 | 68e76150ce5b3c5e73f3fe0ad0da2863 |        1 |
|   1222 |       1 |  NULL |             324 |             1 |        0 |   0 |  NULL | uploads/fiches/images/02236c.png                    | NULL    |      NULL |      NULL |                 1 |        |  0 | 114 | 90 | 48 | fiches/2236/images/print/charmhotel-la-lauzetane-restauration-en-salle.png                      |       2236 | d583bb56c314524b770058a64afade10 |        1 |
|   1221 |       1 |  NULL |             324 |             1 |        0 |   0 |  NULL | uploads/fiches/images/02236d.png                    | NULL    |      NULL |      NULL |                 1 |        |  0 | 164 | 90 | 59 | fiches/2236/images/print/charmhotel-la-lauzetane-en-hiver.png                

*/


 /*

SELECT "n.nom" AS "nom", 
  "n.id" AS "id", 
  "n.region" AS "region", 
  "n.departement_id" AS "departement_id",
  "n.adresse_ligne1" AS "adresse_ligne1", 
  "n.adresse_ligne2" AS "adresse_ligne2", 
  "n.code_postal" AS "code_postal", 
  "n.ville" AS "ville", 
  "n.ville_id" AS "ville_id", 
  "n.pays_id" AS "pays_id", 
  "n.email" AS "email", 
  "n.web" AS "web", 
  "n.accomodation" AS "accomodation", 
  "n.nb_chambres" AS "nb_chambres", 
  "n.nb_salles" AS "nb_salles", 
  "n.en_ville" AS "en_ville", 
  "n.video_youtube" AS "video_youtube", 
  "n.fax" AS "fax",
  "n.telephone" AS "telephone", 
  "n.etoiles" AS "etoiles", 
  "n.longitude" AS "longitude", 
  "n.latitude" AS "latitude", 
  "n.fiche_id" AS "fiche_id", 
  "n.type" AS "type", 
  "n.__id" AS "__id", 
  "geo_pays.iso1" AS "iso1", 
  "catalogue_contenueditorialtranslation.texte" AS "texte", 
  "catalogue_fiche.surface" AS "surface", 
  "catalogue_fiche.display" AS "display", 
  "catalogue_fiche.slug" AS "slug", 
  "catalogue_fiche.num_dossier_id" AS "num_dossier_id", 
  "catalogue_fiche.id" AS "catalogue_fiche_id", 
  "catalogue_dossier.num_dossier" AS "num_dossier", 
  MAX(catalogue_fiche.__id) AS "expression"
FROM
catalogue_etablissement n
LEFT OUTER JOIN geo_pays geo_pays ON n.pays_id = geo_pays.id
LEFT OUTER JOIN catalogue_contenueditorial catalogue_contenueditorial ON n.fiche_id = catalogue_contenueditorial.fiche_id
LEFT OUTER JOIN catalogue_contenueditorialtranslation catalogue_contenueditorialtranslation ON catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
LEFT OUTER JOIN catalogue_fiche catalogue_fiche ON catalogue_fiche.id = n.fiche_id
LEFT OUTER JOIN catalogue_dossier catalogue_dossier ON catalogue_fiche.num_dossier_id = catalogue_dossier.id
LEFT OUTER JOIN catalogue_millesime catalogue_millesime ON catalogue_millesime.id = catalogue_fiche.millesime_id
GROUP BY "__id"


 */

 /*


SELECT n.nom AS "nom", 
  n.id AS "id", 
  n.region AS "region", 
  n.departement_id AS "departement_id", 
  n.adresse_ligne1 AS "adresse_ligne1", 
  n.adresse_ligne2 AS "adresse_ligne2", 
  n.code_postal AS "code_postal", 
  n.ville AS "ville", 
  n.ville_id AS "ville_id", 
  n.pays_id AS "pays_id", 
  n.email AS "email", 
  n.web AS "web", 
  n.accomodation AS "accomodation", 
  n.nb_chambres AS "nb_chambres", 
  n.nb_salles AS "nb_salles", 
  n.en_ville AS "en_ville", 
  n.video_youtube AS "video_youtube",
  n.fiche_id AS "fiche_id", 
  n.type AS "type", 
  n.__id AS "__id", 
  catalogue_contenueditorialtranslation.texte AS "texte", 
  catalogue_fiche.surface AS "surface", 
  catalogue_fiche.display AS "display", 
  catalogue_fiche.slug AS "slug", 
  catalogue_fiche.num_dossier_id AS "num_dossier_id", 
  catalogue_fiche.id AS "catalogue_fiche_id", 
  catalogue_dossier.num_dossier AS "num_dossier", 
  MAX(catalogue_fiche.__id) AS "expression"
FROM
catalogue_etablissement n
LEFT OUTER JOIN geo_pays geo_pays ON n.pays_id = geo_pays.id
LEFT OUTER JOIN catalogue_contenueditorial catalogue_contenueditorial ON n.fiche_id = catalogue_contenueditorial.fiche_id
LEFT OUTER JOIN catalogue_contenueditorialtranslation catalogue_contenueditorialtranslation ON catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
LEFT OUTER JOIN catalogue_fiche catalogue_fiche ON catalogue_fiche.id = n.fiche_id
LEFT OUTER JOIN catalogue_dossier catalogue_dossier ON catalogue_fiche.num_dossier_id = catalogue_dossier.id
LEFT OUTER JOIN catalogue_millesime catalogue_millesime ON catalogue_millesime.id = catalogue_fiche.millesime_id
GROUP BY "__id"
limit 20


 */

 /*

SELECT 
  n.__id AS "__id", 
  MAX(catalogue_fiche.__id) AS "expression"
FROM
catalogue_etablissement n
LEFT OUTER JOIN geo_pays geo_pays ON n.pays_id = geo_pays.id
LEFT OUTER JOIN catalogue_contenueditorial catalogue_contenueditorial ON n.fiche_id = catalogue_contenueditorial.fiche_id
LEFT OUTER JOIN catalogue_contenueditorialtranslation catalogue_contenueditorialtranslation ON catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
LEFT OUTER JOIN catalogue_fiche catalogue_fiche ON catalogue_fiche.id = n.fiche_id
LEFT OUTER JOIN catalogue_dossier catalogue_dossier ON catalogue_fiche.num_dossier_id = catalogue_dossier.id
LEFT OUTER JOIN catalogue_millesime catalogue_millesime ON catalogue_millesime.id = catalogue_fiche.millesime_id
GROUP BY "__id"
limit 20


 */


 /*
SELECT 
  n.__id AS "__id",
  catalogue_fiche.__id,
  catalogue_contenueditorial.*,
  n.logo,
  n.logo1,
  n.logo2
FROM
catalogue_etablissement n
LEFT JOIN geo_pays geo_pays ON n.pays_id = geo_pays.id
LEFT JOIN catalogue_contenueditorial catalogue_contenueditorial ON n.fiche_id = catalogue_contenueditorial.fiche_id
LEFT JOIN catalogue_contenueditorialtranslation catalogue_contenueditorialtranslation ON catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
LEFT JOIN catalogue_fiche catalogue_fiche ON catalogue_fiche.id = n.fiche_id
LEFT JOIN catalogue_dossier catalogue_dossier ON catalogue_fiche.num_dossier_id = catalogue_dossier.id
LEFT JOIN catalogue_millesime catalogue_millesime ON catalogue_millesime.id = catalogue_fiche.millesime_id

where num_dossier = 1232
limit 20;


 */


/*
+------------------------------------------+---------+--------+------+---------+---------+-----------------------------------------+-------------+------+----------------------------------------+-------+-------+
| nom                                      | id      | region | iso1 | surface | display | slug                                    | num_dossier | type | logo                                   | logo1 | logo2 |
+------------------------------------------+---------+--------+------+---------+---------+-----------------------------------------+-------------+------+----------------------------------------+-------+-------+
| Hôtel Radisson Blu Marseille Vieux-Port  |     482 |     10 | FR   |       2 |       0 | hotel-radisson-blu-marseille-vieux-port | 2682        |    1 | uploads/logos/etablissements/L9104.jpg |       |       |
| Hôtel Radisson Blu Marseille Vieux-Port  |    3794 |     10 | FR   |       2 |       0 | hotel-radisson-blu-marseille-vieux-port | 2682        |    1 | NULL                                   | NULL  | NULL  |
| Hôtel Radisson Blu Marseille Vieux-Port  | 8889497 |     10 | FR   |       2 |       0 | hotel-radisson-blu-marseille-vieux-port | 2682        |    1 | NULL                                   | NULL  | NULL  |
| Hôtel Radisson Blu Marseille Vieux-Port  | 8890228 |     10 | FR   |       2 |       0 | hotel-radisson-blu-marseille-vieux-port | 2682        |    1 | NULL                                   | NULL  | NULL  |
| Hôtel Radisson Blu Marseille Vieux-Port  | 8891038 |     10 | FR   |       7 |       1 | hotel-radisson-blu-marseille-vieux-port | 2682        |    1 | NULL                                   | NULL  | NULL  |
+------------------------------------------+---------+--------+------+---------+---------+-----------------------------------------+-------------+------+----------------------------------------+-------+-------+

*/

/*
SELECT logo, logo1, logo2 
FROM catalogue_etablissement 
where num_dossier = 2682

*/



 /*
SELECT 
  n.logo, 
  n.logo1, 
  n.logo2 

FROM
catalogue_etablissement n
LEFT JOIN catalogue_fiche catalogue_fiche ON catalogue_fiche.id = n.fiche_id
LEFT JOIN catalogue_dossier catalogue_dossier ON catalogue_fiche.num_dossier_id = catalogue_dossier.id

where num_dossier = 2682

limit 20


 */

 /*
      $query = $this->select('catalogue_etablissement', 'n')
      ->fields('n',['logo','logo1','logo2']);
      $query->leftJoin(
      'catalogue_fiche', 
      'catalogue_fiche', 
      'catalogue_fiche.id = n.fiche_id');
      $query->leftJoin(
      'catalogue_dossier', 
      'catalogue_dossier', 
      'catalogue_dossier.id = catalogue_fiche.num_dossier_id');

      
      $query->condition('catalogue_dossier.num_dossier', $num_dossier);
      $tags = $query->execute()->fetchAll();

    $tags_ordered = [];    
    if(count($tags) > 0){
      foreach ($tags as $values){
        if(isset($values['logo'])){
          $tags_ordered[$values['index']] = [
            'value' => $values['id']
          ];
        }
      }
      ksort($tags_ordered);
    }


 */

 /*


    select 
      catalogue_etablissement.nom,
      catalogue_etablissement.id,
      catalogue_etablissement.region,
      catalogue_etablissement.departement_id,
      catalogue_etablissement.adresse_ligne1,
      catalogue_etablissement.adresse_ligne2,
      catalogue_etablissement.code_postal,
      catalogue_etablissement.ville,
      catalogue_etablissement.ville_id,
      catalogue_etablissement.pays_id,
      catalogue_etablissement.email,
      catalogue_etablissement.web,
      catalogue_etablissement.accomodation,
      catalogue_etablissement.nb_chambres,
      catalogue_etablissement.nb_salles,
      catalogue_etablissement.en_ville,
      catalogue_etablissement.video_youtube,
      catalogue_etablissement.fax,
      catalogue_etablissement.telephone,
      catalogue_etablissement.etoiles,
      catalogue_etablissement.longitude,
      catalogue_etablissement.latitude,
      catalogue_etablissement.fiche_id,
      catalogue_etablissement.type,
      geo_pays.iso1,
      catalogue_contenueditorialtranslation.texte,
      catalogue_fiche.surface,
      catalogue_fiche.display,
      catalogue_fiche.slug,
      catalogue_dossier.num_dossier

      from 

      catalogue_etablissement

      left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
      left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
      left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
      left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
      left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
      
      where 
      catalogue_contenueditorial.type = '1'
      
      limit 10

      //////////////////////////////////////////

    select 
      catalogue_etablissement.nom,
      catalogue_fiche.display,
      catalogue_fiche.slug,
      catalogue_dossier.num_dossier

      from 

      catalogue_etablissement

      left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
      left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
      left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
      left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
      left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
      
      where 
      catalogue_contenueditorial.type = '1' and 
      catalogue_fiche.display != '0' and 
      catalogue_etablissement.nom = null
      
      limit 10


*/

/*

    select 
      catalogue_etablissement.nom,
      catalogue_etablissement.id,
      catalogue_etablissement.region,
      catalogue_etablissement.departement_id,
      catalogue_etablissement.adresse_ligne1,
      catalogue_etablissement.adresse_ligne2,
      catalogue_etablissement.code_postal,
      catalogue_etablissement.ville,
      catalogue_etablissement.ville_id,
      catalogue_etablissement.pays_id,
      catalogue_etablissement.email,
      catalogue_etablissement.web,
      catalogue_etablissement.accomodation,
      catalogue_etablissement.nb_chambres,
      catalogue_etablissement.nb_salles,
      catalogue_etablissement.en_ville,
      catalogue_etablissement.video_youtube,
      catalogue_etablissement.fax,
      catalogue_etablissement.telephone,
      catalogue_etablissement.etoiles,
      catalogue_etablissement.longitude,
      catalogue_etablissement.latitude,
      catalogue_etablissement.fiche_id,
      catalogue_etablissement.type,
      geo_pays.iso1,
      catalogue_contenueditorialtranslation.texte,
      catalogue_fiche.surface,
      catalogue_fiche.display,
      catalogue_fiche.slug,
      catalogue_dossier.num_dossier,
      catalogue_contenueditorial.type

      from 

      catalogue_etablissement

      left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
      left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
      left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
      left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
      left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
      left join catalogue_millesime on catalogue_millesime.id = catalogue_fiche.millesime_id
      
      where 
      num_dossier = 2837
      and 
      display = 1
      and
      catalogue_contenueditorialtranslation.language_id = 1
      and
      (catalogue_millesime.contentType ='web' or catalogue_fiche.webOnly = 1);


*/

/*

    select 
      catalogue_etablissement.nom,
      catalogue_etablissement.id,
      catalogue_etablissement.region,
      catalogue_etablissement.departement_id,
      catalogue_etablissement.adresse_ligne1,
      catalogue_etablissement.adresse_ligne2,
      catalogue_etablissement.code_postal,
      catalogue_etablissement.ville,
      catalogue_etablissement.ville_id,
      catalogue_etablissement.pays_id,
      catalogue_etablissement.email,
      catalogue_etablissement.web,
      catalogue_etablissement.accomodation,
      catalogue_etablissement.nb_chambres,
      catalogue_etablissement.nb_salles,
      catalogue_etablissement.en_ville,
      catalogue_etablissement.video_youtube,
      catalogue_etablissement.fax,
      catalogue_etablissement.telephone,
      catalogue_etablissement.etoiles,
      catalogue_etablissement.longitude,
      catalogue_etablissement.latitude,
      catalogue_etablissement.fiche_id,
      catalogue_etablissement.type,
      geo_pays.iso1,
      catalogue_contenueditorialtranslation.texte,
      catalogue_fiche.surface,
      catalogue_fiche.display,
      catalogue_fiche.slug,
      catalogue_dossier.num_dossier,
      catalogue_contenueditorial.type

      from 

      catalogue_etablissement

      left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
      left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
      left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
      left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
      left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
      left join catalogue_millesime on catalogue_millesime.id = catalogue_fiche.millesime_id
      
      where 
      num_dossier = 2837;


*/


/*

    select 
      display,
      catalogue_contenueditorialtranslation.language_id,
      catalogue_millesime.contentType,
      catalogue_fiche.webOnly

      from 

      catalogue_etablissement

      left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
      left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
      left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
      left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
      left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
      left join catalogue_millesime on catalogue_millesime.id = catalogue_fiche.millesime_id
      
      where 
      num_dossier = 2837;


*/