
/**
 * @file
 * Fit locations.
 */

 //(function (Drupal) {
  (function($, Drupal, drupalSettings, once) {  
  "use strict";

  /**
   * Remove entity reference ID from "entity_autocomplete" field.
   *
   * @type {{attach: Drupal.behaviors.autocompleteReferenceEntityId.attach}}
   */
   Drupal.behaviors.autocompleteReferenceEntityId = {
    attach: function (context) {
      // Remove reference IDs for autocomplete elements on init.
      console.log("Remove reference IDs for autocomplete elements on init.");
      //$('.form-autocomplete', context).once('replaceReferenceIdOnInit').each(function () {
      $(once('replaceReferenceIdOnInit', '.form-autocomplete', context)).each(function () {
        //$(once('myfeature', '#map-element', context)).each(function () {
        console.log("Remove reference IDs for autocomplete elements on init20.");
        let splitValues = (this.value && this.value !== 'false') ?
          Drupal.autocomplete.splitValues(this.value) : [];

        if (splitValues.length > 0) {
          console.log("splitValues.length");
          let labelValues = [];
          for (let i in splitValues) {
            let value = splitValues[i].trim();
            let entityIdMatch = value.match(/\s*\((.*?)\)$/);
            if (entityIdMatch) {
              console.log("Id to be removed");
              console.log(entityIdMatch[0]);
              labelValues[i] = value.replace(entityIdMatch[0], '');
            }
          }

          if (labelValues.length > 0) {
            $(this).data('real-value', splitValues.join(', '));
            this.value = labelValues.join(', ');
          }
        }
      });
      $(once('express_search', '#express-search-form-container', context)).each(function () {
        // Show the element once the jquery is loaded.
        $(this).removeClass('visibility-hidden');
      });
    }
  };
  /**
   * Add custom select handler.
   */
  // Script related to the autocomplete of field of city field.
  let autocomplete = Drupal.autocomplete.options;
  autocomplete.originalValues = [];
  autocomplete.labelValues = [];


  autocomplete.select = function (event, ui) {
    console.log("autocomplete.select 2");
    console.log(event.target.value);
    autocomplete.labelValues = Drupal.autocomplete.splitValues(event.target.value);
    console.log("autocomplete.select 3");
    console.log(autocomplete.labelValues);
    autocomplete.labelValues.pop();
    autocomplete.labelValues.push(ui.item.label);
    autocomplete.originalValues.push(ui.item.value);

    $(event.target).data('real-value', autocomplete.originalValues.join(', '));
    event.target.value = autocomplete.labelValues.join(', ');

    return false;
  }

})(jQuery, Drupal, drupalSettings, once);
