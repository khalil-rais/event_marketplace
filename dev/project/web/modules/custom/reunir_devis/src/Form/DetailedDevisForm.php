<?php

    namespace Drupal\reunir_devis\Form;
    
    use Drupal\Core\Form\FormBase;
    use Drupal\Core\Form\FormStateInterface;
    use Drupal\Core\Url;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    
    class DetailedDevisForm extends FormBase {
    
        public function getFormId() {
            return "detailed_devis_form";
        }
        public function buildForm(array $form, FormStateInterface $form_state, string $node_ref = null) {
            $form['#cache'] = ['max-age' => 0];
            $session = \Drupal::request()->getSession();
            $cpage = $session->get("cpage");
            //$this->messenger()->addMessage('Formulaire de Routage: '.time());
            if(isset($cpage) && ($cpage == 1 || $cpage == 3)){
                $data = $session->get("session_information");
                return $this->firstForm($form, $data, $form_state);
            }
            elseif(isset($cpage) && $cpage == 2){
                $data = $session->get('step_1_data');
                return $this->secondForm($form, $data, $form_state);
            }
            return $form;
        }
        public function firstNext(array &$form, FormStateInterface $form_state) {
            $session = \Drupal::request()->getSession();
            $session->set("step_1_data", $form_state->getValues());
            $session->set("cpage", 2);
            $session_all = $this->multi_implode($session->all(), ", ");
            //$this->messenger()->addMessage('firstNext: ' . $session_all);
            //$this->messenger()->addMessage('date_debut: ' . $form_state->getValue(['date_debut']));
            //$form['date_evt']['date_flexible'] = array(

            $default_values_keys = [
                'budget',
                'nom_evt', 
                'nombre_participant',
                'destination_souhaitee',
                'lieu_dernier_evt',
                'demandes_specifiques',
                'services_souhaites',
                'type_evt',
                'date_flexible',
                'date_debut',
                'date_fin',
            ];

            foreach ($default_values_keys as $values){
                if($values == 'type_evt'){
                    $session->set($values, $form_state->getValue(['type_evt_simple']));
                }
                else{
                    $session->set($values, $form_state->getValue([$values]));
                }
                
            }

            $form_state->setRebuild(TRUE);
        }

        public function multi_implode($array, $glue) {
            $ret = '';
        
            foreach ($array as $item) {
                if (is_array($item)) {
                    $ret .= $this->multi_implode($item, $glue) . $glue;
                } else {
                    $ret .= $item . $glue;
                }
            }
        
            $ret = substr($ret, 0, 0-strlen($glue));
        
            return $ret;
        }

        public function secondBack(array &$form, FormStateInterface $form_state) {
            $session = \Drupal::request()->getSession();
            $session->set("step_2_data", $form_state->getValues());
            $session->set("cpage", 1);
            $default_values_keys = [
                'customer_prenom',
                'customer_nom', 
                'customer_societe',
                'customer_telephone',
                'customer_email',
            ];

            foreach ($default_values_keys as $values){
                $session->set($values, $form_state->getValue([$values]));
            }

            $form_state->setRebuild(TRUE);
        }
    
        public function firstForm(array $form, array $session_information, FormStateInterface $form_state) {    
            $form_state->set("cpage", 1);
            $form_state->setRebuild(TRUE);
            $form_state_values = $form_state->getValues();
            //$this->messenger()->addMessage('First Form: ' . implode(", ", $form_state_values));
            $session = \Drupal::request()->getSession();
            $session_all = $this->multi_implode($session->all(), ", ");            
            //$session->set("budget", $form_state->getValue(['budget']));
            //$this->messenger()->addMessage('First Form Session: '. $session_all);            
            $budget = $session->get('budget');
            //$this->messenger()->addMessage('Budget: '. $budget);

            
            $form['nom_evt'] = [
                '#type' => 'textfield',
                '#title' => 'Nom de votre évènement',
                '#default_value' => $session->get('nom_evt'),
            ];
            $form['type_evt_simple'] = [
                '#type' => 'select',
                '#title' => 'Nature de votre évènement',
                '#options' => [],
                '#empty_option' => 'Choisir',
                '#empty_value' => 'aucun',
                '#default_value' => !empty($session->get('type_evt')) ? $session->get('type_evt') : 'aucun',
            ];
            $vid = 'type_evenement';
            $terms =\Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadTree($vid);
            foreach ($terms as $term) {
                $form['type_evt_simple']['#options'][$term->tid] = $term->name;
            }
            $form['nombre_participant'] = [
                '#type' => 'textfield',
                '#title' => 'Nombre de Participants',
                '#attributes' => ['class' => ['sm-input']],
                '#default_value' => !empty($session->get('nombre_participant')) ? $session->get('nombre_participant') : '',                
            ];
            
            $form['fiche_infos'] = [
                '#type' => 'hidden',
                '#value' => !empty($session->get('fiche_infos')) ? $session->get('fiche_infos') : '',
            ];

            $form['destination_souhaitee'] = [
                '#type' => 'textfield',
                '#title' => 'Destination Souhaitée',
                '#default_value' => $session->get('destination_souhaitee'),
            ];
            $form['budget'] = [
                '#type' => 'textfield',
                '#title' => 'Budget',
                '#attributes' => ['class' => ['sm-input']],
                '#default_value' => $session->get('budget'),
            ];
            $form['lieu_dernier_evt'] = [
                '#type' => 'textfield',
                '#title' => 'Lieu de votre dernier évènement',
                '#default_value' => $session->get('lieu_dernier_evt'),
            ];
            $form['date_evt'] = array(
                '#type' => 'fieldset',
                '#title' => "Date de l'évènement",
                );
            $form['date_evt']['date_debut'] = array(
                '#type' => 'date',
                '#title' => 'Date de Début',
                '#default_value' => $session->get('date_debut'),
            );
            $form['date_evt']['date_fin'] = array(
                '#type' => 'date',
                '#title' => 'Date de Fin',
                '#default_value' => $session->get('date_fin'),
            );
            $form['date_evt']['date_flexible'] = array(
                '#type' => 'checkbox',
                '#title' => 'Dates Flexibles',
                '#default_value' => $session->get('date_flexible'),
            );
            $form['services_souhaites'] = array(
                '#title' => 'Services Souhaités',
                '#type' => 'checkboxes',
                '#options' => [
                    1 => 'Salle de Réunion', 
                    2 => 'Hébgergement', 
                    3 => 'Restauration', 
                ],
                '#default_value' => !empty($session->get('formule')) ? $session->get('formule') : [],
            );

            $form['demandes_specifiques'] = array(
                '#type' => 'textfield',
                '#title' => 'Demandes Spécifiques',
                '#default_value' => $session->get('demandes_specifiques'),
            );


            $form['submit'] = [
                '#type' => 'submit',
                '#value' => 'Suivant',
                '#submit' => ['::firstNext'],
                '#attributes' => ['class' => [
                    'btn',
                    'btn-primary-theme'],
                ],
            ];
            return $form;
        }
    
        public function secondForm(array $form, array $data, FormStateInterface $form_state) {    
            $session = \Drupal::request()->getSession();
            $form_state->set("cpage", 2);
            $form_state->setRebuild(TRUE);
            $form['customer_prenom'] = [
                '#type' => 'textfield',
                '#title' => 'Prénom',
                //'#default_value' => $data['prenom'] ?? '',
                '#default_value' => $session->get('customer_prenom'),
            ];
            $form['customer_nom'] = [
                '#type' => 'textfield',
                '#title' => 'Nom',
                //'#default_value' => $data['nom'] ?? '',
                '#default_value' => $session->get('customer_nom'),
            ];
            $form['customer_societe'] = [
                '#type' => 'textfield',
                '#title' => 'Société',
                //'#default_value' => $data['societe'] ?? '',
                '#default_value' => $session->get('customer_societe'),
                '#required' => true,
            ];
            $form['customer_telephone'] = [
                '#type' => 'textfield',
                '#title' => 'Téléphone',
                //'#default_value' => $data['telephone'] ?? '',
                '#default_value' => $session->get('customer_telephone'),
                '#required' => true,
            ];
            $form['customer_email'] = [
                '#type' => 'email',
                '#title' => 'E-mail',
                //'#default_value' => $data['email'] ?? '',
                '#default_value' => $session->get('customer_email'),
                '#required' => true,
            ];

            $form['process_workflow'] = [
                '#type' => 'fieldset',
                //'#title' => "Date de l'évènement",
            ];

            $form['process_workflow']['secondback'] = [
                '#type' => 'submit',
                '#value' => 'Précédent',
                '#submit' => ['::secondBack'],
                '#attributes' => [
                    'class' => [
                        'cancel',
                    ],
                ],
            ];
            $form['process_workflow']['secondnext'] = [
                '#type' => 'submit',
                '#value' => 'Suivant',
                '#attributes' => [
                    'class' => [
                        'connect',
                    ],
                ],
            ];
            $form['#cache'] = ['max-age' => 0];
            return $form;
        }

        public function submitForm(array &$form, FormStateInterface $form_state) {
            $session = \Drupal::request()->getSession();
            $cpage = $session->get('cpage');
            if($cpage == 2){
                $step_1_data = $session->get('step_1_data');
                $session->set('step_1_data',[]);
                //$step_2_data = $session->get('step_2_data');
                $step_2_data = $form_state->getValues();
                //dpm($step_2_data);
                //$session->set('step_2_data',[]);

                $session->set("cpage", 3);
                //$this->messenger()->addMessage('Votre Demande a été transmise avec succès. Nous vous contacterons par courriel ou par télphone dans la journée pour un premier retour.');

                $form_state->setRebuild(TRUE);

                // Sending e-mail notification.
                $service_handling  = \Drupal ::service('reunir.email') ;
                // Get the route parameters
                $route_name = \Drupal::routeMatch()->getRouteName();
                $to_cc = 'projetseminaire@reunir.com';
                // If the company is premium, we add it is e-mail.
                if($route_name=='reunir_devis.detailed_devis_form'){
                    $node_ref = \Drupal::routeMatch()->getParameter('node_ref');
                    $node = \Drupal::entityTypeManager()->getStorage('node')->load($node_ref);
                    $field_boolean_mono_3 = $node->get('field_boolean_mono_3')->getValue();
                    $field_email_mono_1 = $node->get('field_email_mono_1')->getValue();
                    if(!(isset($field_boolean_mono_3[0]['value']) && $field_boolean_mono_3[0]['value'] == 1)){
                        if(isset($field_email_mono_1[0]['value'])){
                            $to_cc = $field_email_mono_1[0]['value'];
                        }
                    }
                }

                if(!empty($step_1_data["type_evt"])){
                    $vid = 'type_evenement';
                    $terms =\Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadTree($vid);  
                    $listEvt = ['aucun' => 'Aucune sélection'];
                    foreach ($terms as $term) {
                        $listEvt[$term->tid] = $term->name;
                    }
                    $step_1_data["type_evt"] = $listEvt[$step_1_data["type_evt"]];
                }

                if ($step_1_data["date_flexible"] == "1"){
                    $step_1_data["date_flexible"] = "Oui";
                }
                else{
                    $step_1_data["date_flexible"] = "Non";
                }
                $services_souhaites = [
                    1 => 'Salle de Réunion', 
                    2 => 'Hébgergement',
                    3 => 'Restauration', 
                ];
                foreach($step_1_data["services_souhaites"] as $key => $value){
                    if ($value){
                        $step_1_data["services_souhaites"][$key] = $services_souhaites[$key];
                    }
                    else{
                        unset($step_1_data["services_souhaites"][$key]);
                    }
                }
                $step_1_data["services_souhaites"] = implode (', ', $step_1_data["services_souhaites"]);
                $texte_html= '
                <p>R&eacute;ception de demande de Devis:</p>
                <p><span><strong>Nom de votre &eacute;v&egrave;nement</strong>:</span>'. htmlentities($step_1_data["nom_evt"]) . ' </p>'.
                '<p><span><strong>Type de votre &eacute;v&egrave;nement</strong>:</span>'. htmlentities($step_1_data["type_evt"]) . ' </p>'.
                '<p><span><strong>Lieu s&eacute;lectionn&eacute;</strong>:</span>'. htmlentities($step_1_data["fiche_infos"]) . ' </p>'.
                '<p><span><strong>Nombre de Participants</strong>:</span>'. htmlentities($step_1_data["nombre_participant"]) . ' </p>'.
                '<p><span><strong>Destination Souhait&eacute;e</strong>:</span>'. htmlentities($step_1_data["destination_souhaitee"]) . ' </p>'.
                '<p><span><strong>Budget</strong>:</span>'. htmlentities($step_1_data["budget"]) . ' </p>'.
                '<p><span><strong>Lieu de votre dernier &eacute;v&egrave;nement</strong>:</span>'. htmlentities($step_1_data["lieu_dernier_evt"]) . ' </p>'.
                '<p><span><strong>Date D&eacute;but</strong>:</span>'. htmlentities($step_1_data["date_debut"]) . ' </p>'.
                '<p><span><strong>Date Fin</strong>:</span>'. htmlentities($step_1_data["date_fin"]) . ' </p>'.
                '<p><span><strong>Dates Flexibles</strong>:</span>'. htmlentities($step_1_data["date_flexible"]) . ' </p>'.
                '<p><span><strong>Services Souhait&eacute;s</strong>:</span>'. htmlentities($step_1_data["services_souhaites"]) . ' </p>'.
                '<p><span><strong>Demandes Sp&eacute;cifiques</strong>:</span>'. htmlentities($step_1_data["demandes_specifiques"]) . ' </p>'.
                
                '<p><span><strong>Pr&eacute;nom</strong>:</span>'. htmlentities($step_2_data["customer_prenom"]) . ' </p>'.
                '<p><span><strong>Nom</strong>:</span>'. htmlentities($step_2_data["customer_nom"]) . ' </p>'.
                '<p><span><strong>Soci&eacute;t&eacute;</strong>:</span>'. htmlentities($step_2_data["customer_societe"]) . ' </p>'.
                '<p><span><strong>T&eacute;l&eacute;phone</strong>:</span>'. htmlentities($step_2_data["customer_telephone"]) . ' </p>'.
                '<p><span><strong>E-Mail</strong>:</span>'. htmlentities($step_2_data["customer_email"]) . ' </p>';
                $titre_mail = htmlentities('Confirmation Devis');

                $sending_result = $service_handling->_notification_mail_smtp ($step_2_data["customer_email"],$to_cc,$texte_html,$titre_mail );
                if($sending_result == 0){
                    $this->messenger()->addMessage('Votre demande de devis a été envoyée avec succès. Nous revenons vers vous par e-mail ou par téléphone concernant l\'offre.');
                }
                else{
                    $this->messenger()->addMessage('Erreur lors de l\'envoi du Devis. Veuillez refaire votre saisie.', 'error');
                }
            }
        }
    }