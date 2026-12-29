<?php
/*
Plugin Name: geo_tag_editor
Version: auto
Description: Gestion des coordonnées GPS dans les métadonnées
Plugin URI: https://piwigo.org/ext/extension_view.php?eid=1057
Author: Charles69
Has Settings: webmaster
*/

/*
 * Copyright (C) 2025-2026 Charles69
 * SPDX-License-Identifier: GPL-2.0-or-later
 *
 * Logiciel libre : vous pouvez le redistribuer et le modifier selon les termes de la GNU General
 * Public License publiée par la Free Software Foundation, en version 2 ou, à votre choix, toute
 * version ultérieure. Il est distribué SANS AUCUNE GARANTIE. Texte complet : fichier LICENSE.
 */

//============= VERSIONS ============================================
/*
version 3.0 - 29/12/2026 (regroupe 2.5.1 et 2.5.2)
    compatible Piwigo 16.5 et 17
    licence du plugin : GPL version 2 ou ultérieure (fichier LICENSE)
    garde dans les fichiers de langue
    Piwigo 17 / thème Macadamia : le bouton Geo Taguer ne réagissait pas, le pied de page de ce thème
    n'affiche pas « footer_elements ». Les scripts passent par le chargeur du cœur
    (func_combine_script), affiché par tous les thèmes en 16 comme en 17 ; bouton ajouté avec
    add_picture_button (une ligne lisible dans le menu de la roue dentée)
    Macadamia : après un changement de photo en plein écran, Geo Taguer ouvre la photo affichée
    Leaflet, MapLibre GL et maplibre-gl-leaflet embarqués dans js/vendor (règle PEM : plus de CDN),
    mêmes versions qu'avant ; les fonds de carte et la recherche de lieux restent en ligne
    scripts de l'éditeur chargés seulement pour qui peut géotaguer la photo
    la classe « pwg-icon » faisait dessiner une image du thème derrière l'icône
    corrigé : l'icône du bouton disparaissait après la première ouverture de l'éditeur

version 2.5 - 18/12/2026 (regroupe 2.4a.1, 2.4a.2, 2.4a.3)
    corrigé : l'enregistrement ou la suppression du GPS effaçait des balises EXIF du fichier
    (objectif : LensModel, LensSpecification, LensSerialNumber ; numéro de série du boîtier...),
    inconnues de la bibliothèque PEL qui réécrivait tout le bloc EXIF. Le GPS est désormais écrit
    octet par octet en PHP pur : seul le répertoire GPS change, le reste de l'EXIF (MakerNotes,
    vignette...) est recopié tel quel ; écriture dans un fichier temporaire puis renommage
    corrigé : l'enregistrement de la description effaçait les autres ressources Photoshop du
    bloc IPTC (résolution, vignette Photoshop, condensé IPTC) et plaçait ce bloc avant l'en-tête
    JFIF ; seule la ressource IPTC est désormais remplacée, à sa place, condensé recalculé,
    image vérifiée identique, écriture par fichier temporaire
    supprimé : bibliothèque PEL (lib/pel)
    sécurité (audit selon les règles piwigo-skills) :
    - jeton anti-CSRF (pwg_token) exigé par les web services qui écrivent (geotag.saveGPS,
      geotag.removeGPS, geotag.addPlace) et par les actions des onglets admin Lieux personnels et
      Gestion des droits ; ces web services n'acceptent plus que le POST (l'option array('POST')
      était ignorée par Piwigo, remplacée par 'post_only')
    - geotag.getGPS lisait les coordonnées de n'importe quelle photo pour n'importe quel visiteur :
      réservé à qui peut éditer la photo (réponse 404 sinon, comme une photo absente)
    - geotag.getPlaces et geotag.addPlace réservés aux administrateurs et au groupe GeoTag ;
      ajout refusé si les lieux personnels sont désactivés
    - droits d'édition : la photo doit être visible par l'utilisateur (albums interdits, niveau de
      confidentialité, get_sql_condition_FandF) ; en mode sélectif, seuls ses albums visibles comptent
    - XSS : résultats de recherche Nominatim, nom de fichier et adresse de l'image dans l'éditeur,
      nom d'album dans l'onglet Gestion des droits, désormais échappés
    - image_id validé comme entier ; index.php de redirection dans chaque dossier ;
      check_status(ACCESS_ADMINISTRATOR) en tête de admin.php ; déclaration en double de
      geotag.removeGPS supprimée
    corrigé : la désinstallation laissait la configuration des droits (geotag_rights_config)
    corrigé : l'import des lieux depuis piwigo-openstreetmap cherchait toujours la table
    "piwigo_osm_places" ; il utilise maintenant le préfixe de tables de l'installation
    corrigé : geo_tag.js et manage_places.js chargés avec un numéro de version (date du fichier),
    pour que le navigateur ne garde pas l'ancienne version après une mise à jour
    corrigé : traduction allemande de l'aide Google Lens jamais affichée (guillemets de la clé)

version 2.4a - 18/12/2026
    ajouté : traduction italienne (contribution de Giovanni Fasano, PR #1) ; liste des lieux
    personnels plus compacte et plus haute (jusqu'à la moitié de la fenêtre) ; curseur en croix
    sur la carte de l'éditeur
    corrigé : bouton "Enregistrer" des onglets Fonds de carte et Lieux personnels : clé "Save" du
    cœur de Piwigo (traduite dans toutes ses langues) au lieu d'une clé propre au plugin

version 2.4 - 10/12/2026
    ajouté : onglet admin "Fonds de carte" pour choisir les fonds proposés (OpenFreeMap Liberty /
    Bright / Positron, OpenStreetMap, OpenStreetMap France, CARTO Voyager, OpenTopoMap, satellite
    Esri avec ou sans noms) et le fond par défaut ; sélecteur de fond sur la carte de l'éditeur et
    de l'admin Lieux personnels quand plusieurs fonds sont proposés, dernier choix mémorisé dans
    le navigateur ; MapLibre GL n'est plus chargé si aucun fond vectoriel n'est proposé

version 2.3 - 02/11/2026
    ajouté : géotagage des fichiers PDF et vidéos mp4/mov/webm (comme PNG/GIF : enregistrement en
    base de données), aperçu de la miniature (représentant) dans l'éditeur
    modifié : le géotagage des non-JPEG (PNG, GIF, PDF) ne nécessite plus que piwigo-openstreetmap
    soit actif (colonnes latitude/longitude du cœur de Piwigo)

version 2.2 - 07/10/2026
    ajouté : fond de carte vectoriel OpenFreeMap (MapLibre GL) afichant les noms de lieux en
    caractères laftins + locaux (ex. "Beijing / 北京"), dans l'éditeur et dans l'admin Lieux
    personnels ; repli automatique sur les tuiles OpenStreetMap raster si WebGL est indisponible
    ou si le style ne se charge pas

version 2.1 - 15/09/2026
    corrigé : conflit avec face_tag_editor quand les deux plugins chargent Trumbowyg sur la même
    page (le second chargement réinitialisait jQuery.trumbowyg et effaçait les traductions déjà
    chargées par le premier) ; ajout d'une garde de chargement unique de la librairie, symétrique
    dans les deux plugins (voir issue #2 de face_tag_editor)
    ajouté : support italien pour Trumbowyg (langue it.min.js)

version 2.0d - 03/08/2026
    ajouté case à cocher optionnelle "ne pas enregistrer dans les métadonnées" (purge IPTC),
    désactivée par défaut, activable via $conf['geo_tag_editor_write_comment'] = 'onoff'

version 2.0c - 02/08/2026
    corrigé : éditeur innaccessible avec les photos portrait
    ajouté outils alignement + undo redo
    css de l'éditeur en mode source

version 2.0b - 02/08/2026 (publié)
    patché bug trumbowyg ( perte du formatage)
    
version 2.0a - 02/08/2026
    ajouté plusieurs tailles polices + saisie libre

version 2.0 - 01/08/2026 (publié)
    réécriture de l'aide 
    + langage FR UK DE RU

version 1.9c - 01/08/2026
    ajouté Roboto et Raleway
    modification du css de l'éditeur , local et plein écran
    version auto pour PEM git

version 1.9 - 31/07/2026
    ajout d'un editeur wysiwig pour la description

version 1.8b - 27/06/2026
    bug sur coordonnées au format 37° 38′ 20″ N, 112° 10′ 12″ O

version 1.8a - 23/06/2026
    bug affichage photo dans la fenêtre popup

version 1.8 - 23/06/2026
    conformation au standard get_original_url

version 1.7a - 24/02/2026 (non diffusée)
    tests pour débugage
    version ne nécessitant pas Imagick
    
version 1.7 - 17/02/2026
    corrigé régression png
    si pwg_openstreetmap actif, enregistrement en base de données
    corrigé impossibilité supprimer description existante

version 1.6 - 13/02/2026
    corrigé traduction absente dans main.inc
    corrigé impossible saisir description sans les coordonnées
    
version 1.5 - 28/01/2026
    nouvelle fonctionnalité : champ de description

version 1.4 - 24/01/2026
    mémorisation du niveau de zoom entre deux tags photos
    commentaires sur console.log
    traduction : méthode lazy loading
    
version 1.3c - 24/01/2026  - diffusion pour test
    test mémorisation niveau de zoom
    commentaires sur console.log

version 1.3b - 09/01/2026
    ajouté langues de_DE ru_RU

version 1.3a - 08/01/2026
    ajouté gestion défaut langue UK
    nettoyage code 

version 1.3 - 06/01/2026
    corrigé : détection de geo tag pwg_osm seul (pas dans la photo)
    ajouté la gestion de lieux personnels , import des lieux personnels de pwg_osm
    ajouté dans l'éditeur l'utilisation des lieux personnels
    correction traduction

version 1.2 - 29/12/2025
	  ajouté Plugin URI

version 1.1d - 1ère publication
version 1.1C - 29/12/2025
    leaflet 1.9.4 isolée pour geo_tag_editor

version 1.1B - 28/12/2025 
    conflit leaflet Katryne - sépararation des instances

version 1.1A - 28/12/2025 
    mémorisation position du dernier enregistré
    mise à jour bdd lors de la suppression d'une localisation 
    chargement dynamique de Leaflet pour éviter conflits

version 1.1 
    effet de bord css sur liste des albums

version 1.0 - 26/12/2025
    Création du plugin
    Lecture et écriture des coordonnées GPS EXIF
    Interface avec OpenStreetMap (Leaflet.js)
    Recherche de lieux (Nominatim)
    Copier/coller de positions entre photos
    Utilisation de PHP Imagick ou External ImageMagick (sans exiftool)
    Utilisation de la bibliothèque PHP PEL
*/
//====================================================================



