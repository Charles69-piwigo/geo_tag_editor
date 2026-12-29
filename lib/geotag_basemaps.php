<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

/**
 * Fonds de carte proposés dans l'éditeur et dans l'admin "Lieux personnels".
 *
 * Configuration : une entrée sérialisée $conf['geo_tag_editor_basemaps']
 *   array('enabled' => array(<id>, ...), 'default' => <id>)
 * Les URL des tuiles sont définies côté JS (js/geotag_basemap.js) ; ici seulement
 * la liste blanche des identifiants, leur libellé et leur type (vectoriel ou raster).
 */

define('GEOTAG_BASEMAPS_PARAM', 'geo_tag_editor_basemaps');

/**
 * Catalogue des fonds disponibles (ordre = ordre d'affichage).
 */
function geotag_basemaps_catalog()
{
  return array(
    'ofm_liberty'   => array('label' => 'OpenFreeMap Liberty', 'vector' => true,
                             'desc' => l10n('Vectoriel, noms en caractères latins + locaux')),
    'ofm_bright'    => array('label' => 'OpenFreeMap Bright', 'vector' => true,
                             'desc' => l10n('Vectoriel, couleurs vives')),
    'ofm_positron'  => array('label' => 'OpenFreeMap Positron', 'vector' => true,
                             'desc' => l10n('Vectoriel, gris clair épuré')),
    'osm'           => array('label' => 'OpenStreetMap', 'vector' => false,
                             'desc' => l10n('Carte OpenStreetMap standard')),
    'osm_fr'        => array('label' => 'OpenStreetMap France', 'vector' => false,
                             'desc' => l10n('Style OSM France, noms en français si disponibles')),
    'carto_voyager' => array('label' => 'CARTO Voyager', 'vector' => false,
                             'desc' => l10n('Carte claire et lisible')),
    'opentopomap'   => array('label' => 'OpenTopoMap', 'vector' => false,
                             'desc' => l10n('Topographique (relief, courbes de niveau), zoom max 17')),
    'esri_imagery'  => array('label' => l10n('Satellite (Esri)'), 'vector' => false,
                             'desc' => l10n('Imagerie satellite / aérienne')),
    'esri_hybrid'   => array('label' => l10n('Satellite + noms (Esri)'), 'vector' => false,
                             'desc' => l10n('Imagerie satellite avec frontières et noms de lieux')),
  );
}

function geotag_basemaps_default_config()
{
  return array(
    'enabled' => array('ofm_liberty', 'osm', 'opentopomap', 'esri_hybrid'),
    'default' => 'ofm_liberty',
  );
}

/**
 * Valide une configuration : identifiants en liste blanche, au moins un fond actif,
 * fond par défaut forcément actif.
 */
function geotag_basemaps_validate($config)
{
  $catalog = geotag_basemaps_catalog();
  $defaults = geotag_basemaps_default_config();

  $default = (is_array($config) && isset($config['default']) && is_string($config['default'])
    && isset($catalog[$config['default']])) ? $config['default'] : null;

  $wanted = (is_array($config) && isset($config['enabled']) && is_array($config['enabled']))
    ? $config['enabled'] : array();
  if ($default !== null) {
    $wanted[] = $default;  // le fond par défaut est forcément proposé
  }

  // Conserver l'ordre du catalogue
  $enabled = array();
  foreach (array_keys($catalog) as $id) {
    if (in_array($id, $wanted, true)) {
      $enabled[] = $id;
    }
  }
  if (empty($enabled)) {
    $enabled = $defaults['enabled'];
  }
  if ($default === null) {
    $default = $enabled[0];
  }

  return array('enabled' => $enabled, 'default' => $default);
}

function geotag_basemaps_get_config()
{
  global $conf;
  $config = null;
  if (isset($conf[GEOTAG_BASEMAPS_PARAM])) {
    $config = safe_unserialize($conf[GEOTAG_BASEMAPS_PARAM]);
  }
  if (!is_array($config)) {
    return geotag_basemaps_default_config();
  }
  return geotag_basemaps_validate($config);
}

function geotag_basemaps_save_config($config)
{
  $config = geotag_basemaps_validate($config);
  conf_update_param(GEOTAG_BASEMAPS_PARAM, serialize($config), true);
  return $config;
}

/**
 * Faut-il charger MapLibre GL (au moins un fond vectoriel actif) ?
 */
function geotag_basemaps_needs_vector($config = null)
{
  if ($config === null) {
    $config = geotag_basemaps_get_config();
  }
  $catalog = geotag_basemaps_catalog();
  foreach ($config['enabled'] as $id) {
    if (!empty($catalog[$id]['vector'])) {
      return true;
    }
  }
  return false;
}

/**
 * Code JavaScript qui expose la configuration à js/geotag_basemap.js.
 */
function geotag_basemaps_js_config($config = null)
{
  if ($config === null) {
    $config = geotag_basemaps_get_config();
  }
  $catalog = geotag_basemaps_catalog();
  $layers = array();
  foreach ($config['enabled'] as $id) {
    $layers[] = array('id' => $id, 'label' => $catalog[$id]['label']);
  }
  $data = array(
    'layers' => $layers,
    'default' => $config['default'],
    'iconPath' => get_root_url() . 'plugins/' . GEOTAG_ID . '/js/vendor/leaflet/images/',
  );
  return 'window.GeoTagBasemapConfig = '
    . json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
    . ';';
}

/**
 * Scripts de la carte, dans l'ordre de chargement (identifiant => fichier du plugin) : Leaflet, MapLibre GL
 * et sa passerelle Leaflet si un fond vectoriel est actif, puis l'isolation dans window.GeoTagLeaflet.
 */
function geotag_basemaps_map_scripts($config = null)
{
  $scripts = array('geotag.leaflet' => 'js/vendor/leaflet/leaflet.min.js');
  if (geotag_basemaps_needs_vector($config)) {
    $scripts['geotag.maplibre'] = 'js/vendor/maplibre-gl/maplibre-gl.min.js';
    $scripts['geotag.maplibre-leaflet'] = 'js/vendor/maplibre-gl-leaflet/leaflet-maplibre-gl.min.js';
  }
  $scripts['geotag.isolate'] = 'js/geotag_leaflet_isolate.js';
  return $scripts;
}

/**
 * Balises <link> des styles de la carte.
 */
function geotag_basemaps_map_css($config = null)
{
  $html = '<link rel="stylesheet" href="' . GEOTAG_PATH . 'js/vendor/leaflet/leaflet.min.css">';
  if (geotag_basemaps_needs_vector($config)) {
    $html .= '
  <link rel="stylesheet" href="' . GEOTAG_PATH . 'js/vendor/maplibre-gl/maplibre-gl.min.css">';
  }
  return $html;
}
