<?php

    namespace Drupal\reunir_devis\Form;
    
    use Drupal\Core\Form\FormBase;
    use Drupal\Core\Form\FormStateInterface;
    use Drupal\Core\Url;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    
    class MiniDevisForm extends FormBase {
    
        public function getFormId() {
            return "mini_devis_form";
        }
        public function buildForm(array $form, FormStateInterface $form_state) {

            $form['type_evt'] = [              
                '#type' => 'radios',
                '#title' => 'Catégorie de votre événement',
                '#options' => [
                ],
            ];

            $vid = 'type_evenement';
            $terms =\Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadTree($vid);
            foreach ($terms as $term) {
             $form['type_evt']['#options'][$term->tid] = $term->name;
            }

            $form['formule'] = [              
                '#type' => 'checkboxes',
                ////form-element--mini-devis-form--checkboxes.html.twig
                '#title' => 'Sélectionner la Formule',
                '#options' => [
                  1 => 'Jusqu’à 25 personnes',
                  2 => 'Jusqu’à 50 personnes',
                  3 => 'Jusqu’à 100 personnes',
                  4 => 'Plus de 100 personnes',
                ],
            ];
            $form['participant'] = [
                '#type' => 'textfield',
                //'#title' => 'Nombre de Participants',                
                '#attributes' => [
                    'placeholder' => 'Nombre de Participants'
                ],
            ];
            $form['submit'] = [
                '#type' => 'submit',
                '#value' => 'Faire la Demande',
            ];
            return $form;
        }

        public function submitForm(array &$form, FormStateInterface $form_state) {
            
        }
    }
    