<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_node_fiche_agence",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirNodeFicheAgence extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = $this->select('catalogue_prestataire', 'n')->distinct();

    $query->fields('n', [
      'id',
      'nom',
      'soustitre',
      'fiche_id',
      'ville',
      'pays_id',
      'code_postal',
      'adresse_ligne1',
      'adresse_ligne2',
      'telephone',
      'fax',
      'email',
      'web',
      'image_vignette_id',
      'ville',
      'publie',
    ]);

    $query->fields('geo_pays',['iso1']);
    $query->fields('catalogue_contenueditorialtranslation',['texte']);
    $query->fields('catalogue_fiche',['pdf','surface','display','slug','num_dossier_id']);
    $query->addField('catalogue_fiche','id','catalogue_fiche_id');
    $query->fields('catalogue_dossier',['num_dossier']);
    
    $query->leftJoin('geo_pays', 'geo_pays','n.pays_id = geo_pays.id');
    $query->leftJoin('catalogue_contenueditorial', 'catalogue_contenueditorial','catalogue_contenueditorial.fiche_id = n.fiche_id');
    $query->leftJoin('catalogue_contenueditorialtranslation', 'catalogue_contenueditorialtranslation','catalogue_contenueditorialtranslation.model_id = catalogue_contenueditorial.id');
    $query->leftJoin('catalogue_fiche', 'catalogue_fiche','catalogue_fiche.id = n.fiche_id');
    $query->leftJoin('catalogue_dossier', 'catalogue_dossier','catalogue_dossier.id = catalogue_fiche.num_dossier_id');

    $query->condition('num_dossier', ['454','1382','6048','11300','15563','15594','15724','15738','15739','15740','15753'], 'Not IN');
    $query->isNotNull('n.nom');
    $query->condition('catalogue_fiche.display', '1');
    //$query->condition('num_dossier', ['14471', '14499', '1188', '113', '1049'], 'IN');
    //$query->condition('n.id', ['8891885'], 'IN');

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
    $query = $this->select('catalogue_prestataire', 'catalogue_prestataire');
    $query->fields('catalogue_dossier',['num_dossier']);
    $query->addExpression('MAX([catalogue_prestataire].[id])', 'id');

    $query->leftJoin('catalogue_fiche', 'catalogue_fiche','catalogue_fiche.id = catalogue_prestataire.fiche_id');
    $query->leftJoin('catalogue_dossier', 'catalogue_dossier','catalogue_dossier.id = catalogue_fiche.num_dossier_id');
    $query->leftJoin('catalogue_contenueditorial', 'catalogue_contenueditorial','catalogue_prestataire.fiche_id = catalogue_contenueditorial.fiche_id');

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
    $isPublie = $row->getSourceProperty('publie');
    
    if(!empty($surface) && ($surface == 7 || $surface == 3 || $isPublie == 0)){
      $row->setSourceProperty('surface',true);
    }
    else{
      $row->setSourceProperty('surface',false);
    }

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

      $query = $this->select('catalogue_prestataire', 'n')
      ->fields('n',['id','image_vignette_id']);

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
      'catalogue_prestataire',
      'catalogue_prestataire',
      'catalogue_prestataire.fiche_id = n.fiche_id'
    );
    $query->leftJoin(
      'catalogue_fiche',
      'catalogue_fiche',
      'catalogue_fiche.id = catalogue_prestataire.fiche_id'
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
    //$query->condition('catalogue_prestataire.fiche_id', $row->getSourceProperty('fiche_id'));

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
      'adresse_ligne1' => $this->t('Adresse Ligne 1'),
      'adresse_ligne2' => $this->t('Adresse Ligne 2'),
      'code_postal' => $this->t('Code Postal'),
      'ville' => $this->t('Ville'),
      'iso1' => $this->t('Code Pays'),
      'pays_id' => $this->t('Identifiant Pays'),
      'email' => $this->t('E-Mail'),
      'web' => $this->t('Site web'),
      'fax' => $this->t('Fax'),
      'telephone' => $this->t('Telephone'),
      'texte' => $this->t('Presentation'),
      'fiche_id' => $this->t('Identifiant Fiche'),
      'display' => $this->t('Is Published'),
      'type' => $this->t('Type de Lieu'),
      'surface' => $this->t('Surface Gratuite'),
      'list_images' => $this->t('Liste des Images'),
      'pdf' => $this->t('Brochure'),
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
