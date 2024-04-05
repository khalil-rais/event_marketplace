
/**
 * @file
 * Fit locations.
 */

 //(function (Drupal) {
  (function($, Drupal, drupalSettings, once) {  
  "use strict";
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
    }
  };  

})(jQuery, Drupal, drupalSettings, once);
