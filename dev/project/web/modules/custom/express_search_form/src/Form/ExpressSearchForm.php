<?php

namespace Drupal\express_search_form\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use \Drupal\Core\Url;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ExpressSearchForm extends FormBase
{

    public function getFormId()
    {
        return 'express_search_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state)
    {

        $form['filter_buttons'] = [
            '#type' => 'fieldset',
            '#title' => $this->t('Filter Buttons'),
            
            'reunion' => [
                '#type' => 'submit',
                '#value' => $this->t('Réunion, Conférence et Séminaire, Congrès'),
                //'#submit' => ['::filterButtonClick'],
            ],
            'hebergement' => [
                '#type' => 'submit',
                '#value' => $this->t('Soirée entreprise'),
                //'#submit' => ['::filterButtonClick'],
            ],
            'restauration' => [
                '#type' => 'submit',
                '#value' => $this->t('Repas d’affaires'),
                //'#submit' => ['::filterButtonClick'],
            ],
            /*
            'activites_animations' => [
                '#type' => 'submit',
                '#value' => $this->t('Activités & Animations'),
                //'#submit' => ['::filterButtonClick'],
            ],*/
        ];

        $form['filter_elements'] = [
            '#type' => 'fieldset',
            '#title' => $this->t('Filter Elements'),
            'reunion_search_location' => [
                '#type' => 'textfield',
                '#autocomplete_route_name' => 'express_search_form.autocomplete.items',
                '#placeholder' => $this->t('Lieu ou Établissement...'),
                '#attributes' => [
                    'class' => ['search-input'],
                ],
            ],
            'reunion_search_people' => [
                '#type' => 'textfield',
                '#placeholder' => $this->t('Nombre de Personnes...'),
            ],
              /*
            'date' => [
                '#type' => 'date',
                '#date_date_format' => 'd/m/Y',
                '#default_value' => NULL,

            ],

            'dates' => [
                '#type' => 'checkbox',
                '#title' => t('Dates flexibles'),

            ],
            'formules' => [
                '#type' => 'checkbox',
                '#title' => t('Voir toutes les formules'),
            ],*/

            // Tabs 2.
            'reunion_search_location_2' => [
                '#type' => 'textfield',
                '#autocomplete_route_name' => 'express_search_form.autocomplete.items',
                '#placeholder' => $this->t('Lieu ou Établissement...'),
                '#attributes' => [
                    'class' => ['search-input'],
                ],
            ],
            'reunion_search_people_2' => [
                '#type' => 'textfield',
                '#placeholder' => $this->t('Nombre de Personnes...'),
            ],

            // Tabs 3.
            'reunion_search_location_3' => [
                '#type' => 'textfield',
                '#autocomplete_route_name' => 'express_search_form.autocomplete.items',
                '#placeholder' => $this->t('Lieu ou Établissement...'),
                '#attributes' => [
                    'class' => ['search-input'],
                ],
            ],
            'reunion_search_people_3' => [
                '#type' => 'textfield',
                '#placeholder' => $this->t('Nombre de Personnes...'),
            ],

        ];
        $form['current_tab'] = array(
            '#type' => 'hidden',
            '#default_value' => '1',
        );

        $form['btn_send'] = [
            '#type' => 'submit',
            //'#submit' => ['::submitForm'],
            //'#value' => 'Faire la Demande',
            '#theme' => 'custom_express_search_form_button',
        ];

        $form['#theme'] = 'form__express_search_form';

        return $form;
    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {        
        //ddl($form_state->getValues(),"ExpressSearchForm:BuildForm 1");                
        $route_destination = 'view.recherche_lieux_seminaires.page_1';
        $route_arguments = [];
        $tabs_field_mapping = [
            '1' => [
                'location' => 'reunion_search_location',
                'capacity' => 'reunion_search_people',
            ],
            '2' => [
                'location' => 'reunion_search_location_2',
                'capacity' => 'reunion_search_people_2',
            ],
            '3' => [
                'location' => 'reunion_search_location_3',
                'capacity' => 'reunion_search_people_3',
            ],
        ];
        $current_tab = $form_state->getValue('current_tab');

        $reunion_search_location = $form_state->getValue($tabs_field_mapping[$current_tab]['location']);

        if(isset($reunion_search_location)){
            if(str_contains($reunion_search_location, '🏢')){
                
                // Provides: <body text='black'>
                $reunion_search_location = str_replace("🏢 ", "", $reunion_search_location);

                $query = \Drupal::entityQuery('node'); 
                $query->condition('title', $reunion_search_location); //searching the title for a search term
                $query->accessCheck(TRUE);
                $node_ids = $query->execute();
                $nodes = \Drupal::entityTypeManager()->getStorage('node')->loadMultiple($node_ids); //process the nodes however is desired
                $result = [];
    
                foreach($nodes as $node){
                  $result[] = $node->id();
                }
                if(count($result) > 0){
                    $route_destination = 'entity.node.canonical';
                    $route_arguments['node'] = $result[0];
                }
                else{
                    $route_destination = 'view.recherche_lieux_seminaires.page_1';
                }
            }
            else{
                $termFieldMapping = [
                    'ville' => 'field_taxo_mono_4_target_id',
                    'departement' => 'field_taxo_mono_2_target_id',
                    'region' => 'field_taxo_mono_1_target_id',
                ];
                $reunion_search_location = str_replace("📌 ", "", $reunion_search_location);
                $query = \Drupal::entityQuery('taxonomy_term'); 
                // Garder pour un prochain usage pour généraliser la recherche.
                $query->condition('name', $reunion_search_location); //searching the title for a search term
                $query->condition('vid', ['ville', 'departement', 'region'], 'IN'); //searching the title for a search term
                $query->accessCheck(TRUE);
                $term_ids = $query->execute();
                $terms = \Drupal\taxonomy\Entity\Term::loadMultiple($term_ids);  //process the nodes however is desired
                $result = [];
                foreach($terms as $term){
                    $route_arguments[$termFieldMapping[$term->bundle()]][] = $term->id();
                }
            }
        }
        $reunion_search_people = $form_state->getValue($tabs_field_mapping[$current_tab]['capacity']);
        if(isset($reunion_search_people)){
            $route_arguments['field_integer_mono_1_value'] = $reunion_search_people;
        }
        // Affectation de la catégorie de lieu.
        if ($current_tab == "2"){
            $route_arguments['field_type_de_lieu_value'] = ['5' => '5'];
        }
        elseif ($current_tab == "3"){
            $route_arguments['field_type_de_lieu_value'] = ['4' => '4'];
        }
        
        $form_state->setRedirect(
            $route_destination,
            $route_arguments,
        );

        return;
    }

    public function filterButtonClick(array &$form, FormStateInterface $form_state)
    {
        ddl($form_state->getValues(),"ExpressSearchForm:BuildForm 2");
        return;
    }
}