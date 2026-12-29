<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
// +-----------------------------------------------------------------------+
// | Plugin geo_tag_editor - English language file                         |
// +-----------------------------------------------------------------------+

// ==================== MAIN INTERFACE ====================
$lang['Geo Taguer'] = 'Geolocate';
$lang['Géolocaliser la photo'] = 'Geolocate the photo';

// ==================== GEOLOCATION EDITOR ====================
$lang['Éditeur de géolocalisation'] = 'Geolocation Editor';
$lang['Image'] = 'Image';
$lang['Instructions :'] = 'Instructions:';
$lang['Cliquez sur la carte pour placer le marqueur de position. Vous pouvez aussi déplacer le marqueur ou utiliser la recherche.'] = 'Click on the map to place the position marker. You can also move the marker or use the search.';

// ==================== GPS POSITION ====================
$lang['Position GPS'] = 'GPS Position';
$lang['Aucune position GPS'] = 'No GPS position';
$lang['Latitude'] = 'Latitude';
$lang['Longitude'] = 'Longitude';
$lang['Altitude'] = 'Altitude';
$lang['m'] = 'm';

// ==================== SEARCH ====================
$lang['Rechercher un lieu'] = 'Search for a location';
$lang['Rechercher...'] = 'Search...';
$lang['Recherche...'] = 'Searching...';
$lang['Aucun résultat trouvé'] = 'No results found';
$lang['Veuillez entrer un lieu à rechercher'] = 'Please enter a location to search';

// ==================== ACTIONS ====================
$lang['Copier la position'] = 'Copy position';
$lang['Coller la position'] = 'Paste position';
$lang['Supprimer les coordonnées GPS'] = 'Remove GPS coordinates';
$lang['Annuler'] = 'Cancel';
$lang['Enregistrer '] = 'Save';
$lang['Enregistrement...'] = 'Saving...';
$lang['Suppression...'] = 'Deleting...';

// ==================== MESSAGES ====================
$lang['Position copiée !'] = 'Position copied!';
$lang['Aucune position à coller'] = 'No position to paste';
$lang['Position collée !'] = 'Position pasted!';
$lang['Coordonnées GPS enregistrées avec succès !'] = 'GPS coordinates saved successfully!';
$lang['Coordonnées GPS supprimées !'] = 'GPS coordinates removed!';
$lang['Voulez-vous vraiment supprimer les coordonnées GPS ?'] = 'Do you really want to remove the GPS coordinates?';
$lang['Veuillez placer un marqueur sur la carte'] = 'Please place a marker on the map';

// ==================== ADMINISTRATION - TABS ====================
$lang['Aide'] = 'Help';
$lang['Gestion des droits'] = 'Rights Management';

// ==================== ADMINISTRATION - RIGHTS MANAGEMENT ====================
$lang['Gestion des droits de géolocalisation'] = 'Geolocation Rights Management';
$lang['Mode de fonctionnement du groupe GeoTag'] = 'GeoTag Group Operating Mode';
$lang['Note'] = 'Note';
$lang['Les webmasters et administrateurs ont toujours un accès total, quel que soit le mode sélectionné.'] = 'Webmasters and administrators always have full access, regardless of the selected mode.';

// ==================== MODES ====================
$lang['Tous les albums'] = 'All albums';
$lang['Sélectif par utilisateur'] = 'Selective by user';
$lang['Les utilisateurs du groupe GeoTag peuvent géolocaliser dans tous les albums qu\'ils peuvent voir'] = 'GeoTag group users can geolocate in all albums they can see';
$lang['Configuration individuelle des albums autorisés pour chaque utilisateur'] = 'Individual configuration of authorized albums for each user';
$lang['Enregistrer le mode'] = 'Save mode';

// ==================== USER CONFIGURATION ====================
$lang['Configuration des utilisateurs du groupe GeoTag'] = 'GeoTag Group Users Configuration';
$lang['Aucun utilisateur dans le groupe GeoTag.'] = 'No users in GeoTag group.';
$lang['Gérer les groupes'] = 'Manage groups';
$lang['utilisateur(s) dans le groupe GeoTag. Sélectionnez jusqu\'à 5 albums par utilisateur (les sous-albums sont automatiquement inclus).'] = 'user(s) in GeoTag group. Select up to 5 albums per user (sub-albums are automatically included).';
$lang['Enregistrer les permissions'] = 'Save permissions';
$lang['Les configurations utilisateurs sont conservées même en mode "Tous les albums". Elles seront automatiquement réappliquées si vous revenez en mode "Sélectif".'] = 'User configurations are preserved even in "All albums" mode. They will be automatically reapplied if you return to "Selective" mode.';

