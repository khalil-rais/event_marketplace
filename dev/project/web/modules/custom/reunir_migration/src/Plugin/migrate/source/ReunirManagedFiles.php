<?php

namespace Drupal\reunir_migration\Plugin\migrate\source;

use Drupal\migrate\Plugin\migrate\source\SqlBase;
use Drupal\migrate\Row;

/**
 * @MigrateSource(
 *   id = "reunir_managed_files",
*   source_module = "c24_migrate",
 * )
 */
class ReunirManagedFiles extends SqlBase {

  /**
   * The public file directory path.
   *
   * @var string
   */
  protected $publicPath;

  /**
   * The private file directory path, if any.
   *
   * @var string
   */
  protected $privatePath = "/private";

  /**
   * The temporary file directory path.
   *
   * @var string
   */
  protected $temporaryPath;

  /**
   * {@inheritdoc}
   */
  public function query() {
    // Extracting the files and the related date.
    $query = $this->select('catalogue_picture', 'fm')
      ->fields('fm',['id', 'ranking_score', 'premiere_page', 'fiche_id',  'nom', 'filename', 'legende', 'credit', 'numDossier']);
    //$query->condition('fm.numDossier', ['15581', '15583'], 'IN');
    //$query->condition('fm.numDossier', ['15581'], 'IN');
      
    ;
/*
select id, ranking_score, premiere_page, fiche_id,  nom, filename, legende, credit, numDossier 
from catalogue_picture 
where numDossier in ('15581', '15583');


 *
 */
    return $query;
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    $nom = $row->getSourceProperty('nom');
    $filename = $row->getSourceProperty('filename');
    if (!empty($nom) && !empty($filename)){
      $row->setSourceProperty('destination_nom','public://' . $nom);
      $row->setDestinationProperty('destination_nom', $row->getSourceProperty('destination_nom'));

    }

    return parent::prepareRow($row);
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'id' => $this->t('Identifiant'),
      'ranking_score' => $this->t('Ranking Score'),
      'premiere_page' => $this->t('Premiere Page'),
      'fiche_id' => $this->t('Fiche Id'),
      'nom' => $this->t('Chemin'),
      'filename' => $this->t('Nom Fichier'),
      'legende' => $this->t('Legende'),
      'credit' => $this->t('Credit'),
      'numDossier' => $this->t('Num Dossier'),

    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    $ids['id']['type'] = 'integer';
    return $ids;
  }


}
