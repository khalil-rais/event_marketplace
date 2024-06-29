<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_redirect",
 *   source_module = "reunir_migrate",
 * )
 */
class ReunirRedirect extends SqlBase {

  /**
   * {@inheritdoc}
   */
  public function query() {
/*
select 
n.pdf,
n.slug,
num_dossier

from 
catalogue_fiche n 
LEFT JOIN catalogue_dossier catalogue_dossier ON n.num_dossier_id = catalogue_dossier.id

where 
pdf !=''  
and 
num_dossier ='1622'
limit 10;

*/
    $query = $this->select('catalogue_etablissement', 'n')->distinct();

    $query->fields('n', [        
      'id',
      'fiche_id'     
    ]);    
    $query->fields('catalogue_fiche',['pdf','slug','num_dossier_id' ]);
    $query->fields('catalogue_dossier',['num_dossier']);
    
    
    $query->leftJoin('catalogue_fiche', 'catalogue_fiche','catalogue_fiche.id = n.fiche_id');
    $query->leftJoin('catalogue_dossier', 'catalogue_dossier','catalogue_fiche.num_dossier_id = catalogue_dossier.id');

    //$query->isNotNull('catalogue_fiche.pdf');
    //$query->condition('catalogue_fiche.pdf', '', '<>');


    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
  
    if(!empty($row->getSourceProperty('slug')) &&
    !empty($row->getSourceProperty('num_dossier'))  
    ){
      $row->setSourceProperty('slug', $row->getSourceProperty('slug') . '-' . $row->getSourceProperty('num_dossier') . '/pdf');
    }
  
    $fiche_id = $row->getSourceProperty('fiche_id');
    $num_dossier_id = $row->getSourceProperty('num_dossier_id');
    //$pdf = $row->getSourceProperty('pdf');
    //var_dump("Search: " . $fiche_id . "|" . $num_dossier_id);
    $result = [];
  
    if(isset($fiche_id) && isset($num_dossier_id)){
      // Rechercher le chemin du fichier pdf importé.
      $query = \Drupal::entityQuery('node'); 
      $query->condition('field_text_mono_7', $fiche_id); 
      $query->condition('field_text_mono_8', $num_dossier_id); 
      $query->accessCheck(TRUE);
      $node_ids = $query->execute();
      if(count($node_ids)>0){
        $nodes = \Drupal::entityTypeManager()->getStorage('node')->loadMultiple($node_ids);
        $fileFound = false;
      
        foreach($nodes as $node){
          $result[] = [
            $node->id(),
            $node->get('field_file_mono_1')->getValue(),
          ];
          $field_file_mono_1 = $node->get('field_file_mono_1')->getValue();    
          if(isset($field_file_mono_1[0]['target_id'])){
            $file = \Drupal\file\Entity\File::load($field_file_mono_1[0]['target_id']);      
            $file_url = \Drupal::service('file_url_generator')->generateString($file->getFileUri());
            //$file_url = $file->getFileUri();
            //var_dump("file_url");
            //var_dump($file_url);
            $row->setSourceProperty('file_url', 'internal:' . $file_url);
            $fileFound = true;
          }
        }
        if(!$fileFound){
          return false;
        }
      }
      else{
        return false;
      }
    }
    else{
      return false;
    }

    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    /*
'pdf',
      'slug',
    ]);    
    $query->fields('catalogue_dossier',['num_dossier']);

    */
    $fields = [
      'pdf' => $this->t('Pdf'),
      'slug' => $this->t('Slug'),
      'id' => $this->t('Numero Etablissement'),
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
  select distinct
  catalogue_etablissement.groupe_id
  from 
  catalogue_etablissement

  left join geo_pays on catalogue_etablissement.pays_id = geo_pays.id
  left join catalogue_contenueditorial on catalogue_etablissement.fiche_id = catalogue_contenueditorial.fiche_id
  left join catalogue_contenueditorialtranslation on catalogue_contenueditorial.id = catalogue_contenueditorialtranslation.model_id
  left join catalogue_fiche on catalogue_fiche.id = catalogue_etablissement.fiche_id
  left join catalogue_dossier on catalogue_fiche.num_dossier_id = catalogue_dossier.id
  left join catalogue_millesime on catalogue_millesime.id = catalogue_fiche.millesime_id

  where 
  groupe_id <> ''
  and
  display = 1
  and
  catalogue_contenueditorialtranslation.language_id = 1
  and
  (catalogue_millesime.contentType ='web' or catalogue_fiche.webOnly = 1);
*/

// Liste des groupe qui ont une fiche.
/*
select id from 
catalogue_groupe
where
id not in (
'3',
'5',
'47',
'2',
'22',
'11',
'85',
'53',
'29',
'59',
'28',
'100',
'50',
'66',
'99',
'101',
'102',
'26',
'30',
'43',
'19',
'25',
'17',
'143',
'144',
'96',
'14',
'123',
'119',
'45',
'105',
'98',
'18',
'88',
'147',
'111',
'146',
'83',
'77',
'92',
'57',
'24',
'61',
'91',
'71',
'70',
'84',
'60',
'74',
'150',
'4',
'94',
'81',
'110',
'79',
'134',
'109',
'38',
'108',
'93',
'103',
'120',
'112',
'42',
'49',
'107',
'116',
'113',
'117',
'118',
'76',
'36',
'148',
'115',
'39',
'78',
'114',
'31',
'7',
'121',
'10',
'124',
'125',
'126',
'127',
'128',
'130',
'135',
'136',
'139',
'141',
'129',
'131',
'132',
'133',
'138',
'52',
'142',
'72',
'151',
'149',
'56',
'67',
'95',
'152');
*/

// Suprression des groupes qui n'ont pas de fiches.
/*drush migrate:rollback reunir_groupe --idlist=1,6,8,9,12,15,16,20,23,27,32,33,34,35,37,44,46,48,51,54,55,58,62,63,64,65,68,69,73,75,80,82,86,87,89,90,97,104,106,122,137,140,145*/