// ==================== ALBUM SELECTION ====================
$lang['-- Sélectionner un album --'] = '-- Select an album --';
$lang['Tapez pour rechercher...'] = 'Type to search...';
$lang['Aucun résultat'] = 'No results';
$lang['Filtrer les albums...'] = 'Filter albums...';
$lang['+ Ajouter'] = '+ Add';
$lang['albums'] = 'albums';
$lang['Albums autorisés (sous-albums inclus) :'] = 'Authorized albums (sub-albums included):';
$lang['(+ sous-albums)'] = '(+ sub-albums)';
$lang['Veuillez sélectionner un album dans la liste'] = 'Please select an album from the list';
$lang['Maximum 5 albums par utilisateur'] = 'Maximum 5 albums per user';

// ==================== SAVE MESSAGES ====================
$lang['Configuration enregistrée avec succès'] = 'Configuration saved successfully';
$lang['Configuration enregistrée'] = 'Configuration saved';
$lang['Mode: Tous les albums'] = 'Mode: All albums';
$lang['Les configurations utilisateurs sont conservées et seront réappliquées si vous revenez en mode sélectif.'] = 'User configurations are preserved and will be reapplied if you return to selective mode.';
$lang['Erreur lors de la sauvegarde'] = 'Error saving';

// Personal places
$lang['Gestion des lieux personnels'] = 'Personal Places Management';
$lang['Activation'] = 'Activation';
$lang['Activer la liste des lieux personnels'] = 'Enable personal places list';
$lang['Permet de créer une liste de lieux fréquemment utilisés pour géolocaliser rapidement vos photos.'] = 'Create a list of frequently used places to quickly geolocate your photos.';
$lang['Import depuis piwigo_openstreetmap'] = 'Import from piwigo_openstreetmap';
$lang['Le plugin piwigo_openstreetmap est installé. Vous pouvez importer ses lieux.'] = 'The piwigo_openstreetmap plugin is installed. You can import its places.';
$lang['En cas de conflit (nom existant) :'] = 'In case of conflict (existing name):';
$lang['Ignorer (ne pas importer)'] = 'Skip (do not import)';
$lang['Écraser (remplacer coordonnées)'] = 'Overwrite (replace coordinates)';
$lang['Créer un doublon (ajouter suffixe)'] = 'Create duplicate (add suffix)';
$lang['Importer les lieux OSM'] = 'Import OSM places';
$lang['Liste des lieux'] = 'Places List';
$lang['Nom du lieu'] = 'Place name';
$lang['Ajouter'] = 'Add';
$lang['Chargement...'] = 'Loading...';
$lang['Aucun lieu enregistré'] = 'No saved places';
$lang['Carte de localisation'] = 'Location Map';
$lang['Cliquez sur un lieu de la liste pour le visualiser, ou cliquez sur la carte pour définir les coordonnées.'] = 'Click on a place in the list to view it, or click on the map to set coordinates.';
$lang['Lieux personnels'] = 'Personal Places';


$lang['Lieux personnels'] = 'Personal places';
$lang['Rechercher un lieu...'] = 'Search a place...';
$lang['Appliquer'] = 'Apply';
$lang['Ajouter'] = 'Add';
$lang['Nom du lieu :'] = 'Place name:';
$lang['Lieu'] = 'Place';
$lang['ajouté avec succès'] = 'added successfully';
$lang['Position appliquée depuis'] = 'Position applied from';

$lang['Coordonnées trouvées en base de données mais pas dans la photo.'] = 'Coordinates found in database but not in photo.';
$lang['Cliquez sur Enregistrer pour les écrire dans les métadonnées EXIF.'] = 'Click Save to write them in EXIF metadata.';
$lang['Format non-JPEG : les coordonnées seront enregistrées uniquement en base de données.'] = 'Non-JPEG format: coordinates will be saved in database only.';

