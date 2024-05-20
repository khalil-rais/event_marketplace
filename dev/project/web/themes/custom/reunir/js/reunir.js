
/**
 * @file
 * Fit locations.
 */

 //(function (Drupal) {
  (function($, Drupal, drupalSettings, once) {  
  "use strict";
  Drupal.behaviors.mapSystem = {
    attach: function (context, settings) {

        //console.log("Initialization");
        //console.log(context);
        $(once('myfeature', '#map-element', context)).each(function () {
          if(typeof settings.gestion != 'undefined' &&
          typeof settings.gestion.longitude != 'undefined' &&
          typeof settings.gestion.latitude != 'undefined' ){
            // Creating map options
            //console.log('Coords are: ' + settings.gestion.longitude + '-' + settings.gestion.latitude + '.');
            var mapOptions = {
              //center: [settings.gestion.longitude, settings.gestion.latitude],
              center: [settings.gestion.latitude, settings.gestion.longitude],
              zoom: 10
            }
            // Creating a map object
            var map = new L.map('map-element', mapOptions);
            // Creating a Layer object
            var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
            
            // Adding layer to the map
            map.addLayer(layer);
            //L.marker([settings.gestion.longitude, settings.gestion.latitude]).addTo(map);
            L.marker([settings.gestion.latitude, settings.gestion.longitude]).addTo(map);


            $('#exampleModal').on('shown.bs.modal', function () {
              setTimeout(function() {
                //console.log("Versuch 135");
                //map.invalidateSize();
                if(typeof map != 'undefined'){ 
                  map.invalidateSize();
                  //console.log("Versuch 145");            
                }
              }, 10);
            });
          }
        });
    }
  };  
  Drupal.behaviors.maps = {
    attach:function (context, settings) {
      //leaflet
      //var map_id =  $("div").find(`[data-map-type='leaflet']`).attr("id");
      //console.log("My Map400" + map_id);
      
      /*$(document).bind('leaflet.map', function(event, map, lMap) {
        console.log("My Map300");
        L.control.zoomslider().addTo(lMap);
      });*/

      // Add legends to each leaflet map instance in Drupal's settings array
      $(settings.leaflet).each(function() {
        //console.log("My Map400");
        // Get the map object from the current iteration
        var map = this.lMap;
        //console.log('this.lMap', map);
        // Get the geojson
        var basePath = settings.customSettings.basePath;
        var geoJsonFile = basePath + '/data/geoJASONshort_fixed.geojson';
        $.getJSON(geoJsonFile, function(data) {
          //console.log('DATA!!!', data);
          var geojson = L.geoJson(data, {
            style: function (feature) { 
              return {color: feature.properties.color};
            },
            onEachFeature: function (feature, layer) {
              //console.log(feature.properties.market);
              layer.bindPopup(feature.properties.market);
            }
          });
          geojson.addTo(map);
        });

        // Footer Copyright
        L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
          //attribution: 'Test Overlay'
        }).addTo(map);  

        // turn off scrollWheel zooming
        map.scrollWheelZoom.disable();
        
      }); //$(settings.leaflet).each(function()
    }//attach:function (context, settings)
  };//Drupal.behaviors.maps

//} (Drupal));
})(jQuery, Drupal, drupalSettings, once);
