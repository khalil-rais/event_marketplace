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
            $session = \Drupal::request()->getSession();
            $session->set("step_2_data",[]);
            $session->set("step_2_data",[]);
            $node = \Drupal::routeMatch()->getParameter('node');
            $nodeLabel = '';
            if ($node instanceof \Drupal\node\NodeInterface) {
              // You can get nid and anything else you need from the node object.
              $nodeLabel = $node->label();
            }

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
                '#title' => 'Services Souhaités',
                '#options' => [
                  1 => 'Salles de réunion',
                  2 => 'Hébergement',
                  3 => 'Restauration ',
                ],
            ];
            $form['number_of_participants'] = [
                '#type' => 'textfield',
                //'#title' => 'Nombre de Participants',                
                '#attributes' => [
                    'placeholder' => 'Nombre de Participants',
                ],
            ];
            $form['fiche_infos'] = [
                '#type' => 'hidden',
                '#value' => $nodeLabel,
            ];

            $form['submit'] = [
                '#type' => 'submit',
                '#value' => 'Faire la Demande',
                '#attributes' => [
                    'class' => ['toggle', 'btn', 'btn-primary-theme', 'submit-devis'],
                ],
            ];
            $form['#cache'] = ['max-age' => 0];
            return $form;
        }

        public function submitForm(array &$form, FormStateInterface $form_state) {
            $session = \Drupal::request()->getSession();
            $session->set('session_information', $form_state->getValues());
            $session->set("cpage", 1);
            $form_state->setRedirect('reunir_devis.detailed_devis_form');
        }
    }
    