// Geolocation editor - Messages
$lang['Saisir/Coller coordonnées'] = 'Enter/Paste coordinates';
$lang['Copier coordonnées'] = 'Copy coordinates';
$lang['Google Lens'] = 'Google Lens';
$lang['Réinitialiser'] = 'Reset';
$lang['Supprimer GPS'] = 'Remove GPS';
$lang['Coordonnées copiées !'] = 'Coordinates copied!';
$lang['Coordonnées appliquées !'] = 'Coordinates applied!';
$lang['Position réinitialisée !'] = 'Position reset!';
$lang['Veuillez entrer des coordonnées'] = 'Please enter coordinates';
$lang['Format invalide. Utilisez: latitude, longitude. Exemple: 45.433214, 12.339914'] = 'Invalid format. Use: latitude, longitude. Example: 45.433214, 12.339914';
$lang['Coordonnées invalides. Vérifiez les valeurs.'] = 'Invalid coordinates. Check values.';
$lang['Latitude invalide. Doit être entre -90 et 90.'] = 'Invalid latitude. Must be between -90 and 90.';
$lang['Longitude invalide. Doit être entre -180 et 180.'] = 'Invalid longitude. Must be between -180 and 180.';
$lang['Aucune position originale à restaurer'] = 'No original position to restore';
$lang['Erreur de copie. Coordonnées: '] = 'Copy error. Coordinates: ';
$lang['Erreur inconnue'] = 'Unknown error';
$lang['Erreur'] = 'Error';
$lang['Erreur de communication'] = 'Communication error';

$lang['Clic droit sur l\'image → "Rechercher une image avec Google Lens"'] = 'Right-click on the image → "Search image with Google Lens"';

// ==================== MESSAGES (decoupled GPS/Description save) ====================
$lang['Veuillez placer un marqueur sur la carte ou saisir une description'] = 'Please place a marker on the map or enter a description';
$lang['Données enregistrées avec succès !'] = 'Data saved successfully!';

// ==================== DESCRIPTION (IPTC Caption) ====================
$lang['Description'] = 'Description';
$lang['Description de l\'image...'] = 'Image description...';
$lang['Lecture seule : mise en forme HTML complexe détectée, non modifiable ici.'] = 'Read-only: complex HTML formatting detected, cannot be edited here.';
$lang['Ne pas enregistrer dans les métadonnées'] = 'Do not save to metadata';

