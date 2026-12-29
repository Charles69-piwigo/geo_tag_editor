<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
// +-----------------------------------------------------------------------+
// | Plugin geo_tag_editor - Deutsche Sprachdatei                          |
// +-----------------------------------------------------------------------+

// ==================== MAIN INTERFACE ====================
$lang['Geo Taguer'] = 'Geolokalisierung';
$lang['Géolocaliser la photo'] = 'Foto geolokalisieren';

// ==================== GEOLOCATION EDITOR ====================
$lang['Éditeur de géolocalisation'] = 'Geolokalisierungs-Editor';
$lang['Image'] = 'Bild';
$lang['Instructions :'] = 'Anleitung:';
$lang['Cliquez sur la carte pour placer le marqueur de position. Vous pouvez aussi déplacer le marqueur ou utiliser la recherche.'] = 'Klicken Sie auf die Karte, um die Positionsmarkierung zu setzen. Sie können die Markierung auch verschieben oder die Suche verwenden.';

// ==================== GPS POSITION ====================
$lang['Position GPS'] = 'GPS-Position';
$lang['Aucune position GPS'] = 'Keine GPS-Position';
$lang['Latitude'] = 'Breite';
$lang['Longitude'] = 'Länge';
$lang['Altitude'] = 'Höhe';
$lang['m'] = 'm';

// ==================== SEARCH ====================
$lang['Rechercher un lieu'] = 'Suche nach einem Ort';
$lang['Rechercher...'] = 'Suche...';
$lang['Recherche...'] = 'Suchen...';
$lang['Aucun résultat trouvé'] = 'Nichts gefunden';
$lang['Veuillez entrer un lieu à rechercher'] = 'Bitte geben Sie einen Ort für die Suche ein.';

// ==================== ACTIONS ====================
$lang['Copier la position'] = 'Position kopieren';
$lang['Coller la position'] = 'Position einfügen';
$lang['Supprimer les coordonnées GPS'] = 'GPS Koordinaten entfernen';
$lang['Annuler'] = 'Abbrechen';
$lang['Enregistrer '] = 'Speichern';
$lang['Enregistrement...'] = 'Speichern...';
$lang['Suppression...'] = 'Löschen...';

// ==================== MESSAGES ====================
$lang['Position copiée !'] = 'Position kopiert!';
$lang['Aucune position à coller'] = 'Keine Position zum Einfügen vorhanden';
$lang['Position collée !'] = 'Position eingefügt!';
$lang['Coordonnées GPS enregistrées avec succès !'] = 'GPS-Koordinaten wurden erfolgreich gespeichert!';
$lang['Coordonnées GPS supprimées !'] = 'GPS-Koordinaten wurden entfernt!';
$lang['Voulez-vous vraiment supprimer les coordonnées GPS ?'] = 'Wollen Sie wirklich die GPS-Koordinaten entfernen?';
$lang['Veuillez placer un marqueur sur la carte'] = 'Bitte setzen Sie eine Markierung auf der Karte.';

// ==================== ADMINISTRATION - TABS ====================
$lang['Aide'] = 'Hilfe';
$lang['Gestion des droits'] = 'Rechte-Management';

// ==================== ADMINISTRATION - RIGHTS MANAGEMENT ====================
$lang['Gestion des droits de géolocalisation'] = 'Rechte-Management für die Geolokalisierung';
$lang['Mode de fonctionnement du groupe GeoTag'] = 'Funktionsweise der GeoTag-Gruppe';
$lang['Note'] = 'Notiz';
$lang['Les webmasters et administrateurs ont toujours un accès total, quel que soit le mode sélectionné.'] = 'Webmaster und Administratoren haben unabhängig vom ausgewählten Modus immer uneingeschränkten Zugriff.';