if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');

if (basename(dirname(__FILE__)) != 'geo_tag_editor')
{
  add_event_handler('init', 'geo_tag_editor_error');
  function geo_tag_editor_error()
  {
    global $page;
    $page['errors'][] = 'Désactiver le plugin et renommer le répertoire "geo_tag_editor"';
  }
  return;
}

// Plugin constants
define('GEOTAG_ID', basename(dirname(__FILE__)));                                     //  geo_tag_editor
define('GEOTAG_PATH', PHPWG_PLUGINS_PATH . GEOTAG_ID . '/');                          //  ./plugins/geo_tag_editor 
define('GEOTAG_ADMIN', get_root_url() . 'admin.php?page=plugin-' . GEOTAG_ID);        //  admin.php?page=plugin-geo_tag_editor


// Logs -------------------------------------- à activer pour débugage 

//error_reporting(E_ALL);
//ini_set('display_errors', 0);
//ini_set('log_errors', 1);
//ini_set('error_log', './plugins/geo_tag_editor/geo_tag_debug.log');


// Charger les classes
require_once(GEOTAG_PATH . 'lib/geotag_imagick_wrapper.php');
require_once(GEOTAG_PATH . 'lib/gps_metadata_reader.php');
require_once(GEOTAG_PATH . 'lib/gps_metadata_writer.php');
require_once(GEOTAG_PATH . 'lib/geotag_file_resolver.php');
require_once(GEOTAG_PATH . 'lib/rights_manager.php');
require_once(GEOTAG_PATH . 'lib/geotag_basemaps.php');
require_once(GEOTAG_PATH . 'img/icon_svg.php');




// ==================== VÉRIFICATION DES DROITS ====================
// Jeton anti-CSRF des web services qui écrivent (même jeton que les formulaires de Piwigo)
function geo_tag_check_ws_token($params)
{
  if (!isset($params['pwg_token']) || !is_string($params['pwg_token'])
      || !hash_equals(get_pwg_token(), $params['pwg_token'])) {
    return new PwgError(403, 'Invalid security token');
  }
  return null;
}