// ==================== HELP PAGE ====================
$lang['Présentation'] = 'Overview';
$lang['Le plugin geo_tag_editor permet d\'éditer les métadonnées de géolocalisation GPS des photos directement depuis Piwigo.'] = 'The geo_tag_editor plugin lets you edit GPS geolocation metadata for photos directly from Piwigo.';
$lang['Fonctionnalités'] = 'Features';
$lang['Avec ce plugin vous pouvez :'] = 'With this plugin you can:';
$lang['Visualiser la photo avec sa position GPS actuelle'] = 'View the photo with its current GPS position';
$lang['Placer ou déplacer le marqueur GPS sur une carte interactive'] = 'Place or move the GPS marker on an interactive map';
$lang['Rechercher une localisation par nom (via Nominatim)'] = 'Search for a location by name (via Nominatim)';
$lang['Saisir des coordonnées GPS, ou coller des coordonnées copiées depuis Google Maps'] = 'Enter GPS coordinates, or paste coordinates copied from Google Maps';
$lang['Copier les coordonnées d\'une photo pour les coller dans Google Maps'] = 'Copy a photo\'s coordinates to paste them into Google Maps';
$lang['Copier une position d\'une photo et la coller sur une autre'] = 'Copy a position from one photo and paste it onto another';
$lang['Modifier, supprimer ou enregistrer les coordonnées GPS'] = 'Edit, remove or save GPS coordinates';
$lang['Rédiger une description enrichie de la photo'] = 'Write a rich-text description of the photo';
$lang['Identifier une localisation à l\'aide de Google Lens'] = 'Identify a location using Google Lens';
$lang['Deux méthodes sont proposées pour identifier un lieu à partir de la photo :'] = 'Two methods are available to identify a location from the photo:';
$lang['Clic droit sur l\'image → "Rechercher une image avec Google Lens" (fonctionne directement si l\'image est accessible depuis le navigateur)'] = 'Right-click on the image → "Search image with Google Lens" (works directly if the image is accessible from the browser)';
$lang['Ou téléchargement de l\'image, puis dépôt manuel de celle-ci dans Google Lens'] = 'Or download the image, then manually drop it into Google Lens';
$lang['Seuls les webmasters, les administrateurs et les utilisateurs appartenant au groupe GeoTag peuvent utiliser le plugin. Les webmasters et administrateurs ont toujours un accès total.'] = 'Only webmasters, administrators and users belonging to the GeoTag group can use the plugin. Webmasters and administrators always have full access.';
$lang['Pour les membres du groupe GeoTag, l\'onglet "Gestion des droits" propose deux modes :'] = 'For members of the GeoTag group, the "Rights Management" tab offers two modes:';
$lang[': les utilisateurs du groupe peuvent géolocaliser toutes les photos qu\'ils peuvent voir'] = ': group users can geolocate all photos they can see';
$lang[': les albums autorisés sont configurés individuellement pour chaque utilisateur (jusqu\'à 5 albums, sous-albums inclus)'] = ': authorized albums are configured individually for each user (up to 5 albums, sub-albums included)';
$lang['L\'onglet "Lieux personnels" permet, une fois l\'option activée, d\'établir une liste de lieux géolocalisés prêts à l\'emploi, disponible ensuite dans l\'éditeur de géo tag pour géolocaliser rapidement une photo.'] = 'Once enabled, the "Personal Places" tab lets you build a ready-to-use list of geolocated places, then available in the geotag editor to quickly geolocate a photo.';
$lang['Si le plugin piwigo_openstreetmap est installé, ses lieux personnels peuvent être importés dans cette liste.'] = 'If the piwigo_openstreetmap plugin is installed, its personal places can be imported into this list.';
$lang['Un éditeur de texte enrichi (Trumbowyg) permet de rédiger ou modifier la description de la photo directement depuis la fenêtre de géolocalisation : mise en forme (gras, italique, souligné, couleurs, polices), listes, liens, mode plein écran.'] = 'A rich-text editor (Trumbowyg) lets you write or edit the photo description directly from the geolocation window: formatting (bold, italic, underline, colors, fonts), lists, links, fullscreen mode.';
$lang['L\'enregistrement de la position GPS et celui de la description sont totalement indépendants : enregistrer l\'un ne modifie ni n\'efface l\'autre.'] = 'Saving the GPS position and saving the description are completely independent: saving one never changes or erases the other.';
$lang['Si une description existante contient une mise en forme HTML complexe, elle s\'affiche en lecture seule pour éviter de l\'altérer involontairement.'] = 'If an existing description contains complex HTML formatting, it is displayed read-only to avoid altering it unintentionally.';
$lang['L\'enregistrement de la description dans les métadonnées de la photo est automatique. Pour gérer cet enregistrement manuellement, ajoutez'] = 'Saving the description to the photo\'s metadata is automatic. To manage this manually, add';
$lang['dans Local File Editor.'] = 'to Local File Editor.';
$lang['Formats de métadonnées GPS'] = 'GPS Metadata Formats';
$lang['Les tags GPS sont enregistrés dans les métadonnées des photos aux formats standards :'] = 'GPS tags are saved in the photo\'s metadata using standard formats:';
$lang['GPSLatitude / GPSLongitude'] = 'GPSLatitude / GPSLongitude';
$lang['(coordonnées GPS principales)'] = '(main GPS coordinates)';
$lang['GPSLatitudeRef / GPSLongitudeRef'] = 'GPSLatitudeRef / GPSLongitudeRef';
$lang['(Nord/Sud, Est/Ouest)'] = '(North/South, East/West)';
$lang['Ces formats sont compatibles avec la plupart des logiciels de gestion de photos. Les tags GPS existants créés par d\'autres logiciels (Lightroom, digiKam, etc.) sont reconnus par geo_tag_editor.'] = 'These formats are compatible with most photo management software. Existing GPS tags created by other software (Lightroom, digiKam, etc.) are recognized by geo_tag_editor.';
$lang['Visualisation des résultats'] = 'Viewing Results';
$lang['Pour visualiser les résultats sur une carte, il faut installer et activer un plugin de géolocalisation compatible avec Piwigo, comme :'] = 'To view results on a map, you must install and activate a geolocation plugin compatible with Piwigo, such as:';
$lang['Permissions requises'] = 'Required Permissions';
$lang['Les fichiers photo doivent avoir des droits en écriture.'] = 'Photo files must have write permissions.';
$lang['Pour les NAS Synology, il faut donner les droits lecture et écriture au groupe'] = 'For Synology NAS devices, read and write permissions must be granted to the group';
$lang['sur les répertoires concernés :'] = 'on the relevant directories:';
$lang['Compatibilité des chemins'] = 'Path Compatibility';
$lang['L\'édition des tags GPS fonctionne sur les photos situées dans :'] = 'GPS tag editing works on photos located in:';
$lang['directement'] = 'directly';
$lang['via des liens symboliques'] = 'via symbolic links';
$lang['Carte interactive'] = 'Interactive Map';
$lang['La carte utilise :'] = 'The map uses:';
$lang['pour l\'interface de carte interactive'] = 'for the interactive map interface';
$lang['comme fond de carte'] = 'as base map';
$lang['pour la recherche de lieux'] = 'for location search';
$lang['Fichiers autres que JPEG'] = 'Files other than JPEG';
$lang['Outre les JPEG, le plugin permet de géolocaliser les fichiers PNG, GIF, PDF et les vidéos (mp4, mov, webm).'] = 'Besides JPEG, the plugin can geotag PNG, GIF and PDF files, as well as videos (mp4, mov, webm).';
$lang['Ces formats ne permettent pas l\'écriture dans les métadonnées du fichier : les coordonnées GPS et la description sont enregistrées uniquement dans la base de données de Piwigo. Le plugin piwigo-openstreetmap n\'est pas nécessaire pour cet enregistrement, mais un plugin de cartographie est utile pour afficher les résultats.'] = 'These formats do not allow writing into the file metadata: GPS coordinates and description are saved only in the Piwigo database. The piwigo-openstreetmap plugin is not required for this, but a mapping plugin is useful to display the results.';
$lang['Pour les PDF et les vidéos, l\'éditeur affiche la miniature (image représentative) du fichier. Sans image représentative, la zone d\'aperçu reste vide.'] = 'For PDFs and videos, the editor shows the file\'s thumbnail (representative image). Without a representative image, the preview area stays empty.';

