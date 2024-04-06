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
    $query->condition('catalogue_contenueditorial.type', '1');
    $query->condition('display', 1);
    $query->condition('catalogue_contenueditorialtranslation.language_id', 1);
    $Group = $query->orConditionGroup()
    ->condition('catalogue_millesime.contentType', 'web')
    ->condition('catalogue_fiche.webOnly', 1);
    $query->condition($Group);
    
    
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