// Utilisateur autorisé à se servir de l'éditeur, indépendamment d'une photo précise
// (admin / webmaster, ou membre du groupe GeoTag)
function geo_tag_user_is_editor()
{
  global $user;

  if (is_admin() || is_webmaster()) {
    return true;
  }
  if (is_a_guest()) {
    return false;
  }

  $query = '
    SELECT COUNT(*) as count
    FROM '.USER_GROUP_TABLE.' ug
    JOIN '.GROUPS_TABLE.' g ON ug.group_id = g.id
    WHERE ug.user_id = '.intval($user['id']).'
    AND g.name = \'GeoTag\'';
  $row = pwg_db_fetch_assoc(pwg_query($query));
  return $row['count'] > 0;
}

function geo_tag_user_can_edit($image_id)
{
  global $user;
  
  if (is_admin() || is_webmaster()) {
    return true;
  }
  
  $query = '
    SELECT COUNT(*) as count
    FROM '.USER_GROUP_TABLE.' ug
    JOIN '.GROUPS_TABLE.' g ON ug.group_id = g.id
    WHERE ug.user_id = '.$user['id'].'
    AND g.name = \'GeoTag\'';
  
  $result = pwg_query($query);
  $row = pwg_db_fetch_assoc($result);
  
  if ($row['count'] == 0) {
    return false;
  }

  $image_id = intval($image_id);

  // La photo doit être visible par l'utilisateur (albums interdits, niveau de
  // confidentialité) : on ne géolocalise que ce qu'on peut voir. Seuls les albums
  // visibles comptent ensuite pour le mode sélectif.
  $query = '
    SELECT DISTINCT category_id
    FROM '.IMAGE_CATEGORY_TABLE.' ic
    JOIN '.IMAGES_TABLE.' i ON i.id = ic.image_id
    WHERE ic.image_id = '.$image_id.'
    '.get_sql_condition_FandF(
      array('forbidden_categories' => 'ic.category_id', 'visible_images' => 'i.id'),
      'AND'
    );
  $visible_categories = query2array($query, null, 'category_id');
  if (empty($visible_categories)) {
    return false;
  }

  $config = get_geotag_rights_config();

  if ($config['mode'] === 'all') {
    return true;
  }

  if ($config['mode'] === 'selective') {
    if (!isset($config['users'][$user['id']]) || empty($config['users'][$user['id']])) {
      return false;
    }

    $authorized_categories = $config['users'][$user['id']];

    $query = '
      SELECT category_id
      FROM '.IMAGE_CATEGORY_TABLE.'
      WHERE image_id = '.$image_id.'
        AND category_id IN ('.implode(',', array_map('intval', $visible_categories)).')';
    
    $result = pwg_query($query);
    $image_categories = array();
    
    while ($row = pwg_db_fetch_assoc($result)) {
      $image_categories[] = $row['category_id'];
    }
    
    foreach ($image_categories as $cat_id) {
      $query = '
        SELECT uppercats
        FROM '.CATEGORIES_TABLE.'
        WHERE id = '.$cat_id;
      
      $result = pwg_query($query);
      $row = pwg_db_fetch_assoc($result);
      
      if ($row) {
        $all_parents = explode(',', $row['uppercats']);
        
        foreach ($authorized_categories as $auth_cat) {
          if (in_array($auth_cat, $all_parents)) {
            return true;
          }
        }
      }
    }
    
    return false;
  }
  
  return false;
}

//===================== CHARGEMENT DES LANGUES , UK PAR DEFAUT ==================
// Charger d'abord l'anglais comme base
load_language('plugin.lang', GEOTAG_PATH, array('language' => 'en_UK', 'no_fallback' => true));
// Puis charger la langue de l'utilisateur (qui écrasera l'anglais si c'est du français)
load_language('plugin.lang', GEOTAG_PATH);
//=================================================================================


