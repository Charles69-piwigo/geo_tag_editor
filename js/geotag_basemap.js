// Fonds de carte partagés (éditeur de photo + admin "Lieux personnels").
// La liste des fonds proposés et le fond par défaut viennent de la configuration du plugin
// (onglet admin "Fonds de carte"), exposée par PHP dans window.GeoTagBasemapConfig.
// Plusieurs fonds actifs → sélecteur de couches Leaflet ; le dernier fond choisi est mémorisé
// dans le navigateur (localStorage).
// Fonds vectoriels OpenFreeMap (MapLibre GL) : repli automatique sur les tuiles raster
// OpenStreetMap si MapLibre n'est pas chargé, si WebGL est indisponible ou si le style ne
// peut pas être récupéré.
(function() {
  var STORAGE_KEY = 'geotag_basemap';

  var OSM_ATTR = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors';
  var OFM_ATTR = '<a href="https://openfreemap.org" target="_blank" rel="noopener">OpenFreeMap</a> ' +
    '&copy; <a href="https://openmaptiles.org/" target="_blank" rel="noopener">OpenMapTiles</a> ' +
    'data from <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>';
  var ESRI_ATTR = 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, ' +
    'Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community';
  var ESRI_URL = 'https://server.arcgisonline.com/ArcGIS/rest/services/';

  // Définition des fonds (identifiants = liste blanche de lib/geotag_basemaps.php)
  var DEFS = {
    ofm_liberty:  { vector: 'https://tiles.openfreemap.org/styles/liberty' },
    ofm_bright:   { vector: 'https://tiles.openfreemap.org/styles/bright' },
    ofm_positron: { vector: 'https://tiles.openfreemap.org/styles/positron' },
    osm: {
      url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
      options: { attribution: OSM_ATTR, maxZoom: 19 }
    },
    osm_fr: {
      url: 'https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png',
      options: { attribution: '&copy; OpenStreetMap France | ' + OSM_ATTR, maxZoom: 19 }
    },
    carto_voyager: {
      url: 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png',
      options: {
        attribution: OSM_ATTR + ' &copy; <a href="https://carto.com/attributions" target="_blank" rel="noopener">CARTO</a>',
        subdomains: 'abcd', maxZoom: 19
      }
    },
    opentopomap: {
      url: 'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png',
      options: {
        attribution: 'Map data: ' + OSM_ATTR + ', SRTM | Map style: &copy; ' +
          '<a href="https://opentopomap.org" target="_blank" rel="noopener">OpenTopoMap</a> (CC-BY-SA)',
        maxZoom: 17
      }
    },
    esri_imagery: {
      url: ESRI_URL + 'World_Imagery/MapServer/tile/{z}/{y}/{x}',
      options: { attribution: ESRI_ATTR, maxZoom: 19 }
    },
    esri_hybrid: {
      url: ESRI_URL + 'World_Imagery/MapServer/tile/{z}/{y}/{x}',
      options: { attribution: ESRI_ATTR, maxZoom: 19 },
      overlay: ESRI_URL + 'Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}'
    }
  };

  function hasWebGL() {
    try {
      var canvas = document.createElement('canvas');
      return !!(canvas.getContext('webgl2') || canvas.getContext('webgl'));
    } catch (e) {
      return false;
    }
  }

  function vectorAvailable(L) {
    return typeof L.maplibreGL === 'function' && !!window.maplibregl && hasWebGL();
  }

  function osmRaster(L) {
    return L.tileLayer(DEFS.osm.url, DEFS.osm.options);
  }

  function readStored() {
    try { return window.localStorage.getItem(STORAGE_KEY); } catch (e) { return null; }
  }

  function writeStored(id) {
    try { window.localStorage.setItem(STORAGE_KEY, id); } catch (e) { /* ignoré */ }
  }

  // Crée la couche Leaflet d'un fond, ou null si impossible (vectoriel sans WebGL...)
  function createLayer(L, map, id) {
    var def = DEFS[id];
    if (!def) {
      return null;
    }
    if (def.vector) {
      if (!vectorAvailable(L)) {
        return null;
      }
      var layer;
      try {
        layer = L.maplibreGL({ style: def.vector, maxZoom: 19, attribution: OFM_ATTR });
      } catch (e) {
        return null;
      }
      // Si le style ne se charge pas, remplacer par les tuiles raster OSM
      layer.on('add', function() {
        var glMap = layer.getMaplibreMap && layer.getMaplibreMap();
        if (!glMap || layer._geotagErrorHooked) {
          return;
        }
        layer._geotagErrorHooked = true;
        var loaded = false;
        glMap.once('load', function() { loaded = true; });
        glMap.on('error', function() {
          if (!loaded && map.hasLayer(layer)) {
            map.removeLayer(layer);
            osmRaster(L).addTo(map);
          }
        });
      });
      return layer;
    }
    var base = L.tileLayer(def.url, def.options);
    if (def.overlay) {
      return L.layerGroup([base, L.tileLayer(def.overlay, { maxZoom: def.options.maxZoom })]);
    }
    return base;
  }

  window.GeoTagBasemap = {
    add: function(L, map) {
      var cfg = window.GeoTagBasemapConfig || { layers: [{ id: 'ofm_liberty', label: 'OpenFreeMap' }], default: 'ofm_liberty' };

      // Images du marqueur : sans ce chemin, Leaflet le déduit du CSS d'un autre plugin (ex. osm_map)
      if (cfg.iconPath) {
        L.Icon.Default.imagePath = cfg.iconPath;
      }

      var layers = {};      // libellé → couche (pour le sélecteur)
      var byId = {};
      var order = [];
      (cfg.layers || []).forEach(function(item) {
        var layer = createLayer(L, map, item.id);
        if (layer) {
          layers[item.label] = layer;
          byId[item.id] = layer;
          order.push(item.id);
        }
      });

      // Aucun fond utilisable (ex. seulement des fonds vectoriels sans WebGL) → OSM raster
      if (order.length === 0) {
        return osmRaster(L).addTo(map);
      }

      var stored = readStored();
      var chosen = (stored && byId[stored]) ? stored : (byId[cfg.default] ? cfg.default : order[0]);
      var active = byId[chosen];
      active.addTo(map);

      if (order.length > 1) {
        L.control.layers(layers, null, { position: 'topright' }).addTo(map);
        map.on('baselayerchange', function(e) {
          for (var id in byId) {
            if (byId.hasOwnProperty(id) && byId[id] === e.layer) {
              writeStored(id);
              break;
            }
          }
        });
      }
      return active;
    }
  };
})();
