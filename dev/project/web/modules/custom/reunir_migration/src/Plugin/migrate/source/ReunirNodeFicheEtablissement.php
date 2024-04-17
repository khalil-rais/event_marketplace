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
    ]);
    $query->fields('geo_pays',['iso1']);
    $query->fields('catalogue_contenueditorialtranslation',['texte']);
    $query->fields('catalogue_fiche',['surface','display','slug','num_dossier_id']);
    $query->fields('catalogue_dossier',['num_dossier']);
    
    
    $query->leftJoin('geo_pays', 'geo_pays',
    'n.pays_id = geo_pays.id');
    $query->leftJoin('catalogue_contenueditorial', 'catalogue_contenueditorial',
    'n.fiche_id = catalogue_contenueditorial.fiche_id');
    $query->leftJoin('catalogue_contenueditorialtranslation', 'catalogue_contenueditorialtranslation',
    'catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id');
    $query->leftJoin('catalogue_fiche', 'catalogue_fiche',
    'catalogue_fiche.id = n.fiche_id');
    $query->leftJoin('catalogue_dossier', 'catalogue_dossier',
    'catalogue_fiche.num_dossier_id = catalogue_dossier.id');
    $query->leftJoin('catalogue_millesime', 'catalogue_millesime',
    'catalogue_millesime.id = catalogue_fiche.millesime_id');


    //$query->condition('n.id', ['8891885','8889302','403'], 'IN');
    //$query->condition('n.id', ['8891885'], 'IN');
    //$query->condition('catalogue_contenueditorial.type', '1');
    //$query->condition('display', 1);
    //$query->condition('catalogue_contenueditorialtranslation.language_id', 1);
    //$Group = $query->orConditionGroup()
    //->condition('catalogue_millesime.contentType', 'web')
    //->condition('catalogue_fiche.webOnly', 1);
    //$query->condition($Group);
    
    
    //$query->condition('n.language', 'fr');
    //$query->condition('fdb.bundle', 'article');
    //$query->condition('fdb.deleted', '0');
    //$query->condition('fdfc.bundle', 'article');
    //$query->condition('fdfc.deleted', '0');

    //$query->orderBy('n.nid', 'DESC');
    //$query->range(0,100);
     // echo $query->__toString() . "\n";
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
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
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
    if(!empty($surface) && $surface == 7){
      $row->setSourceProperty('surface',true);
    }
    else{
      $row->setSourceProperty('surface',false);
    }

    // Extraction des informations sur la salle.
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
    $fiche_id = $row->getSourceProperty('fiche_id');
    if(!empty($fiche_id)){
        $query = $this->select('catalogue_picture', 'fm')
        ->fields('fm',['id','ranking_score']);
        //$query->condition('fm.numDossier', ['15581', '15583'], 'IN');
        $query->condition('fm.fiche_id', $fiche_id);
        $tags = $query->execute()->fetchAll();
        $tags_ordered = [];      
        if(count($tags) > 0){
          foreach ($tags as $values){
            if(isset($values['ranking_score'])){
              $tags_ordered[$values['ranking_score']] = [
                'value' => $values['id']
              ];
            }
          }
          ksort($tags_ordered);
        }
        // Cancel the insertion as there are no images.
        else{
          return false;
        }
        $row->setSourceProperty('list_images', $tags_ordered);
        $row->setDestinationProperty('list_images', $row->getSourceProperty('list_images'));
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
      num_dossier = 1013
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
      num_dossier = 1013
      and 
      display = 1
      and
      catalogue_contenueditorialtranslation.language_id = 1
      and
      (catalogue_millesime.contentType ='web' or catalogue_fiche.webOnly = 1);

*/


/*
+----------------------------+---------+--------+----------------+------------------+----------------+-------------+---------------+----------+---------+----------------------+---------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+---------------------------+-------------+------+
| nom                        | id      | region | departement_id | adresse_ligne1   | adresse_ligne2 | code_postal | ville         | ville_id | pays_id | email                | web                       | accomodation | nb_chambres | nb_salles | en_ville | video_youtube | fax            | telephone      | etoiles | longitude | latitude  | fiche_id | type | iso1 | texte                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | surface | display | slug                      | num_dossier | type |
+----------------------------+---------+--------+----------------+------------------+----------------+-------------+---------------+----------+---------+----------------------+---------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+---------------------------+-------------+------+
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">A 1h de Nice, surplombant le bleu de la mer m&eacute;diterran&eacute;e, un h&ocirc;tel atypique dans un site d'exception pour des r&eacute;unions, s&eacute;minaires ou lancements de produits hors du commun.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    1 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">Sur les collines de Sainte-Maxime, l'h&ocirc;tel Amarante Golf Plaza offre un panorama magnifique &agrave; 180&deg; sur la c&eacute;l&egrave;bre baie de Saint-Tropez.\\Dans ce havre de verdure, calme et volupt&eacute;, 94 chambres et 8 salles de conf&eacute;rence sur 400 m&sup2;, orient&eacute;es plein sud, baign&eacute;es de lumi&egrave;re, b&eacute;n&eacute;ficient d'une vue imprenable sur les greens et le golfe de Saint-Tropez.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    2 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span class="Apple-style-span" style="background-color: #ffffff;"><strong>Gare :</strong></span><span style="background-color: #ffffff;">&nbsp;Saint-Rapha&euml;l (22 km), Les Arcs-Draguignan (30 km).\</span><span class="Apple-style-span" style="background-color: #ffffff;"><strong>A&eacute;roports :</strong></span><span style="background-color: #ffffff;">&nbsp;Toulon (56 km), Nice (80~km).</span><span class="Apple-style-span" style="background-color: #ffffff;">\<strong>Route :</strong></span><span style="background-color: #ffffff;">&nbsp;A8 sortie Fr&eacute;jus ou Le Muy.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                  |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    3 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">Lumineux et climatis&eacute;s, ils sont orient&eacute;s plein sud et s'ouvrent sur de larges terrasses, id&eacute;ales pour les pauses.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    4 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    5 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span class="Apple-style-span" style="background-color: #ffffff;"><strong>Compris dans le forfait :</strong></span><span style="background-color: #ffffff;">&nbsp;paper board, &eacute;cran, eau min&eacute;rale, crayon, papier. Salle pl&eacute;ni&egrave;re&nbsp;: vid&eacute;oprojecteur, micros HF, sonorisation.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    6 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">Notre chef vous propose une cuisine originale et savoureuse rendant hommage aux saveurs m&eacute;ridionales.\\&laquo;Le Relais Provence&raquo;, magnifique restaurant panoramique sur la baie de Saint-Tropez.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    7 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">Climatis&eacute;es, elles sont toutes orient&eacute;es plein sud, vue mer et disposent d'une terrasse.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    8 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p>Le superbe Spa de 14 cabines de soins&nbsp;vous invite &agrave;&nbsp; savourer des moments de d&eacute;tente et d&rsquo;&eacute;vasion. Notre &eacute;quipe vous proposera des forfaits adapt&eacute;s &agrave; vos groupes et s&eacute;minaires. Ils d&eacute;couvriront ainsi les senteurs des produits La Sultane de Saba marque sensorielle par essence et &eacute;vocatrice du voyage reconnue&nbsp; dans l&rsquo;univers du bien-&ecirc;tre et de la beaut&eacute;.\Le golf international de Sainte-Maxime vous offre l&rsquo;une des plus belles vues de la baie de Saint-Tropez. Entre mer et garrigue, ce parcours technique d&eacute;ploie 18 trous sur 65 hectares vallonn&eacute;s. Possibilit&eacute; d&rsquo;initiations pour vos participants. \\<strong>Le Centre de remise en forme</strong>\Dans la salle de fitness, vous viendrez parfaire votre silhouette &agrave; votre rythme.\Libre acc&egrave;s &agrave; la piscine ext&eacute;rieure &agrave; d&eacute;bordement, &agrave; la piscine int&eacute;rieure chauff&eacute;e, au court 
                                                                                                                                                                                                                                                                                                                                                                              de tennis, au sauna, et &agrave; la salle de remise en forme.\\<strong>A proximit&eacute; :</strong> nombreuses activit&eacute;s ludiques et sportives sur les plages de la Nartelle (&agrave; 5 mn).\\<strong>A visiter :</strong> Saint-Tropez (liaison bateau 15 mn), l'arri&egrave;re-pays et le Massif des Maures, les villages proven&ccedil;aux, les vignobles.</p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |       7 |       1 | hotel-amarante-golf-plaza | 1013        |    9 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">Acc&egrave;s Internet Wifi gratuit et illimit&eacute;, blanchisserie, coffre.</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |       7 |       1 | hotel-amarante-golf-plaza | 1013        |   10 |
| Hôtel Amarante Golf Plaza  | 8891495 |     10 |            229 | Domaine du Golf  |                | 83120       | Sainte-Maxime |      397 |     491 | cruwet@jjwhotels.com | www.amarantegolfplaza.com |          100 |          94 |         8 |        0 |               | 04 94 56 66 00 | 04 94 56 66 66 |       4 |  6.640482 | 43.310184 |     8989 |    1 | FR   | <p><span style="background-color: #ffffff;">indicatifs, TTC/pers./jour\Journ&eacute;e d'&eacute;tude : <span style="background-color: #ffffff;">&agrave; partir de</span> 60&euro;\R&eacute;sidentiel single : <span style="background-color: #ffffff;">&agrave; partir de</span> 180&euro;</span></p>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |       7 |       1 | hotel-amarante-golf-plaza | 1013        |   11 |
+----------------------------+---------+--------+----------------+------------------+----------------+-------------+---------------+----------+---------+----------------------+---------------------------+--------------+-------------+-----------+----------+---------------+----------------+----------------+---------+-----------+-----------+----------+------+------+--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+---------+---------+---------------------------+-------------+------+
11 rows in set (0.065 sec)



*/