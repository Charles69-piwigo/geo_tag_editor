# geo_tag_editor

[Français](#français) · [English](#english)

---

## Français

Plugin [Piwigo](https://piwigo.org) pour **géolocaliser les photos et rédiger leur description**, directement depuis la page photo. Les coordonnées GPS sont écrites **dans les métadonnées EXIF du fichier** JPEG (et pas seulement dans la base de Piwigo), la description dans le champ IPTC.

Page du plugin : <https://piwigo.org/ext/extension_view.php?eid=1057>

### Fonctionnalités

- Bouton **« Géolocaliser la photo »** sur la page photo, qui ouvre une fenêtre d'édition :
  - carte interactive : cliquer pour placer le marqueur, le déplacer à la souris ;
  - **recherche d'un lieu** par son nom (Nominatim) ;
  - **saisie ou collage de coordonnées** en décimal (`45.433214, 12.339914`) ou en degrés-minutes-secondes (`37° 38′ 20″ N, 112° 10′ 12″ O`), par exemple copiées depuis Google Maps ;
  - **copier / coller une position** d'une photo à l'autre, copier les coordonnées pour Google Maps ;
  - aide à l'identification d'un lieu avec **Google Lens** ;
  - réinitialiser, supprimer ou enregistrer la position GPS.
- **Plusieurs fonds de carte** au choix : OpenFreeMap (vectoriel, noms en caractères latins + locaux, ex. « Beijing / 北京 »), OpenStreetMap, OpenStreetMap France, CARTO Voyager, OpenTopoMap, satellite Esri avec ou sans noms. Un sélecteur sur la carte permet d'en changer ; le dernier choix est mémorisé dans le navigateur.
- **Description enrichie** de la photo (éditeur Trumbowyg : gras, couleurs, polices, listes, liens, plein écran). Une description HTML complexe existante s'affiche en lecture seule pour ne pas l'abîmer. L'enregistrement de la position et celui de la description sont indépendants.
- **Lieux personnels** : liste de lieux prêts à l'emploi, disponible dans l'éditeur pour géolocaliser une photo en un clic. Import possible depuis les lieux du plugin piwigo-openstreetmap.

### Formats

| Fichier | Position GPS | Description |
|---|---|---|
| JPEG | EXIF `GPSLatitude` / `GPSLongitude` (+ `Ref`) et base Piwigo | IPTC 2:120 (texte brut) et base Piwigo (HTML) |
| PNG, GIF, PDF, vidéos mp4 / mov / webm | base Piwigo (colonnes latitude / longitude) | base Piwigo |

Les positions GPS déjà écrites par d'autres logiciels (Lightroom, digiKam…) sont reconnues. Pour les PDF et les vidéos, l'éditeur affiche la miniature (image représentative).

Dans un JPEG, seules la position GPS et la description sont modifiées : les autres métadonnées (appareil, objectif, numéros de série, MakerNotes, mots-clés IPTC, XMP, profil couleur…) et l'image elle-même restent intactes, octet pour octet. Le fichier est écrit à côté puis renommé, jamais laissé à moitié écrit.

### Prérequis

- Piwigo avec PHP 7.4 ou plus. L'écriture des métadonnées se fait en PHP pur, sans exiftool ni bibliothèque externe ; l'extension `imagick` n'est utilisée qu'en secours pour la lecture.
- PHP doit pouvoir **écrire** dans les fichiers photo. Sur un NAS Synology, donner lecture et écriture au groupe `http` sur `./_data`, `./upload` et `./galleries`.
- Photos dans `./upload` ou `./galleries` (liens symboliques acceptés).
- Compatible avec le thème Macadamia de Piwigo 17 (bouton dans le menu de la roue dentée).
- Le navigateur charge les fonds de carte depuis leurs serveurs respectifs, et la recherche de lieux interroge Nominatim (accès Internet nécessaire). Leaflet et MapLibre GL sont inclus dans le plugin.
- Pour **afficher** les photos géolocalisées sur une carte aux visiteurs, installer un plugin de cartographie, par exemple [piwigo-openstreetmap](https://fr.piwigo.org/ext/index.php?eid=701).

### Installation

1. Copier le dossier `geo_tag_editor` dans `plugins/` (le nom du dossier doit rester `geo_tag_editor`).
2. Activer le plugin dans **Administration > Plugins**.
3. Régler les options dans **Plugins > geo_tag_editor**.

**Sauvegardez vos photos avant un premier essai réel** : le plugin réécrit les fichiers.

### Administration

Quatre onglets :

- **Aide** : résumé du fonctionnement.
- **Gestion des droits** : voir ci-dessous.
- **Lieux personnels** : activer la liste, ajouter / modifier / supprimer des lieux sur une carte, importer les lieux de piwigo-openstreetmap.
- **Fonds de carte** : choisir les fonds proposés dans l'éditeur et celui affiché par défaut.

Option facultative, à ajouter avec le plugin LocalFiles Editor : `$conf['geo_tag_editor_write_comment'] = 'onoff';` affiche dans l'éditeur une case « ne pas enregistrer dans les métadonnées » (la description reste alors seulement dans la base Piwigo).

### Droits

Les webmestres et administrateurs ont toujours accès. Pour d'autres utilisateurs, créer un groupe Piwigo nommé exactement **`GeoTag`** et y ajouter les membres, puis choisir un mode :

| Mode | Les membres du groupe peuvent géolocaliser |
|---|---|
| Tous les albums | toutes les photos qu'ils peuvent voir |
| Sélectif par utilisateur | les photos de 5 albums au plus par utilisateur, sous-albums inclus |

La liste des lieux personnels n'est accessible qu'aux administrateurs et aux membres du groupe `GeoTag`.

### Langues

Français, anglais, allemand, russe, italien.

### Version 3.0 (29/12/2026)

- Compatible avec Piwigo 16.5 et 17
- Thème Macadamia de Piwigo 17 pris en charge
- Leaflet et MapLibre inclus dans le plugin (plus de chargement depuis un CDN)
- Licence GPL version 2 ou ultérieure

### Licence et composants tiers

Copyright (C) 2025-2026 Charles69. GNU General Public License, version 2 ou, à votre choix, toute version ultérieure : voir `LICENSE`.

Toute contribution est acceptée sous la licence du plugin (GPL version 2 ou ultérieure).

Traduction italienne et améliorations : Giovanni Fasano (Gvf63).

- [Trumbowyg](https://alex-d.github.io/Trumbowyg/) (éditeur de texte enrichi), MIT
- [Leaflet](https://leafletjs.com) (BSD 2-Clause), [MapLibre GL](https://maplibre.org) (BSD 3-Clause) et maplibre-gl-leaflet (ISC) — inclus dans le plugin
- Polices [Roboto](https://github.com/googlefonts/roboto-classic) et [Raleway](https://github.com/impallari/Raleway), SIL Open Font License 1.1
- Fonds de carte : © contributeurs [OpenStreetMap](https://www.openstreetmap.org/copyright), [OpenFreeMap](https://openfreemap.org), [CARTO](https://carto.com/attributions), [OpenTopoMap](https://opentopomap.org), Esri
- Recherche de lieux : [Nominatim](https://nominatim.org)

---

## English

[Piwigo](https://piwigo.org) plugin to **geotag photos and write their description** right from the photo page. GPS coordinates are written **into the JPEG file's EXIF metadata** (not only into the Piwigo database), and the description into the IPTC field.

Plugin page: <https://piwigo.org/ext/extension_view.php?eid=1057>

### Features

- **"Geolocate the photo"** button on the photo page, opening an editor window:
  - interactive map: click to place the marker, drag it with the mouse;
  - **place search** by name (Nominatim);
  - **type or paste coordinates** in decimal (`45.433214, 12.339914`) or degrees-minutes-seconds (`37° 38′ 20″ N, 112° 10′ 12″ W`), e.g. copied from Google Maps;
  - **copy / paste a position** from one photo to another, copy coordinates for Google Maps;
  - help identifying a place with **Google Lens**;
  - reset, delete or save the GPS position.
- **Several basemaps** to choose from: OpenFreeMap (vector, names in Latin + local script, e.g. "Beijing / 北京"), OpenStreetMap, OpenStreetMap France, CARTO Voyager, OpenTopoMap, Esri satellite with or without labels. A selector on the map switches between them; the last choice is remembered in the browser.
- **Rich-text description** of the photo (Trumbowyg editor: bold, colours, fonts, lists, links, full screen). An existing complex HTML description opens read-only so it is not damaged. Saving the position and saving the description are independent.
- **Personal places**: a list of ready-to-use places, available in the editor to geotag a photo in one click. Can be imported from the piwigo-openstreetmap plugin's places.

### Formats

| File | GPS position | Description |
|---|---|---|
| JPEG | EXIF `GPSLatitude` / `GPSLongitude` (+ `Ref`) and Piwigo database | IPTC 2:120 (plain text) and Piwigo database (HTML) |
| PNG, GIF, PDF, mp4 / mov / webm videos | Piwigo database (latitude / longitude columns) | Piwigo database |

GPS positions already written by other software (Lightroom, digiKam…) are recognised. For PDFs and videos, the editor shows the thumbnail (representative image).

In a JPEG, only the GPS position and the description are changed: all other metadata (camera, lens, serial numbers, MakerNotes, IPTC keywords, XMP, colour profile…) and the image itself stay intact, byte for byte. The file is written alongside and then renamed, never left half-written.

### Requirements

- Piwigo with PHP 7.4 or later. Metadata is written in pure PHP, without exiftool or any external library; the `imagick` extension is only used as a fallback for reading.
- PHP must be able to **write** to the photo files. On a Synology NAS, give the `http` group read and write access to `./_data`, `./upload` and `./galleries`.
- Photos in `./upload` or `./galleries` (symbolic links supported).
- Works with the Macadamia theme of Piwigo 17 (button in the gear menu).
- The browser loads the basemaps from their own servers, and place search queries Nominatim (Internet access required). Leaflet and MapLibre GL are bundled with the plugin.
- To **show** geotagged photos on a map to visitors, install a mapping plugin, e.g. [piwigo-openstreetmap](https://fr.piwigo.org/ext/index.php?eid=701).

### Installation

1. Copy the `geo_tag_editor` folder into `plugins/` (the folder name must stay `geo_tag_editor`).
2. Activate the plugin in **Administration > Plugins**.
3. Adjust the options in **Plugins > geo_tag_editor**.

**Back up your photos before a first real test**: the plugin rewrites the files.

### Administration

Four tabs:

- **Help**: overview of how it works.
- **Rights Management**: see below.
- **Personal Places**: enable the list, add / edit / delete places on a map, import the places from piwigo-openstreetmap.
- **Basemaps**: choose the basemaps offered in the editor and the default one.

Optional setting, to add with the LocalFiles Editor plugin: `$conf['geo_tag_editor_write_comment'] = 'onoff';` shows a "don't save to metadata" checkbox in the editor (the description then stays only in the Piwigo database).

### Rights

Webmasters and administrators always have access. For other users, create a Piwigo group named exactly **`GeoTag`**, add the members, then choose a mode:

| Mode | Group members can geotag |
|---|---|
| All albums | every photo they can see |
| Selective per user | photos from at most 5 albums per user, sub-albums included |

The personal places list is only available to administrators and members of the `GeoTag` group.

### Languages

French, English, German, Russian, Italian.

### Version 3.0 (2026-12-29)

- Compatible with Piwigo 16.5 and 17
- Macadamia theme of Piwigo 17 supported
- Leaflet and MapLibre bundled with the plugin (no longer loaded from a CDN)
- License: GPL version 2 or later

### License and third-party components

Copyright (C) 2025-2026 Charles69. GNU General Public License, version 2 or, at your option, any later version: see `LICENSE`.

Any contribution is accepted under the plugin's license (GPL version 2 or later).

Italian translation and improvements: Giovanni Fasano (Gvf63).

- [Trumbowyg](https://alex-d.github.io/Trumbowyg/) (rich-text editor), MIT
- [Leaflet](https://leafletjs.com) (BSD 2-Clause), [MapLibre GL](https://maplibre.org) (BSD 3-Clause) and maplibre-gl-leaflet (ISC) — bundled with the plugin
- [Roboto](https://github.com/googlefonts/roboto-classic) and [Raleway](https://github.com/impallari/Raleway) fonts, SIL Open Font License 1.1
- Basemaps: © [OpenStreetMap](https://www.openstreetmap.org/copyright) contributors, [OpenFreeMap](https://openfreemap.org), [CARTO](https://carto.com/attributions), [OpenTopoMap](https://opentopomap.org), Esri
- Place search: [Nominatim](https://nominatim.org)