// ==================== CHARGER JQUERY ====================
add_event_handler('loc_begin_page_header', 'geo_tag_load_jquery');
function geo_tag_load_jquery()
{
  global $template;
  
  $template->append('head_elements', '
  <script type="text/javascript">
    if (typeof jQuery === "undefined") {
      document.write(\'<script type="text/javascript" src="' . get_root_url() . 'themes/default/js/jquery.min.js"><\/script>\');
    }
  </script>
  ');
}

// ==================== CHARGER LE CSS ====================
add_event_handler('loc_begin_page_header', 'geo_tag_load_css',);
function geo_tag_load_css()
{
  global $template, $page;
  
  // Charger seulement sur les pages photo
  if (!isset($page['image_id'])) {
    return;
  }
  
  $template->append('head_elements', '
  <link rel="stylesheet" href="' . GEOTAG_PATH . 'css/geo_tag_button.css?v=' . @filemtime(GEOTAG_PATH . 'css/geo_tag_button.css') . '">
  <link rel="stylesheet" href="' . GEOTAG_PATH . 'css/geo_tag_modal.css?v=' . @filemtime(GEOTAG_PATH . 'css/geo_tag_modal.css') . '">
  <link rel="stylesheet" href="' . GEOTAG_PATH . 'css/vendor/trumbowyg/trumbowyg.min.css">
  <link rel="stylesheet" href="' . GEOTAG_PATH . 'css/vendor/trumbowyg/trumbowyg.colors.min.css">
  <link rel="stylesheet" href="' . GEOTAG_PATH . 'css/vendor/fonts/roboto.css">
  <link rel="stylesheet" href="' . GEOTAG_PATH . 'css/vendor/fonts/raleway.css">
  ' . geotag_basemaps_map_css() . '
  ');
}

// ==================== CHARGER SCRIPT ====================
add_event_handler('loc_begin_page_tail', 'geo_tag_load_scripts');
function geo_tag_load_scripts()
{
  global $template, $page, $user;
  
  // Seulement si le bouton est sur la page (posé par geo_tag_add_button)
  if (empty($page['geotag_button'])) {
    return;
  }
  
  // Choisir la langue Trumbowyg (fr/de/ru/it disponibles localement, en par défaut sinon)
  $piwigo_lang = isset($user['language']) ? $user['language'] : 'en_UK';
  $trumbowyg_lang = 'en';
  if (strpos($piwigo_lang, 'fr') === 0) {
    $trumbowyg_lang = 'fr';
  } elseif (strpos($piwigo_lang, 'de') === 0) {
    $trumbowyg_lang = 'de';
  } elseif (strpos($piwigo_lang, 'ru') === 0) {
    $trumbowyg_lang = 'ru';
  } elseif (strpos($piwigo_lang, 'it') === 0) {
    $trumbowyg_lang = 'it';
  }
  // Chargeur de scripts du cœur, et pas « footer_elements » : le thème Macadamia (Piwigo 17) ne l'affiche pas.
  // Trumbowyg : identifiants communs avec face_tag_editor, chargé une seule fois si les deux plugins les
  // utilisent. Son script principal efface les traductions déjà chargées (issue #2 de face_tag_editor) :
  // la langue vient après.
  $scripts = array(
    'trumbowyg'            => array('jquery', 'js/vendor/trumbowyg/trumbowyg.min.js'),
    'trumbowyg.fontsize'   => array('trumbowyg', 'js/vendor/trumbowyg/plugins/trumbowyg.fontsize.min.js'),
    'trumbowyg.fontfamily' => array('trumbowyg', 'js/vendor/trumbowyg/plugins/trumbowyg.fontfamily.min.js'),
    'trumbowyg.colors'     => array('trumbowyg', 'js/vendor/trumbowyg/plugins/trumbowyg.colors.min.js'),
  );
  if ($trumbowyg_lang !== 'en') {
    $scripts['trumbowyg.lang'] = array('trumbowyg', 'js/vendor/trumbowyg/langs/' . $trumbowyg_lang . '.min.js');
  }

  // Leaflet, MapLibre GL si un fond vectoriel est actif, puis isolation : chacun exige le précédent
  $previous = '';
  foreach (geotag_basemaps_map_scripts() as $id => $file) {
    $scripts[$id] = array($previous, $file);
    $previous = $id;
  }
  $scripts['geotag.basemap'] = array($previous, 'js/geotag_basemap.js');
  $scripts['geotag.editor'] = array(implode(',', array_keys($scripts)), 'template/geo_tag.js');

  foreach ($scripts as $id => $script) {
    $template->func_combine_script(array(
      'id'      => $id,
      'load'    => 'footer',
      'require' => $script[0],
      'path'    => 'plugins/' . GEOTAG_ID . '/' . $script[1],
      'version' => @filemtime(GEOTAG_PATH . $script[1]),
    ));
  }

  $template->block_footer_script(array(), '
  window.GeoTagTrumbowygSvgPath = "' . GEOTAG_PATH . 'css/vendor/trumbowyg/icons.svg";
  window.GeoTagTrumbowygLang = "' . $trumbowyg_lang . '";
  ' . geotag_basemaps_js_config() . '
  ');
}

// ==================== AJOUTER LE BOUTON ====================
add_event_handler('loc_end_picture', 'geo_tag_add_button');

function geo_tag_add_button()
{
  global $template, $user, $page, $conf;
  
  if (!isset($page['image_id'])) {
    return;
  }
  
  $image_id = $page['image_id'];
  
  if (!geo_tag_user_can_edit($image_id)) {
    return;
  }
  
  $query = '
SELECT path, file, comment, representative_ext
FROM ' . IMAGES_TABLE . '
WHERE id = ' . intval($image_id);

  $result = pwg_query($query);
  $row = pwg_db_fetch_assoc($result);

  if (!$row) {
    return;
  }

  $image_path = geo_tag_resolve_path($row['path']);

  // Récupérer la description existante
  $description = isset($row['comment']) ? $row['comment'] : '';

  // Un attribut class="..." dans le HTML indique une page élaborée dépendant de CSS externe
  // (ex. collée depuis un logiciel tiers) : on passe alors la description en lecture seule
  // pour ne pas risquer de la dégrader avec l'éditeur.
  $description_is_readonly = (bool) preg_match('/class\s*=\s*["\']/i', $description);

  // Fonctionnalité optionnelle : case "ne pas enregistrer dans les métadonnées" (purge du tag
  // IPTC Caption-Abstract sans toucher à la description en BDD). Désactivée par défaut, à
  // activer explicitement via $conf['geo_tag_editor_write_comment'] = 'onoff' (config.inc.php).
  $erase_metadata_enabled = isset($conf['geo_tag_editor_write_comment']) && $conf['geo_tag_editor_write_comment'] === 'onoff';
  
  $ext = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));
  $is_jpeg = in_array($ext, array('jpg', 'jpeg'));

  if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'mp4', 'mov', 'webm'))) {
    return;
  }

  // Pour les non-JPEG : géotagage BDD uniquement (colonnes latitude/longitude de piwigo_images,
  // issues du cœur de Piwigo : aucune dépendance à piwigo_openstreetmap)

  $reader = new GPSMetadataReader();
  $gps_data = $is_jpeg ? $reader->readGPS($image_path) : array();
  
  $has_gps = !empty($gps_data['latitude']) && !empty($gps_data['longitude']);
  $gps_source = 'exif'; // Source par défaut
  
  // Si pas de GPS dans EXIF, chercher dans la BDD (données de piwigo_openstreetmap)
  if (!$has_gps) {
    $query_bdd = 'SELECT latitude, longitude FROM '.IMAGES_TABLE.' 
                  WHERE id = '.$image_id.' 
                  AND latitude IS NOT NULL 
                  AND longitude IS NOT NULL';
    $result_bdd = pwg_query($query_bdd);
    
    if ($row_bdd = pwg_db_fetch_assoc($result_bdd)) {
      $gps_data['latitude'] = $row_bdd['latitude'];
      $gps_data['longitude'] = $row_bdd['longitude'];
      $has_gps = true;
      $gps_source = 'database'; // Indicateur que les données viennent de la BDD
    }
  }
  
  // Compatibilité pdp : laisser le plugin de protection réécrire l'URL si actif
  include_once(PHPWG_ROOT_PATH . 'include/derivative.inc.php');
  $src_image = new SrcImage(array(
    'id'   => $image_id,
    'path' => $row['path'],
    'file' => $row['file'],
    'representative_ext' => $row['representative_ext'],
  ));
  if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif'))) {
    // PDF, vidéos : ne s'affichent pas dans <img>. On utilise la miniature (représentant) si
    // elle existe, sinon chaîne vide (le JS affiche alors un cadre sans image)
    $image_src_url = !empty($row['representative_ext'])
      ? DerivativeImage::url(IMG_LARGE, $src_image)
      : '';
  } else {
    $image_src_url = trigger_change('get_original_url', get_root_url() . $row['path'], $src_image);
  }

  $button_data = array(
    'image_id' => $image_id,
    'image_src' => $image_src_url,
    'image_file' => $row['file'],
    'has_gps' => $has_gps,
    'latitude' => $has_gps ? $gps_data['latitude'] : null,
    'longitude' => $has_gps ? $gps_data['longitude'] : null,
    'altitude' => isset($gps_data['altitude']) ? $gps_data['altitude'] : null,
    'gps_source' => $gps_source,
    'is_jpeg' => $is_jpeg,
    'description' => $description,
    'description_is_readonly' => $description_is_readonly,
    'erase_metadata_enabled' => $erase_metadata_enabled,
    'save_url' => get_root_url() . 'ws.php?format=json&method=geotag.saveGPS',
    'pwg_token' => get_pwg_token()
  );
  
  $button_data_json = htmlspecialchars(json_encode($button_data), ENT_QUOTES, 'UTF-8');
  
  $geo_text = l10n('Geo Taguer');
  $geo_title = l10n('Géolocaliser la photo');
  
  $button_html = '
    <a href="#" 
       id="geotag-open-editor"
       data-geotag="' . $button_data_json . '"
       class="pwg-state-default pwg-button" 
       title="' . $geo_title . '" 
       rel="nofollow">
      <span class="geotag-icon">' . get_geo_tag_icon_svg() . '</span>
      <span class="pwg-button-text">' . $geo_text . '</span>
    </a>';

  if (isset($user['theme']) && ($user['theme'] == 'bootstrapdefault' || $user['theme'] == 'bootstrap_darkroom')) {
    $button_html = '
      <a href="#" 
         id="geotag-open-editor"
         data-geotag="' . $button_data_json . '"
         class="btn btn-primary" 
         title="' . $geo_title . '" 
         rel="nofollow">
        ' . get_geo_tag_icon_svg() . ' ' . $geo_text . '
      </a>';
  }
  
  $template->add_picture_button($button_html);
  $page['geotag_button'] = true;
}

