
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
    }
  };
  /**
   * Add custom select handler.
   */
/*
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
  }*/

  Drupal.behaviors.iceSystem = {
    attach: function (context, settings) {
        $(once('mystar', '.view-id-recherche_lieux_seminaires .form-item-field-integer-mono-5-value', context)).each(function () {
          //console.log("Ahna Jina");
          var status = 0;
          //var star = $(this).val();
          var star = $('[name="field_integer_mono_5_value"]').val();
          if($.isNumeric( star ) && star >= 1 && star <= 5){
              //console.log(star + " is numeric")
              $('#star' + star ).addClass('iconFavorite_hover');
              $('#star' + star ).prevAll('.icon').addClass('iconFavorite_hover');
              $('#star' + star ).nextAll('.icon').removeClass('iconFavorite_hover');
          }

          $('.icon').mouseover(function() {
              // Colorize the current star and the ones before him.
              $(this).addClass('iconFavorite_hover');
              $(this).prevAll('.icon').addClass('iconFavorite_hover');
              $(this).nextAll('.icon').removeClass('iconFavorite_hover');
          });                
          $('.icon').mouseout(function() {
              // Uncolorize the current star and the ones before him.
              //var icon_class = $("input:text").val();
              var icon_class = $('[name="field_integer_mono_5_value"]').val();
              if($.isNumeric( icon_class )){
                  icon_class = "#star" + icon_class;
                  $(icon_class).addClass('iconFavorite_hover');
                  $(icon_class).prevAll('.icon').addClass('iconFavorite_hover');
                  $(icon_class).nextAll('.icon').removeClass('iconFavorite_hover');
              }
              else{
                  $('.view-id-recherche_lieux_seminaires .icon').removeClass('iconFavorite_hover');
              }
          });
          $('.icon').click(function() {
              // Get the star id and assign it to the field.
              $(this).addClass('iconFavorite_hover');
              $(this).prevAll('.icon').addClass('iconFavorite_hover');
              $(this).nextAll('.icon').removeClass('iconFavorite_hover');
              var star = $(this).attr('id').replace("star","");
              if($.isNumeric( star )){
                  if( star != "1" || $('[name="field_integer_mono_5_value"]').val()==''){
                      //$("input:text").val(star);
                      $('[name="field_integer_mono_5_value"]').val(star);
                  }
                  else{
                      //$("input:text").val(null);
                      $('[name="field_integer_mono_5_value"]').val(null);
                      $(".icon").removeClass('iconFavorite_hover');
                  }
              }
          });
        });
        $(once('express_search', '#express-search-form-container', context)).each(function () {
		      // Show the element once the jquery is loaded.
          $(this).removeClass('visibility-hidden');

        });
    }
  };  

})(jQuery, Drupal, drupalSettings, once);
