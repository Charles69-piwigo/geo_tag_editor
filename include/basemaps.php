<?php
/**
 * Page d'administration : choix des fonds de carte
 * Fichier : include/basemaps.php
 */

defined('GEOTAG_PATH') or die('Hacking attempt!');

include_once(GEOTAG_PATH . 'lib/geotag_basemaps.php');

global $template, $page;

$catalog = geotag_basemaps_catalog();

if (isset($_POST['save_basemaps'])) {
    check_pwg_token();

    $enabled = (isset($_POST['enabled']) && is_array($_POST['enabled'])) ? $_POST['enabled'] : array();
    $enabled = array_values(array_filter($enabled, function ($id) use ($catalog) {
        return is_string($id) && isset($catalog[$id]);
    }));
    $default = (isset($_POST['default']) && is_string($_POST['default']) && isset($catalog[$_POST['default']]))
        ? $_POST['default'] : null;

    if (empty($enabled) && $default === null) {
        $page['errors'][] = l10n('Sélectionnez au moins un fond de carte.');
    } else {
        $saved = geotag_basemaps_save_config(array('enabled' => $enabled, 'default' => $default));
        $page['infos'][] = l10n('Configuration enregistrée');
        if ($default !== null && !in_array($default, $enabled, true)) {
            $page['infos'][] = l10n('Le fond par défaut a été ajouté aux fonds proposés.');
        }
    }
}

$config = geotag_basemaps_get_config();

$basemaps = array();
foreach ($catalog as $id => $item) {
    $basemaps[] = array(
        'ID'      => $id,
        'LABEL'   => $item['label'],
        'DESC'    => $item['desc'],
        'VECTOR'  => !empty($item['vector']),
        'ENABLED' => in_array($id, $config['enabled'], true),
        'DEFAULT' => ($id === $config['default']),
    );
}

geotageditor_admin_tabsheet('basemaps');

$template->assign(array(
    'GEOTAG_BASEMAPS' => $basemaps,
    'GEOTAG_ADMIN'    => GEOTAG_ADMIN . '&tab=basemaps',
    'PWG_TOKEN'       => get_pwg_token(),
));

$template->set_filename('geo_tag_editor_basemaps', dirname(__FILE__) . '/../template/basemaps.tpl');
$template->assign_var_from_handle('ADMIN_CONTENT', 'geo_tag_editor_basemaps');