// ==================== WEB SERVICES ====================
add_event_handler('ws_add_methods', 'geo_tag_add_ws_methods');

function geo_tag_add_ws_methods($arr)
{
  $service = &$arr[0];
  
  $service->addMethod(
    'geotag.saveGPS',
    'geotag_ws_save_gps',
    array(
      'image_id' => array('default' => null),
      'latitude' => array('default' => null),
      'longitude' => array('default' => null),
      'altitude' => array('default' => null),
      'description' => array('default' => null),
      'erase_metadata' => array('default' => null),
      'pwg_token' => array('default' => null),
    ),
    'Save GPS coordinates and description to image metadata',
    null,
    array('post_only' => true)
  );
  
  $service->addMethod(
    'geotag.getGPS',
    'geotag_ws_get_gps',
    array(
      'image_id' => array('default' => null),
    ),
    'Get GPS coordinates from image metadata'
  );
  
  $service->addMethod(
    'geotag.removeGPS',
    'geotag_ws_remove_gps',
    array(
      'image_id' => array('default' => null),
      'pwg_token' => array('default' => null),
    ),
    'Remove GPS coordinates from image metadata',
    null,
    array('post_only' => true)
  );
  // Lieux personnels
  $service->addMethod(
    'geotag.checkPlacesEnabled',
    'geotag_ws_check_places_enabled',
    array(),
    'Check if personal places are enabled'
  );
  
  $service->addMethod(
    'geotag.getPlaces',
    'geotag_ws_get_places',
    array(),
    'Get all personal places'
  );
  
  $service->addMethod(
    'geotag.addPlace',
    'geotag_ws_add_place',
    array(
      'name' => array('default' => null),
      'latitude' => array('default' => null),
      'longitude' => array('default' => null),
      'pwg_token' => array('default' => null),
    ),
    'Add a new personal place',
    null,
    array('post_only' => true)
  );
}



