<?php

/**
 * @file
 * Theme settings form for Ice System theme.
 */

/**
 * Implements hook_form_system_theme_settings_alter().
 */
function ice_system_form_system_theme_settings_alter(&$form, &$form_state) {

  $form['ice_system'] = [
    '#type' => 'details',
    '#title' => t('Ice System'),
    '#open' => TRUE,
  ];

  $form['ice_system']['font_size'] = [
    '#type' => 'number',
    '#title' => t('Font size'),
    '#min' => 12,
    '#max' => 18,
    '#default_value' => theme_get_setting('font_size'),
  ];

}