// ==================== MODES ====================
$lang['Tous les albums'] = 'Alle Albums';
$lang['Sélectif par utilisateur'] = 'Selektiv nach Benutzer';
$lang['Les utilisateurs du groupe GeoTag peuvent géolocaliser dans tous les albums qu\'ils peuvent voir'] = 'Benutzer der GeoTag-Gruppe können alle Alben, die sie sehen können, geolokalisieren.';
$lang['Configuration individuelle des albums autorisés pour chaque utilisateur'] = 'Individuelle Konfiguration der für jeden Benutzer zugelassenen Alben';
$lang['Enregistrer le mode'] = 'Modus speichern';

// ==================== USER CONFIGURATION ====================
$lang['Configuration des utilisateurs du groupe GeoTag'] = 'Konfiguration der Benutzer der Gruppe „GeoTag“';
$lang['Aucun utilisateur dans le groupe GeoTag.'] = 'Keine Benutzer in der „GeoTag“-Gruppe.';
$lang['Gérer les groupes'] = 'Gruppen verwalten';
$lang['utilisateur(s) dans le groupe GeoTag. Sélectionnez jusqu\'à 5 albums par utilisateur (les sous-albums sont automatiquement inclus).'] = 'Benutzer in der Gruppe „GeoTag“. Wählen Sie bis zu 5 Alben pro Benutzer aus (Unteralben werden automatisch mit einbezogen).';
$lang['Enregistrer les permissions'] = 'Berechtigungen speichern';
$lang['Les configurations utilisateurs sont conservées même en mode "Tous les albums". Elles seront automatiquement réappliquées si vous revenez en mode "Sélectif".'] = 'Die Benutzereinstellungen bleiben auch im Modus „Alle Alben“ erhalten. Sie werden automatisch wieder angewendet, wenn Sie zum Modus „Selektiv“ zurückkehren.';

// ==================== ALBUM SELECTION ====================
$lang['-- Sélectionner un album --'] = '-- Album auswählen --';
$lang['Tapez pour rechercher...'] = 'Zum Suchen tippen...';
$lang['Aucun résultat'] = 'Keine Ergebnisse';
$lang['Filtrer les albums...'] = 'Alben filtern...';
$lang['+ Ajouter'] = '+ Hinzufügen';
$lang['albums'] = 'Albums';
$lang['Albums autorisés (sous-albums inclus) :'] = 'Zulässige Alben (einschließlich Unteralben):';
$lang['(+ sous-albums)'] = '(+ Unteralben)';
$lang['Veuillez sélectionner un album dans la liste'] = 'Bitte wählen Sie ein Album aus der Liste aus.';
$lang['Maximum 5 albums par utilisateur'] = 'Maximal 5 Alben pro Benutzer';

// ==================== SAVE MESSAGES ====================
$lang['Configuration enregistrée avec succès'] = 'Konfiguration erfolgreich gespeichert';
$lang['Configuration enregistrée'] = 'Gespeicherte Konfiguration';
$lang['Mode: Tous les albums'] = 'Modus: Alle Alben';
$lang['Les configurations utilisateurs sont conservées et seront réappliquées si vous revenez en mode sélectif.'] = 'Die Benutzerkonfigurationen bleiben erhalten und werden erneut angewendet, wenn Sie in den selektiven Modus zurückkehren.';
$lang['Erreur lors de la sauvegarde'] = 'Fehler beim Speichern';