// ==================== FONCTION WEB SERVICE: SAUVEGARDER GPS ====================
function geotag_ws_save_gps($params, &$service)
{
  global $conf;

  $token_error = geo_tag_check_ws_token($params);
  if ($token_error !== null) {
    return $token_error;
  }

  if (empty($params['image_id']) || !ctype_digit((string)$params['image_id'])) {
    return new PwgError(WS_ERR_INVALID_PARAM, 'Missing image_id');
  }

  if (!geo_tag_user_can_edit($params['image_id'])) {
    return new PwgError(403, 'Access denied');
  }

  // Récupérer les coordonnées GPS (peuvent être absentes)
  $has_gps = !empty($params['latitude']) && !empty($params['longitude']);
  $latitude = $has_gps ? floatval($params['latitude']) : null;
  $longitude = $has_gps ? floatval($params['longitude']) : null;
  $altitude = !empty($params['altitude']) ? floatval($params['altitude']) : null;

  // Récupérer la description (peut être vide ou null)
  // Note: Piwigo applique addslashes() à tous les $_REQUEST dans common.inc.php
  // Il faut donc utiliser stripslashes() pour récupérer la valeur originale
  $description = isset($params['description']) ? stripslashes(trim($params['description'])) : null;
  if ($description === '') {
    $description = null;
  }

  // Il faut au moins des coordonnées GPS, une description, ou un effacement explicite de description
  $description_sent = isset($params['description']);
  if (!$has_gps && $description === null && !$description_sent) {
    return new PwgError(WS_ERR_INVALID_PARAM, 'Missing GPS coordinates or description');
  }

  // Valider les coordonnées GPS si présentes
  if ($has_gps) {
    if ($latitude < -90 || $latitude > 90) {
      return new PwgError(WS_ERR_INVALID_PARAM, 'Invalid latitude');
    }

    if ($longitude < -180 || $longitude > 180) {
      return new PwgError(WS_ERR_INVALID_PARAM, 'Invalid longitude');
    }
  }

  $query = '
SELECT path
FROM ' . IMAGES_TABLE . '
WHERE id = ' . intval($params['image_id']);

  $result = pwg_query($query);
  $row = pwg_db_fetch_assoc($result);

  if (!$row) {
    return new PwgError(404, 'Image not found');
  }

  $image_path = geo_tag_resolve_path($row['path']);

  if (!file_exists($image_path)) {
    return new PwgError(404, 'Image file not found');
  }

  $ext = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));
  $is_jpeg = in_array($ext, array('jpg', 'jpeg'));

  // ---- Non-JPEG : écriture en BDD uniquement (pas d'EXIF) ----
  if (!$is_jpeg) {
    $updates = array();
    if ($has_gps) {
      $updates[] = 'latitude = ' . $latitude;
      $updates[] = 'longitude = ' . $longitude;
    }
    if ($description !== null) {
      $updates[] = "comment = '" . pwg_db_real_escape_string($description) . "'";
    } elseif (isset($params['description'])) {
      $updates[] = 'comment = NULL';
    }
    if (!empty($updates)) {
      $query = 'UPDATE ' . IMAGES_TABLE . ' SET ' . implode(', ', $updates)
             . ' WHERE id = ' . intval($params['image_id']);
      pwg_query($query);
    }
    if (function_exists('invalidate_user_cache')) {
      invalidate_user_cache();
    }
    return array(
      'stat' => 'ok',
      'message' => 'Data saved in database only (non-JPEG)',
      'latitude' => $latitude,
      'longitude' => $longitude,
      'altitude' => $altitude,
      'description' => $description
    );
  }

  // ---- JPEG : écriture EXIF + IPTC + sync BDD (comportement existant) ----
  $writer = new GPSMetadataWriter();

  // Écrire les coordonnées GPS (EXIF) seulement si présentes
  if ($has_gps) {
    $gps_result = $writer->writeGPS($image_path, $latitude, $longitude, $altitude);

    if (!$gps_result['success']) {
      return new PwgError(500, 'Failed to write GPS: ' . $gps_result['error']);
    }
  }

  // Valeur de comment à réaffirmer en BDD après sync_metadata() :
  // - description envoyée dans la requête -> c'est la nouvelle valeur (peut être null pour effacer)
  // - description non envoyée -> on garde la valeur actuelle en BDD, quelle qu'elle soit
  //   (sync_metadata() ne doit jamais écraser comment avec l'IPTC du fichier, voir plus bas)
  if ($description_sent) {
    $comment_to_keep = $description;
  } else {
    $query = 'SELECT comment FROM ' . IMAGES_TABLE . ' WHERE id = ' . intval($params['image_id']);
    $result = pwg_query($query);
    $row_comment = pwg_db_fetch_assoc($result);
    $comment_to_keep = $row_comment['comment'];
  }

  // Fonctionnalité optionnelle "ne pas enregistrer dans les métadonnées" : purge du tag IPTC
  // Caption-Abstract (2#120) quelle que soit la description envoyée (ou son absence, ex. mode
  // lecture seule), sans jamais toucher à 'comment' en BDD (voir $comment_to_keep ci-dessus).
  // Revalidation du flag de config côté serveur : ne jamais faire confiance au seul flag client.
  $erase_metadata_enabled = isset($conf['geo_tag_editor_write_comment']) && $conf['geo_tag_editor_write_comment'] === 'onoff';
  $erase_metadata = $erase_metadata_enabled && !empty($params['erase_metadata']) && filter_var($params['erase_metadata'], FILTER_VALIDATE_BOOLEAN);

  if ($erase_metadata) {
    $desc_result = $writer->writeDescription($image_path, null);

    if (!$desc_result['success']) {
      error_log('geo_tag_editor: Warning - Failed to erase IPTC description: ' . $desc_result['error']);
    }
  } elseif ($description_sent) {
    // Écrire la description IPTC (Caption-Abstract 2#120) seulement si une description a été
    // explicitement envoyée dans cette requête. Sinon on ne touche pas au tag IPTC existant.
    $iptc_description = ($description !== null) ? geo_tag_html_to_plain_text($description) : null;
    $desc_result = $writer->writeDescription($image_path, $iptc_description);

    if (!$desc_result['success']) {
      error_log('geo_tag_editor: Warning - Failed to write description: ' . $desc_result['error']);
    }
  }

  // Synchroniser les métadonnées Piwigo (GPS lat/long, dimensions, etc. depuis EXIF/IPTC)
  geo_tag_sync_metadata($params['image_id']);

  // sync_metadata() relit l'IPTC du fichier et écrase 'comment' en BDD avec du texte brut.
  // On réaffirme systématiquement la valeur voulue (HTML riche compris) juste après.
  $comment_sql = ($comment_to_keep === null)
    ? 'NULL'
    : "'" . pwg_db_real_escape_string($comment_to_keep) . "'";
  $query = 'UPDATE ' . IMAGES_TABLE . ' SET comment = ' . $comment_sql . ' WHERE id = ' . intval($params['image_id']);
  pwg_query($query);

  return array(
    'stat' => 'ok',
    'message' => 'Data saved successfully',
    'latitude' => $latitude,
    'longitude' => $longitude,
    'altitude' => $altitude,
    'description' => $description
  );
}

// ==================== FONCTION WEB SERVICE: RÉCUPÉRER GPS ====================
function geotag_ws_get_gps($params, &$service)
{
  if (empty($params['image_id']) || !ctype_digit((string)$params['image_id'])) {
    return new PwgError(WS_ERR_INVALID_PARAM, 'Missing image_id');
  }

  // Lecture réservée à qui peut éditer cette photo : sinon n'importe quel visiteur
  // lirait les coordonnées d'une photo privée (même réponse que pour une photo absente).
  if (!geo_tag_user_can_edit($params['image_id'])) {
    return new PwgError(404, 'Image not found');
  }

  $query = '
SELECT path
FROM ' . IMAGES_TABLE . '
WHERE id = ' . intval($params['image_id']);
  
  $result = pwg_query($query);
  $row = pwg_db_fetch_assoc($result);
  
  if (!$row) {
    return new PwgError(404, 'Image not found');
  }
  
  $image_path = geo_tag_resolve_path($row['path']);
  
  if (!file_exists($image_path)) {
    return new PwgError(404, 'Image file not found');
  }
  
  $reader = new GPSMetadataReader();
  $gps_data = $reader->readGPS($image_path);
  
  return array(
    'image_id' => $params['image_id'],
    'has_gps' => !empty($gps_data['latitude']) && !empty($gps_data['longitude']),
    'latitude' => isset($gps_data['latitude']) ? $gps_data['latitude'] : null,
    'longitude' => isset($gps_data['longitude']) ? $gps_data['longitude'] : null,
    'altitude' => isset($gps_data['altitude']) ? $gps_data['altitude'] : null
  );
}

