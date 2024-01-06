<?php

namespace Drupal\search_form\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class SearchForm extends FormBase
{

    public function getFormId()
    {
        return 'search_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state)
    {

        $form['filter_buttons'] = [
            '#type' => 'fieldset',
            '#title' => $this->t('Filter Buttons'),
            'reunion' => [
                '#type' => 'submit',
                '#value' => $this->t('Réunion, Conférence et Séminaire, Congrès'),
                '#submit' => ['::filterButtonClick'],
            ],
            'hebergement' => [
                '#type' => 'submit',
                '#value' => $this->t('Soirée entreprise'),
                '#submit' => ['::filterButtonClick'],
            ],
            'restauration' => [
                '#type' => 'submit',
                '#value' => $this->t('Repas d’affaires'),
                '#submit' => ['::filterButtonClick'],
            ],
            'activites_animations' => [
                '#type' => 'submit',
                '#value' => $this->t('Activités & Animations'),
                '#submit' => ['::filterButtonClick'],
            ],
        ];

        $form['filter_elements'] = [
            '#type' => 'fieldset',
            '#title' => $this->t('Filter Elements'),
            'reunion_search' => [
                '#type' => 'textfield',
                '#placeholder' => $this->t('Paris, 75, ile-de-france...'),
                '#attributes' => [
                    'class' => ['search-input'],
                ],
            ],
            'people' => [
                '#type' => 'textfield',
                '#placeholder' => $this->t('10 personnes...'),

            ],
            'name' => [
                '#type' => 'textfield',
                '#placeholder' => $this->t('nom...'),
            ],
        ];

        $form['btn_send'] = [
            '#type' => 'submit',
            '#submit' => ['::submitForm'],
            '#theme' => 'custom_search_form_button',
        ];

        $form['#theme'] = 'form__search_form';

        return $form;
    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        return;
    }

    public function filterButtonClick(array &$form, FormStateInterface $form_state)
    {
        return;
    }
}