// Lieux personnels
$lang['Gestion des lieux personnels'] = 'Verwaltung persönlicher Orte';
$lang['Activation'] = 'Aktivierung';
$lang['Activer la liste des lieux personnels'] = 'Liste der persönlichen Orte aktivieren';
$lang['Permet de créer une liste de lieux fréquemment utilisés pour géolocaliser rapidement vos photos.'] = 'Ermöglicht die Erstellung einer Liste häufig verwendeter Orte, um Ihre Fotos schnell zu geolokalisieren.';
$lang['Import depuis piwigo_openstreetmap'] = 'Import aus piwigo_openstreetmap';
$lang['Le plugin piwigo_openstreetmap est installé. Vous pouvez importer ses lieux.'] = 'Das Plugin piwigo_openstreetmap ist installiert. Sie können nun Orte importieren.';
$lang['En cas de conflit (nom existant) :'] = 'Im Falle eines Konflikts (vorhandener Name):';
$lang['Ignorer (ne pas importer)'] = 'Ignorieren (nicht importieren)';
$lang['Écraser (remplacer coordonnées)'] = 'Überschreiben (Koordinaten ersetzen)';
$lang['Créer un doublon (ajouter suffixe)'] = 'Duplikat erstellen (Suffix hinzufügen)';
$lang['Importer les lieux OSM'] = 'OSM-Orte importieren';
$lang['Liste des lieux'] = 'Liste der Orte';
$lang['Nom du lieu'] = 'Ortsname';
$lang['Ajouter'] = 'Hinzufügen';
$lang['Chargement...'] = 'Laden...';
$lang['Aucun lieu enregistré'] = 'Keine Orte gespeichert';
$lang['Carte de localisation'] = 'Karte mit Orten';
$lang['Cliquez sur un lieu de la liste pour le visualiser, ou cliquez sur la carte pour définir les coordonnées.'] = 'Klicken Sie auf einen Ort in der Liste, um ihn anzuzeigen, oder klicken Sie auf die Karte, um die Koordinaten festzulegen.';
$lang['Lieux personnels'] = 'Persönliche Orte';


$lang['Rechercher un lieu...'] = 'Einen Ort suchen...';
$lang['Appliquer'] = 'Anwenden';

$lang['Nom du lieu :'] = 'Ortsname :';
$lang['Lieu'] = 'Ort';
$lang['ajouté avec succès'] = 'erfolgreich hinzugefügt';
$lang['Position appliquée depuis'] = 'Position seit';

$lang['Coordonnées trouvées en base de données mais pas dans la photo.'] = 'Kontaktdaten in der Datenbank gefunden, aber nicht auf dem Foto.';
$lang['Cliquez sur Enregistrer pour les écrire dans les métadonnées EXIF.'] = 'Klicken Sie auf „Speichern", um sie in die EXIF-Metadaten zu schreiben.';
$lang['Format non-JPEG : les coordonnées seront enregistrées uniquement en base de données.'] = 'Nicht-JPEG-Format: Koordinaten werden nur in der Datenbank gespeichert.';

// Éditeur de géolocalisation - Messages
$lang['Saisir/Coller coordonnées'] = 'Koordinaten eingeben/einfügen';
$lang['Copier coordonnées'] = 'Koordinaten kopieren';
$lang['Google Lens'] = 'Google Lens';
$lang['Réinitialiser'] = 'Zurücksetzen';
$lang['Supprimer GPS'] = 'GPS Koordinaten entfernen';
$lang['Coordonnées copiées !'] = 'Koordinaten kopiert';
$lang['Coordonnées appliquées !'] = 'Koordinaten zugewiesen !';
$lang['Position réinitialisée !'] = 'Position zurückgesetzt!';
$lang['Veuillez entrer des coordonnées'] = 'Bitte geben Sie Koordinaten ein';
$lang['Format invalide. Utilisez: latitude, longitude. Exemple: 45.433214, 12.339914'] = 'Ungültiges Format. Verwenden Sie: Breitengrad, Längengrad. Beispiel: 45.433214, 12.339914';
$lang['Coordonnées invalides. Vérifiez les valeurs.'] = 'Ungültige Koordinaten. Überprüfen Sie die Werte.';
$lang['Latitude invalide. Doit être entre -90 et 90.'] = 'Ungültige Breite. Sie muss zwischen -90 und 90 liegen.';
$lang['Longitude invalide. Doit être entre -180 et 180.'] = 'Ungültige Länge. Sie muss zwischen -180 und 180 liegen.';
$lang['Aucune position originale à restaurer'] = 'Keine ursprüngliche Position wiederherstellbar';
$lang['Erreur de copie. Coordonnées: '] = 'Fehler beim Kopieren. Koordinaten: ';
$lang['Erreur inconnue'] = 'Unbekannter Fehler';
$lang['Erreur'] = 'Fehler';
$lang['Erreur de communication'] = 'Kommunikationsfehler';