// ==================== FONCTION WEB SERVICE: SUPPRIMER GPS ====================
function geotag_ws_remove_gps($params, &$service)
{
  $token_error = geo_tag_check_ws_token($params);
  if ($token_error !== null) {
    return $token_error;
  }

  if (empty($params['image_id']) || !ctype_digit((string)$params['image_id'])) {
    return new PwgError(WS_ERR_INVALID_PARAM, 'Missing image_id');
  }
  
  if (!geo_tag_user_can_edit($params['image_id'])) {
    return new PwgError(403, 'Access denied');
  }
  
  $query = '
SELECT path
FROM ' . IMAGES_TABLE . '
WHERE id = ' . intval($params['image_id']);
  
  $result = pwg_query($query);
  $row = pwg_db_fetch_assoc($result);
  
  if (!$row) {
    return new PwgError(404, 'Image not found');
  }
  
  $image_path = geo_tag_resolve_path($row['path']);

  if (!file_exists($image_path)) {
    return new PwgError(404, 'Image file not found');
  }

  $ext = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));
  $is_jpeg = in_array($ext, array('jpg', 'jpeg'));

  // Pour les JPEG : supprimer les données EXIF GPS
  if ($is_jpeg) {
    $writer = new GPSMetadataWriter();
    $result = $writer->removeGPS($image_path);

    if (!$result['success']) {
      return new PwgError(500, 'Failed to remove GPS: ' . $result['error']);
    }
  }

  // Mettre à jour la base de données (pour tous les formats)
  $query = '
UPDATE ' . IMAGES_TABLE . '
SET latitude = NULL, longitude = NULL
WHERE id = ' . intval($params['image_id']);

  pwg_query($query);

  // geotag_ws_remove_gps() ne touche jamais à la description : on réaffirme la valeur
  // actuelle de comment après sync_metadata() pour le même motif que geotag_ws_save_gps().
  if ($is_jpeg) {
    $query = 'SELECT comment FROM ' . IMAGES_TABLE . ' WHERE id = ' . intval($params['image_id']);
    $result = pwg_query($query);
    $row_comment = pwg_db_fetch_assoc($result);
    $comment_to_keep = $row_comment['comment'];
  }

  geo_tag_sync_metadata($params['image_id']);

  if ($is_jpeg) {
    $comment_sql = ($comment_to_keep === null)
      ? 'NULL'
      : "'" . pwg_db_real_escape_string($comment_to_keep) . "'";
    $query = 'UPDATE ' . IMAGES_TABLE . ' SET comment = ' . $comment_sql . ' WHERE id = ' . intval($params['image_id']);
    pwg_query($query);
  }

  return array(
    'stat' => 'ok',
    'message' => 'GPS coordinates removed successfully'
  );
}

// ==================== FONCTION WEB SERVICE: VÉRIFIER SI LIEUX ACTIVÉS ====================
function geotag_ws_check_places_enabled($params, &$service)
{
  include_once(GEOTAG_PATH . 'lib/geotag_places_manager.php');
  $places_manager = new GeoTagEditorPlaces();
  
  return array('enabled' => $places_manager->is_enabled());
}

// ==================== FONCTION WEB SERVICE: RÉCUPÉRER LES LIEUX ====================
function geotag_ws_get_places($params, &$service)
{
  // Lieux personnels : réservés aux utilisateurs de l'éditeur
  if (!geo_tag_user_is_editor()) {
    return new PwgError(403, 'Access denied');
  }

  include_once(GEOTAG_PATH . 'lib/geotag_places_manager.php');
  $places_manager = new GeoTagEditorPlaces();
  
  $places = $places_manager->get_all_places();
  
  return array(
    'success' => true,
    'places' => $places
  );
}

// ==================== FONCTION WEB SERVICE: AJOUTER UN LIEU ====================
function geotag_ws_add_place($params, &$service)
{
  $token_error = geo_tag_check_ws_token($params);
  if ($token_error !== null) {
    return $token_error;
  }

  if (!geo_tag_user_is_editor()) {
    return new PwgError(403, 'Access denied');
  }

  if (empty($params['name'])) {
    return new PwgError(WS_ERR_INVALID_PARAM, 'Missing name');
  }
  
  if (empty($params['latitude']) || empty($params['longitude'])) {
    return new PwgError(WS_ERR_INVALID_PARAM, 'Missing coordinates');
  }
  
  include_once(GEOTAG_PATH . 'lib/geotag_places_manager.php');
  $places_manager = new GeoTagEditorPlaces();

  if (!$places_manager->is_enabled()) {
    return new PwgError(403, 'Personal places are disabled');
  }

  $name = $params['name'];
  $latitude = floatval($params['latitude']);
  $longitude = floatval($params['longitude']);
  
  $id = $places_manager->add_place($name, $latitude, $longitude);
  
  return array(
    'success' => true,
    'id' => $id
  );
}


// ==================== SYNCHRONISATION DES METADONNEES ====================
function geo_tag_sync_metadata($image_id)
{
  if (!function_exists('sync_metadata')) {
    include_once(PHPWG_ROOT_PATH . 'admin/include/functions_metadata.php');
  }
  
  if (!function_exists('tag_id_from_tag_name')) {
    include_once(PHPWG_ROOT_PATH . 'admin/include/functions.php');
  }
  
  sync_metadata(array($image_id));
  invalidate_user_cache();
  
  return true;
}

// ==================== DÉRIVATION TEXTE BRUT POUR IPTC ====================
// L'IPTC (tag 2#120, Caption-Abstract) ne supporte pas le HTML. On en dérive une version
// texte brut pour le fichier, sans jamais relire ce texte brut pour reconstituer le HTML
// riche stocké en BDD (round-trip à sens unique, voir handoff).
function geo_tag_html_to_plain_text($html)
{
  $text = preg_replace('/<br\s*\/?>/i', "\n", $html);
  $text = preg_replace('/<\/p>/i', "\n", $text);
  $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
  $text = trim($text);
  return ($text === '') ? null : $text;
}

// ==================== RÉSOLUTION DES CHEMINS ====================
function geo_tag_resolve_path($relative_path)
{
  $resolver = new GeoTagFileResolver();
  return $resolver->resolve($relative_path);
}