// ==================== FONDS DE CARTE (v2.4) ====================
$lang['Fonds de carte'] = 'Basemaps';
$lang['Fonds de carte proposés dans l\'éditeur'] = 'Basemaps offered in the editor';
$lang['Cochez les fonds proposés dans l\'éditeur de géolocalisation et dans l\'onglet "Lieux personnels", puis choisissez le fond affiché par défaut. Si plusieurs fonds sont proposés, un sélecteur apparaît en haut à droite de la carte ; le dernier fond choisi par chaque utilisateur est mémorisé dans son navigateur.'] = 'Tick the basemaps offered in the geolocation editor and in the "Personal Places" tab, then choose the one displayed by default. If several basemaps are offered, a selector appears at the top right of the map; the last basemap chosen by each user is remembered in their browser.';
$lang['Proposé'] = 'Offered';
$lang['Par défaut'] = 'Default';
$lang['Fond de carte'] = 'Basemap';
$lang['Les fonds vectoriels nécessitent WebGL dans le navigateur ; à défaut, ils sont remplacés par la carte OpenStreetMap standard.'] = 'Vector basemaps require WebGL in the browser; otherwise they are replaced by the standard OpenStreetMap map.';
$lang['Sélectionnez au moins un fond de carte.'] = 'Select at least one basemap.';
$lang['Le fond par défaut a été ajouté aux fonds proposés.'] = 'The default basemap has been added to the offered basemaps.';
$lang['Vectoriel, noms en caractères latins + locaux'] = 'Vector, names in Latin + local script';
$lang['Vectoriel, couleurs vives'] = 'Vector, bright colours';
$lang['Vectoriel, gris clair épuré'] = 'Vector, clean light grey';
$lang['Carte OpenStreetMap standard'] = 'Standard OpenStreetMap map';
$lang['Style OSM France, noms en français si disponibles'] = 'OSM France style, French names where available';
$lang['Carte claire et lisible'] = 'Light, easy-to-read map';
$lang['Topographique (relief, courbes de niveau), zoom max 17'] = 'Topographic (relief, contour lines), max zoom 17';
$lang['Satellite (Esri)'] = 'Satellite (Esri)';
$lang['Imagerie satellite / aérienne'] = 'Satellite / aerial imagery';
$lang['Satellite + noms (Esri)'] = 'Satellite + labels (Esri)';
$lang['Imagerie satellite avec frontières et noms de lieux'] = 'Satellite imagery with borders and place names';
$lang['L\'onglet "Fonds de carte" permet de choisir les fonds proposés (OpenFreeMap, OpenStreetMap, CARTO, OpenTopoMap, satellite Esri) et celui affiché par défaut.'] = 'The "Basemaps" tab lets you choose the basemaps offered (OpenFreeMap, OpenStreetMap, CARTO, OpenTopoMap, Esri satellite) and the one displayed by default.';

?>