$lang['Clic droit sur l\'image → "Rechercher une image avec Google Lens"'] = 'Rechtsklick auf das Bild → „Mit Google Lens nach Bild suchen”';

// ==================== MESSAGES (entkoppelte GPS/Beschreibung-Speicherung) ====================
$lang['Veuillez placer un marqueur sur la carte ou saisir une description'] = 'Bitte setzen Sie eine Markierung auf der Karte oder geben Sie eine Beschreibung ein';
$lang['Données enregistrées avec succès !'] = 'Daten erfolgreich gespeichert!';

// ==================== DESCRIPTION (IPTC Caption) ====================
$lang['Description'] = 'Beschreibung';
$lang['Description de l\'image...'] = 'Bildbeschreibung...';
$lang['Lecture seule : mise en forme HTML complexe détectée, non modifiable ici.'] = 'Schreibgeschützt: komplexe HTML-Formatierung erkannt, hier nicht bearbeitbar.';
$lang['Ne pas enregistrer dans les métadonnées'] = 'Nicht in den Metadaten speichern';

// ==================== HILFESEITE ====================
$lang['Présentation'] = 'Übersicht';
$lang['Le plugin geo_tag_editor permet d\'éditer les métadonnées de géolocalisation GPS des photos directement depuis Piwigo.'] = 'Das Plugin geo_tag_editor ermöglicht die Bearbeitung der GPS-Geolokalisierungsmetadaten von Fotos direkt aus Piwigo heraus.';
$lang['Fonctionnalités'] = 'Funktionen';
$lang['Avec ce plugin vous pouvez :'] = 'Mit diesem Plugin können Sie:';
$lang['Visualiser la photo avec sa position GPS actuelle'] = 'Das Foto mit seiner aktuellen GPS-Position anzeigen';
$lang['Placer ou déplacer le marqueur GPS sur une carte interactive'] = 'Die GPS-Markierung auf einer interaktiven Karte setzen oder verschieben';
$lang['Rechercher une localisation par nom (via Nominatim)'] = 'Einen Ort anhand seines Namens suchen (über Nominatim)';
$lang['Saisir des coordonnées GPS, ou coller des coordonnées copiées depuis Google Maps'] = 'GPS-Koordinaten eingeben oder aus Google Maps kopierte Koordinaten einfügen';
$lang['Copier les coordonnées d\'une photo pour les coller dans Google Maps'] = 'Die Koordinaten eines Fotos kopieren, um sie in Google Maps einzufügen';
$lang['Copier une position d\'une photo et la coller sur une autre'] = 'Eine Position von einem Foto kopieren und auf ein anderes übertragen';
$lang['Modifier, supprimer ou enregistrer les coordonnées GPS'] = 'GPS-Koordinaten bearbeiten, entfernen oder speichern';
$lang['Rédiger une description enrichie de la photo'] = 'Eine formatierte Beschreibung des Fotos verfassen';
$lang['Identifier une localisation à l\'aide de Google Lens'] = 'Einen Ort mithilfe von Google Lens identifizieren';
$lang['Deux méthodes sont proposées pour identifier un lieu à partir de la photo :'] = 'Es gibt zwei Möglichkeiten, einen Ort anhand des Fotos zu identifizieren:';
$lang['Clic droit sur l\'image → "Rechercher une image avec Google Lens" (fonctionne directement si l\'image est accessible depuis le navigateur)'] = 'Rechtsklick auf das Bild → „Mit Google Lens nach Bild suchen" (funktioniert direkt, wenn das Bild vom Browser aus zugänglich ist)';
$lang['Ou téléchargement de l\'image, puis dépôt manuel de celle-ci dans Google Lens'] = 'Oder das Bild herunterladen und anschließend manuell in Google Lens einfügen';
$lang['Seuls les webmasters, les administrateurs et les utilisateurs appartenant au groupe GeoTag peuvent utiliser le plugin. Les webmasters et administrateurs ont toujours un accès total.'] = 'Nur Webmaster, Administratoren und Benutzer der Gruppe „GeoTag" können das Plugin verwenden. Webmaster und Administratoren haben immer uneingeschränkten Zugriff.';
$lang['Pour les membres du groupe GeoTag, l\'onglet "Gestion des droits" propose deux modes :'] = 'Für Mitglieder der Gruppe „GeoTag" bietet der Tab „Rechte-Management" zwei Modi:';
$lang[': les utilisateurs du groupe peuvent géolocaliser toutes les photos qu\'ils peuvent voir'] = ': Benutzer der Gruppe können alle Fotos geolokalisieren, die sie sehen können';
$lang[': les albums autorisés sont configurés individuellement pour chaque utilisateur (jusqu\'à 5 albums, sous-albums inclus)'] = ': die zugelassenen Alben werden für jeden Benutzer individuell konfiguriert (bis zu 5 Alben, Unteralben eingeschlossen)';
$lang['L\'onglet "Lieux personnels" permet, une fois l\'option activée, d\'établir une liste de lieux géolocalisés prêts à l\'emploi, disponible ensuite dans l\'éditeur de géo tag pour géolocaliser rapidement une photo.'] = 'Der Tab „Persönliche Orte" ermöglicht es, nach Aktivierung der Option, eine Liste einsatzbereiter geolokalisierter Orte zu erstellen, die anschließend im Geotag-Editor verfügbar ist, um ein Foto schnell zu geolokalisieren.';
$lang['Si le plugin piwigo_openstreetmap est installé, ses lieux personnels peuvent être importés dans cette liste.'] = 'Wenn das Plugin piwigo_openstreetmap installiert ist, können dessen persönliche Orte in diese Liste importiert werden.';
$lang['Un éditeur de texte enrichi (Trumbowyg) permet de rédiger ou modifier la description de la photo directement depuis la fenêtre de géolocalisation : mise en forme (gras, italique, souligné, couleurs, polices), listes, liens, mode plein écran.'] = 'Ein Rich-Text-Editor (Trumbowyg) ermöglicht es, die Beschreibung des Fotos direkt aus dem Geolokalisierungsfenster zu verfassen oder zu bearbeiten: Formatierung (fett, kursiv, unterstrichen, Farben, Schriftarten), Listen, Links, Vollbildmodus.';
$lang['L\'enregistrement de la position GPS et celui de la description sont totalement indépendants : enregistrer l\'un ne modifie ni n\'efface l\'autre.'] = 'Das Speichern der GPS-Position und das Speichern der Beschreibung sind vollständig unabhängig: Das Speichern des einen ändert oder löscht das andere nicht.';
$lang['Si une description existante contient une mise en forme HTML complexe, elle s\'affiche en lecture seule pour éviter de l\'altérer involontairement.'] = 'Wenn eine vorhandene Beschreibung eine komplexe HTML-Formatierung enthält, wird sie schreibgeschützt angezeigt, um eine unbeabsichtigte Veränderung zu vermeiden.';
$lang['L\'enregistrement de la description dans les métadonnées de la photo est automatique. Pour gérer cet enregistrement manuellement, ajoutez'] = 'Das Speichern der Beschreibung in den Metadaten des Fotos erfolgt automatisch. Um dies manuell zu steuern, fügen Sie';
$lang['dans Local File Editor.'] = 'in den Local File Editor ein.';
$lang['Formats de métadonnées GPS'] = 'GPS-Metadatenformate';
$lang['Les tags GPS sont enregistrés dans les métadonnées des photos aux formats standards :'] = 'Die GPS-Tags werden in den Metadaten der Fotos in Standardformaten gespeichert:';
$lang['GPSLatitude / GPSLongitude'] = 'GPSLatitude / GPSLongitude';
$lang['(coordonnées GPS principales)'] = '(Haupt-GPS-Koordinaten)';
$lang['GPSLatitudeRef / GPSLongitudeRef'] = 'GPSLatitudeRef / GPSLongitudeRef';
$lang['(Nord/Sud, Est/Ouest)'] = '(Nord/Süd, Ost/West)';
$lang['Ces formats sont compatibles avec la plupart des logiciels de gestion de photos. Les tags GPS existants créés par d\'autres logiciels (Lightroom, digiKam, etc.) sont reconnus par geo_tag_editor.'] = 'Diese Formate sind mit den meisten Fotoverwaltungsprogrammen kompatibel. Vorhandene GPS-Tags, die von anderer Software (Lightroom, digiKam usw.) erstellt wurden, werden von geo_tag_editor erkannt.';
$lang['Visualisation des résultats'] = 'Anzeige der Ergebnisse';
$lang['Pour visualiser les résultats sur une carte, il faut installer et activer un plugin de géolocalisation compatible avec Piwigo, comme :'] = 'Um die Ergebnisse auf einer Karte anzuzeigen, muss ein mit Piwigo kompatibles Geolokalisierungs-Plugin installiert und aktiviert werden, wie zum Beispiel:';
$lang['Permissions requises'] = 'Erforderliche Berechtigungen';
$lang['Les fichiers photo doivent avoir des droits en écriture.'] = 'Die Fotodateien müssen Schreibrechte besitzen.';
$lang['Pour les NAS Synology, il faut donner les droits lecture et écriture au groupe'] = 'Bei Synology-NAS müssen Lese- und Schreibrechte für die Gruppe';
$lang['sur les répertoires concernés :'] = 'auf den betreffenden Verzeichnissen vergeben werden:';
$lang['Compatibilité des chemins'] = 'Pfadkompatibilität';
$lang['L\'édition des tags GPS fonctionne sur les photos situées dans :'] = 'Die Bearbeitung der GPS-Tags funktioniert bei Fotos, die sich befinden in:';
$lang['directement'] = 'direkt';
$lang['via des liens symboliques'] = 'über symbolische Links';
$lang['Carte interactive'] = 'Interaktive Karte';
$lang['La carte utilise :'] = 'Die Karte verwendet:';
$lang['pour l\'interface de carte interactive'] = 'für die interaktive Kartenoberfläche';
$lang['comme fond de carte'] = 'als Kartenhintergrund';
$lang['pour la recherche de lieux'] = 'für die Ortssuche';
$lang['Fichiers autres que JPEG'] = 'Andere Dateien als JPEG';
$lang['Outre les JPEG, le plugin permet de géolocaliser les fichiers PNG, GIF, PDF et les vidéos (mp4, mov, webm).'] = 'Neben JPEG kann das Plugin auch PNG-, GIF- und PDF-Dateien sowie Videos (mp4, mov, webm) geotaggen.';
$lang['Ces formats ne permettent pas l\'écriture dans les métadonnées du fichier : les coordonnées GPS et la description sont enregistrées uniquement dans la base de données de Piwigo. Le plugin piwigo-openstreetmap n\'est pas nécessaire pour cet enregistrement, mais un plugin de cartographie est utile pour afficher les résultats.'] = 'Diese Formate erlauben kein Schreiben in die Dateimetadaten: GPS-Koordinaten und Beschreibung werden nur in der Piwigo-Datenbank gespeichert. Das Plugin piwigo-openstreetmap ist dafür nicht erforderlich, ein Karten-Plugin ist jedoch nützlich, um die Ergebnisse anzuzeigen.';
$lang['Pour les PDF et les vidéos, l\'éditeur affiche la miniature (image représentative) du fichier. Sans image représentative, la zone d\'aperçu reste vide.'] = 'Bei PDFs und Videos zeigt der Editor die Miniatur (Repräsentationsbild) der Datei an. Ohne Repräsentationsbild bleibt der Vorschaubereich leer.';