// ==================== TRADUCTIONS - Méthode Lazy loading ====================
add_event_handler('ws_add_methods', 'geotag_add_ws_methods');

function geotag_add_ws_methods($arr)
{
  $service = &$arr[0];
  
  $service->addMethod(
    'geotag.getTranslations',
    'geotag_ws_get_translations',
    array(),
    'Get translations for geotag editor'
  );
}

function geotag_ws_get_translations($params, &$service)
{


  $translations = array(
    'Éditeur de géolocalisation' => l10n('Éditeur de géolocalisation'),
    'Image' => l10n('Image'),
    'Instructions :' => l10n('Instructions :'),
    'Cliquez sur la carte pour placer le marqueur de position. Vous pouvez aussi déplacer le marqueur ou utiliser la recherche.' => l10n('Cliquez sur la carte pour placer le marqueur de position. Vous pouvez aussi déplacer le marqueur ou utiliser la recherche.'),
    'Position GPS' => l10n('Position GPS'),
    'Aucune position GPS' => l10n('Aucune position GPS'),
    'Latitude' => l10n('Latitude'),
    'Longitude' => l10n('Longitude'),
    'Altitude' => l10n('Altitude'),
    'Rechercher un lieu' => l10n('Rechercher un lieu'),
    'Rechercher...' => l10n('Rechercher...'),
    'Copier la position' => l10n('Copier la position'),
    'Coller la position' => l10n('Coller la position'),
    'Saisir/Coller coordonnées' => l10n('Saisir/Coller coordonnées'),
    'Appliquer' => l10n('Appliquer'),
    'Copier coordonnées' => l10n('Copier coordonnées'),
    'Google Lens' => l10n('Google Lens'),
    'Réinitialiser' => l10n('Réinitialiser'),
    'Supprimer GPS' => l10n('Supprimer GPS'),
    'Supprimer les coordonnées GPS' => l10n('Supprimer les coordonnées GPS'),
    'Annuler' => l10n('Annuler'),
    'Enregistrer ' => l10n('Enregistrer '),
    'Position copiée !' => l10n('Position copiée !'),
    'Aucune position à coller' => l10n('Aucune position à coller'),
    'Position collée !' => l10n('Position collée !'),
    'Coordonnées GPS enregistrées avec succès !' => l10n('Coordonnées GPS enregistrées avec succès !'),
    'Données enregistrées avec succès !' => l10n('Données enregistrées avec succès !'),
    'Coordonnées GPS supprimées !' => l10n('Coordonnées GPS supprimées !'),
    'Coordonnées copiées !' => l10n('Coordonnées copiées !'),
    'Coordonnées appliquées !' => l10n('Coordonnées appliquées !'),
    'Position réinitialisée !' => l10n('Position réinitialisée !'),
    'Voulez-vous vraiment supprimer les coordonnées GPS ?' => l10n('Voulez-vous vraiment supprimer les coordonnées GPS ?'),
    'Geo Taguer' => l10n('Geo Taguer'),
    'Veuillez placer un marqueur sur la carte' => l10n('Veuillez placer un marqueur sur la carte'),
    'Veuillez placer un marqueur sur la carte ou saisir une description' => l10n('Veuillez placer un marqueur sur la carte ou saisir une description'),
    'Recherche...' => l10n('Recherche...'),
    'Aucun résultat trouvé' => l10n('Aucun résultat trouvé'),
    'm' => l10n('m'),
    'Enregistrement...' => l10n('Enregistrement...'),
    'Suppression...' => l10n('Suppression...'),
    'Veuillez entrer un lieu à rechercher' => l10n('Veuillez entrer un lieu à rechercher'),
    'Veuillez entrer des coordonnées' => l10n('Veuillez entrer des coordonnées'),
    'Format invalide. Utilisez: latitude, longitude. Exemple: 45.433214, 12.339914' => l10n('Format invalide. Utilisez: latitude, longitude. Exemple: 45.433214, 12.339914'),
    'Coordonnées invalides. Vérifiez les valeurs.' => l10n('Coordonnées invalides. Vérifiez les valeurs.'),
    'Latitude invalide. Doit être entre -90 et 90.' => l10n('Latitude invalide. Doit être entre -90 et 90.'),
    'Longitude invalide. Doit être entre -180 et 180.' => l10n('Longitude invalide. Doit être entre -180 et 180.'),
    'Aucune position originale à restaurer' => l10n('Aucune position originale à restaurer'),
    'Erreur de copie. Coordonnées: ' => l10n('Erreur de copie. Coordonnées: '),
    'Lieux personnels' => l10n('Lieux personnels'),
    'Rechercher un lieu...' => l10n('Rechercher un lieu...'),
    'Appliquer' => l10n('Appliquer'),
    'Ajouter' => l10n('Ajouter'),
    'Nom du lieu :' => l10n('Nom du lieu :'),
    'Lieu' => l10n('Lieu'),
    'ajouté avec succès' => l10n('ajouté avec succès'),
    'Position appliquée depuis' => l10n('Position appliquée depuis'),
    'Pour utiliser Google Lens :' => l10n('Pour utiliser Google Lens :'),
    '1. Faites un clic droit sur l\'image à gauche' => l10n('1. Faites un clic droit sur l\'image à gauche'),
    '2. Sélectionnez "Rechercher une image avec Google Lens"' => l10n('2. Sélectionnez "Rechercher une image avec Google Lens"'),
    'OU' => l10n('OU'),
    'Cliquez sur OK pour télécharger l\'image et ouvrir Google Lens' => l10n('Cliquez sur OK pour télécharger l\'image et ouvrir Google Lens'),
    'Description' => l10n('Description'),
    'Description de l\'image...' => l10n('Description de l\'image...'),
    'Cliquez sur Enregistrer pour les écrire dans les métadonnées EXIF.' => l10n('Cliquez sur Enregistrer pour les écrire dans les métadonnées EXIF.'),
    'Coordonnées trouvées en base de données mais pas dans la photo.' => l10n('Coordonnées trouvées en base de données mais pas dans la photo.'),
    'Lecture seule : mise en forme HTML complexe détectée, non modifiable ici.' => l10n('Lecture seule : mise en forme HTML complexe détectée, non modifiable ici.'),
    'Ne pas enregistrer dans les métadonnées' => l10n('Ne pas enregistrer dans les métadonnées')

  );
  
 return $translations;

}

?>