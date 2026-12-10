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
 * Balise <script> qui expose la configuration à js/geotag_basemap.js.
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
  $data = array('layers' => $layers, 'default' => $config['default']);
  return '<script>window.GeoTagBasemapConfig = '
    . json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
    . ';</script>';
}

/**
 * Balises <script> MapLibre GL + plugin Leaflet (seulement si un fond vectoriel est actif).
 */
function geotag_basemaps_vector_scripts($config = null)
{
  if (!geotag_basemaps_needs_vector($config)) {
    return '';
  }
  return '
  <script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"
          integrity="sha256-vpYzxNhw4m+zfxz+XFp3GBZnEUAD6hYgeseFDY2ordE="
          crossorigin=""></script>
  <script src="https://unpkg.com/@maplibre/maplibre-gl-leaflet@0.0.22/leaflet-maplibre-gl.js"
          integrity="sha256-WezY0rMnedJPG9Jrh8iJDyfkpueFjZk70X5Nh45tJnc="
          crossorigin=""></script>';
}

function geotag_basemaps_vector_css($config = null)
{
  if (!geotag_basemaps_needs_vector($config)) {
    return '';
  }
  return '
  <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css"
        integrity="sha256-V2sIX92Uh6ZaGSFTKMHghsB85b9toJtmazgG09AI2uk="
        crossorigin="" />';
}
