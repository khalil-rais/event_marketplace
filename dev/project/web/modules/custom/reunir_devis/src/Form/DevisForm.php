<?php

    namespace Drupal\reunir_devis\Form;
    
    use Drupal\Core\Form\FormBase;
    use Drupal\Core\Form\FormStateInterface;
    use Drupal\Core\Url;
    use Symfony\Component\HttpFoundation\RedirectResponse;
    
    class DevisForm extends FormBase {
    
        public function getFormId() {
            return "devis_form";
        }
        public function buildForm(array $form, FormStateInterface $form_state) {
            $param = \Drupal::request()->query->all();
            $session = \Drupal::request()->getSession();
            $data = [
                'titre' => $param['titre'] ?? $session->get('titre', ''),
                'description' => $param['description'] ?? $session->get('description', ''),
                'lastname' => $session->get('lastname', ''),
                'email' => $session->get('email', ''),
                'cpage' => $session->get('cpage', 1),
            ];
            if (isset($param['titre']) ) {
                $session->set('titre', $param['titre']);
            }
            if (isset($param['description']) ) {
                $session->set('description', $param['description']);
            }
            if (!$form_state->has("cpage")) {
                $form_state->set("cpage", (int) $param['step'] ?? null);
            }
            if ($form_state->has("cpage") && $form_state->get("cpage") == 2) {
                return $this->secondForm($form, $data, $form_state);
            }
            if ($form_state->has("cpage") && $form_state->get("cpage") == 3) {
                return $this->thirdForm($form, $data, $form_state);
            }
            $form_state->set("cpage", 1);
            $form['titre'] = [
                '#type' => 'textfield',
                '#title' => 'Titre',
                '#default_value' => $data['titre'],
            ];
            $form['description'] = [
                '#type' => 'textarea',
                '#title' => 'Description',
                '#default_value' => $data['description'],
            ];
            $form['firstnext'] = [
                '#type' => 'submit',
                '#value' => 'Next',
                '#submit' => ['::firstNext'],
            ];
            return $form;
        }
    
        public function firstNext(array &$form, FormStateInterface $form_state) {
            $session = \Drupal::request()->getSession();
            $session->set("titre", $form_state->getValue('titre'));
            $session->set("description", $form_state->getValue('description'));
            $session->set("cpage", 2);
            $form_state->set("cpage", 2);
            $form_state->setRebuild(TRUE);
        }
    
        public function secondForm(array $form, array $data, FormStateInterface $form_state) {
            if (!$this->currentUser()->isAuthenticated()) {
                $session = \Drupal::request()->getSession();
                $login_url = Url::fromRoute('user.login', ['step' => 2], ['query' => [
                    'destination' => '/form/devis?step=2' . '&titre=' . $session->get('titre'). '&description=' . $session->get('description')
                ]]);
                $response = new RedirectResponse($login_url->toString());
                $response->send();
            }
    
            $form['lastname'] = [
                '#type' => 'textfield',
                '#title' => 'Last Name',
                '#default_value' => $data['lastname'] ?? '',
            ];
            $form['secondback'] = [
                '#type' => 'submit',
                '#value' => 'Back',
                '#submit' => ['::secondBack'],
            ];
            $form['secondnext'] = [
                '#type' => 'submit',
                '#value' => 'Next',
                '#submit' => ['::secondNext'],
            ];
            return $form;
        }
    
        public function secondBack(array &$form, FormStateInterface $form_state) {
            $session = \Drupal::request()->getSession();
            $session->set("lastname", $form_state->getValue('lastname'));
            
            $form_state->set('titre', $session->get('titre'));
            $form_state->set('description', $session->get('description'));
            $form_state->set("cpage", 1);
            $form_state->setRebuild(TRUE);
        }
    
        public function secondNext(array &$form, FormStateInterface $form_state) {
            $form_state->set("cpage", 3);
            $session = \Drupal::request()->getSession();
            $session->set("lastname", $form_state->getValue('lastname'));
            $form_state->setRebuild(TRUE);
        }
    
        public function thirdForm(array $form, array $data, FormStateInterface $form_state) {
            $form['email'] = [
                '#type' => 'textfield',
                '#title' => 'Email ID',
                '#default_value' => $data['email'] ?? '',
            ];

            $form['titre'] = [
                '#type' => 'textfield',
                '#title' => 'Titre',
                '#default_value' => $data['titre'],
            ];
            $form['description'] = [
                '#type' => 'textarea',
                '#title' => 'Description',
                '#default_value' => $data['description'],
            ];
    
            $form['lastname'] = [
                '#type' => 'textfield',
                '#title' => 'Last Name',
                '#default_value' => $data['lastname'] ?? '',
            ];
            $form['thirdback'] = [
                '#type' => 'submit',
                '#value' => 'Back',
                '#submit' => ['::thirdBack'],
            ];
            $form['submit'] = [
                '#type' => 'submit',
                '#value' => 'Submit',
            ];
    
            return $form;
        }
    
        public function thirdBack(array &$form, FormStateInterface $form_state) {
            $session = \Drupal::request()->getSession();
            $session->set("email", $form_state->getValue('email'));
            $form_state->set("cpage", 2);
            $form_state->setRebuild(TRUE);
        }
    
        public function submitForm(array &$form, FormStateInterface $form_state) {
            if (isset($_SESSION['reunir_devis_destination'])) {
                $destination = $_SESSION['reunir_devis_destination'];
                unset($_SESSION['reunir_devis_destination']);
    
                $response = new RedirectResponse(Url::fromRoute('reunir_devis.devis_form', [], ['query' => $destination['query']])->toString());
                $response->send();
            }
            $session = \Drupal::request()->getSession();
            $mail = $session->get("email");
            $titre = $session->get("titre");
            $description = $session->get("description");
            $lastname = $session->get("lastname");
            /*$this->messenger()->addMessage($this->t("The form submitted successfully with Name: @titre, @description,  @last , Email: @mail", [
                '@titre' => $titre,
                '@description' => $description,
                '@last' => $lastname,
                '@mail' => $mail,
            ]));*/
        }
    }
    