// ==================== FONDS DE CARTE (v2.4) ====================
$lang['Fonds de carte'] = 'Kartenhintergründe';
$lang['Fonds de carte proposés dans l\'éditeur'] = 'Im Editor angebotene Kartenhintergründe';
$lang['Cochez les fonds proposés dans l\'éditeur de géolocalisation et dans l\'onglet "Lieux personnels", puis choisissez le fond affiché par défaut. Si plusieurs fonds sont proposés, un sélecteur apparaît en haut à droite de la carte ; le dernier fond choisi par chaque utilisateur est mémorisé dans son navigateur.'] = 'Wählen Sie die Kartenhintergründe aus, die im Geolokalisierungs-Editor und im Tab „Persönliche Orte" angeboten werden, und legen Sie den Standard-Hintergrund fest. Werden mehrere Hintergründe angeboten, erscheint oben rechts auf der Karte eine Auswahl; der zuletzt gewählte Hintergrund wird im Browser jedes Benutzers gespeichert.';
$lang['Proposé'] = 'Angeboten';
$lang['Par défaut'] = 'Standard';
$lang['Fond de carte'] = 'Kartenhintergrund';
$lang['Les fonds vectoriels nécessitent WebGL dans le navigateur ; à défaut, ils sont remplacés par la carte OpenStreetMap standard.'] = 'Vektor-Hintergründe benötigen WebGL im Browser; andernfalls werden sie durch die Standard-OpenStreetMap-Karte ersetzt.';
$lang['Sélectionnez au moins un fond de carte.'] = 'Wählen Sie mindestens einen Kartenhintergrund aus.';
$lang['Le fond par défaut a été ajouté aux fonds proposés.'] = 'Der Standard-Hintergrund wurde zu den angebotenen Hintergründen hinzugefügt.';
$lang['Vectoriel, noms en caractères latins + locaux'] = 'Vektor, Namen in lateinischer + lokaler Schrift';
$lang['Vectoriel, couleurs vives'] = 'Vektor, kräftige Farben';
$lang['Vectoriel, gris clair épuré'] = 'Vektor, schlichtes Hellgrau';
$lang['Carte OpenStreetMap standard'] = 'Standard-OpenStreetMap-Karte';
$lang['Style OSM France, noms en français si disponibles'] = 'OSM-France-Stil, französische Namen sofern vorhanden';
$lang['Carte claire et lisible'] = 'Helle, gut lesbare Karte';
$lang['Topographique (relief, courbes de niveau), zoom max 17'] = 'Topografisch (Relief, Höhenlinien), max. Zoom 17';
$lang['Satellite (Esri)'] = 'Satellit (Esri)';
$lang['Imagerie satellite / aérienne'] = 'Satelliten-/Luftbilder';
$lang['Satellite + noms (Esri)'] = 'Satellit + Namen (Esri)';
$lang['Imagerie satellite avec frontières et noms de lieux'] = 'Satellitenbilder mit Grenzen und Ortsnamen';
$lang['L\'onglet "Fonds de carte" permet de choisir les fonds proposés (OpenFreeMap, OpenStreetMap, CARTO, OpenTopoMap, satellite Esri) et celui affiché par défaut.'] = 'Im Tab „Kartenhintergründe" können Sie die angebotenen Hintergründe (OpenFreeMap, OpenStreetMap, CARTO, OpenTopoMap, Esri-Satellit) und den Standard-Hintergrund wählen.';

?>