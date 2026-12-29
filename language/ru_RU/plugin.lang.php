<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
// +-----------------------------------------------------------------------+
// | Plugin geo_tag_editor - Russian (ru_RU) language file                         |
// +-----------------------------------------------------------------------+

// ==================== MAIN INTERFACE ====================
$lang['Geo Taguer'] = 'Геолокация';
$lang['Géolocaliser la photo'] = 'Геолокация фотографии';

// ==================== GEOLOCATION EDITOR ====================
$lang['Éditeur de géolocalisation'] = 'Редактор Геолокации';
$lang['Image'] = 'Изображение';
$lang['Instructions :'] = 'Инструкции:';
$lang['Cliquez sur la carte pour placer le marqueur de position. Vous pouvez aussi déplacer le marqueur ou utiliser la recherche.'] = 'Щелкните мышкой по карте, чтобы отметить позицию маркера. Вы можете также двигать маркер или использовать поиск.';

// ==================== GPS POSITION ====================
$lang['Position GPS'] = 'GPS Позиция';
$lang['Aucune position GPS'] = 'Нет GPS позиции';
$lang['Latitude'] = 'Широта';
$lang['Longitude'] = 'Долгота';
$lang['Altitude'] = 'Высота';
$lang['m'] = 'м';

// ==================== SEARCH ====================
$lang['Rechercher un lieu'] = 'Поиск местоположения';
$lang['Rechercher...'] = 'Искать...';
$lang['Recherche...'] = 'Ищу...';
$lang['Aucun résultat trouvé'] = 'Результаты не найдены';
$lang['Veuillez entrer un lieu à rechercher'] = 'Задайте местоположение для поиска';

// ==================== ACTIONS ====================
$lang['Copier la position'] = 'Скопировать позицию';
$lang['Coller la position'] = 'Вставить позицию';
$lang['Supprimer les coordonnées GPS'] = 'Удалить GPS координаты';
$lang['Annuler'] = 'Отменить';
$lang['Enregistrer '] = 'Сохранить';
$lang['Enregistrement...'] = 'Сохранение...';
$lang['Suppression...'] = 'Удаление...';

// ==================== MESSAGES ====================
$lang['Position copiée !'] = 'Позиция скопирована!';
$lang['Aucune position à coller'] = 'Нет позиции для вставки';
$lang['Position collée !'] = 'Позиция вставлена!';
$lang['Coordonnées GPS enregistrées avec succès !'] = 'GPS координаты успешно сохранены!';
$lang['Coordonnées GPS supprimées !'] = 'GPS координаты удалены!';
$lang['Voulez-vous vraiment supprimer les coordonnées GPS ?'] = 'Вы действительно хотите удалить GPS координаты?';
$lang['Veuillez placer un marqueur sur la carte'] = 'Пожалуйста, поместите маркер на карту';

// ==================== ADMINISTRATION - TABS ====================
$lang['Aide'] = 'Помощь';
$lang['Gestion des droits'] = 'Управление правами';

// ==================== ADMINISTRATION - RIGHTS MANAGEMENT ====================
$lang['Gestion des droits de géolocalisation'] = 'Управление правами геолокации';
$lang['Mode de fonctionnement du groupe GeoTag'] = 'Режим работы группы GeoTag';
$lang['Note'] = 'Примечание';
$lang['Les webmasters et administrateurs ont toujours un accès total, quel que soit le mode sélectionné.'] = 'Вебмастеры и администраторы всегда имеют полный доступ, вне зависимости от выбранного режима.';

// ==================== MODES ====================
$lang['Tous les albums'] = 'Все альбомы';
$lang['Sélectif par utilisateur'] = 'Выбранные пользователем';
$lang['Les utilisateurs du groupe GeoTag peuvent géolocaliser dans tous les albums qu\'ils peuvent voir'] = 'Члены группы GeoTag могут выполнять геолокацию во всех альбомах, которые они видят';
$lang['Configuration individuelle des albums autorisés pour chaque utilisateur'] = 'Индивидуальная конфигурация авторизованных альбомов для каждого пользователя';
$lang['Enregistrer le mode'] = 'Безопасный режим';

// ==================== USER CONFIGURATION ====================
$lang['Configuration des utilisateurs du groupe GeoTag'] = 'Конфигурация группы пользователей GeoTag';
$lang['Aucun utilisateur dans le groupe GeoTag.'] = 'Нет пользователей в группе GeoTag.';
$lang['Gérer les groupes'] = 'Управлять группами';
$lang['utilisateur(s) dans le groupe GeoTag. Sélectionnez jusqu\'à 5 albums par utilisateur (les sous-albums sont automatiquement inclus).'] = 'пользователей в группе GeoTag. Выберите до 5 альбомов на пользователя (под-альбомы будут включены автоматически).';
$lang['Enregistrer les permissions'] = 'Сохранить разрешения';
$lang['Les configurations utilisateurs sont conservées même en mode "Tous les albums". Elles seront automatiquement réappliquées si vous revenez en mode "Sélectif".'] = 'Пользовательские настройки сохраняются даже в режиме «Все альбомы». Они будут автоматически применены повторно, если вы вернетесь в режим «Выборочный».';

// ==================== ALBUM SELECTION ====================
$lang['-- Sélectionner un album --'] = '-- Select an album --';
$lang['Tapez pour rechercher...'] = 'Введите текст для поиска...';
$lang['Aucun résultat'] = 'Нет результатов';
$lang['Filtrer les albums...'] = 'Фильтровать альбомы...';
$lang['+ Ajouter'] = '+ Добавить';
$lang['albums'] = 'альбомы';
$lang['Albums autorisés (sous-albums inclus) :'] = 'Авторизованные альбомы (под-альбомы включены):';
$lang['(+ sous-albums)'] = '(+ под-альбомы)';
$lang['Veuillez sélectionner un album dans la liste'] = 'Пожалуйста, выберите альбом из списка';
$lang['Maximum 5 albums par utilisateur'] = 'Максимум 5 альбомов на пользователя';

// ==================== SAVE MESSAGES ====================
$lang['Configuration enregistrée avec succès'] = 'Конфигурация сохранена успешно';
$lang['Configuration enregistrée'] = 'Кофигурация сохранена';
$lang['Mode: Tous les albums'] = 'Режим: Все альбомы';
$lang['Les configurations utilisateurs sont conservées et seront réappliquées si vous revenez en mode sélectif.'] = 'Пользовательские настройки сохраняются и будут применены повторно при возвращении в выборочный режим.';
$lang['Erreur lors de la sauvegarde'] = 'Ошибка сохранения';

// Personal places
$lang['Gestion des lieux personnels'] = 'Управление личными местами';
$lang['Activation'] = 'Активация';
$lang['Activer la liste des lieux personnels'] = 'Разрешить личный список мест';
$lang['Permet de créer une liste de lieux fréquemment utilisés pour géolocaliser rapidement vos photos.'] = 'Создать список часто используемых мест для быстрой геолокции Ваших фотографий.';
$lang['Import depuis piwigo_openstreetmap'] = 'Import from piwigo_openstreetmap';
$lang['Le plugin piwigo_openstreetmap est installé. Vous pouvez importer ses lieux.'] = 'Плагин piwigo_openstreetmap установлен. Вы можете импортировать отмеченные в нем места.';
$lang['En cas de conflit (nom existant) :'] = 'В случае конфликта (существующее имя):';
$lang['Ignorer (ne pas importer)'] = 'Пропустить (не импортировать)';
$lang['Écraser (remplacer coordonnées)'] = 'Перезаписать (заменить координаты)';
$lang['Créer un doublon (ajouter suffixe)'] = 'Создать дубль (добавить суффикс)';
$lang['Importer les lieux OSM'] = 'Импортировать места OSM';
$lang['Liste des lieux'] = 'Список мест';
$lang['Nom du lieu'] = 'Имя места';
$lang['Ajouter'] = 'Добавить';
$lang['Chargement...'] = 'Загрузка...';
$lang['Aucun lieu enregistré'] = 'Нет сохраненных мест';
$lang['Carte de localisation'] = 'Карта местоположения';
$lang['Cliquez sur un lieu de la liste pour le visualiser, ou cliquez sur la carte pour définir les coordonnées.'] = 'Щелкните мышкой на место в списке, чтобы увидеть его, или щелкните на карту, чтобы установить координаты.';
$lang['Lieux personnels'] = 'Личные места';


$lang['Lieux personnels'] = 'Личные места';
$lang['Rechercher un lieu...'] = 'Поиск места...';
$lang['Appliquer'] = 'Применить';
$lang['Ajouter'] = 'Добавить';
$lang['Nom du lieu :'] = 'Имя места:';
$lang['Lieu'] = 'Место';
$lang['ajouté avec succès'] = 'добавлено успешно';
$lang['Position appliquée depuis'] = 'Позиция взята из';

$lang['Coordonnées trouvées en base de données mais pas dans la photo.'] = 'Координаты найдены в базе данных, но не в фотографии.';
$lang['Cliquez sur Enregistrer pour les écrire dans les métadonnées EXIF.'] = 'Щелкните Сохранить, чтобы записать их в метадата EXIF фотографии.';
$lang['Format non-JPEG : les coordonnées seront enregistrées uniquement en base de données.'] = 'Не JPEG-формат: координаты будут сохранены только в базе данных.';

// Geolocation editor - Messages
$lang['Saisir/Coller coordonnées'] = 'Введите/вставьте координаты';
$lang['Copier coordonnées'] = 'Копировать координаты';
$lang['Google Lens'] = 'Google Lens';
$lang['Réinitialiser'] = 'Сбросить';
$lang['Supprimer GPS'] = 'Удалить GPS';
$lang['Coordonnées copiées !'] = 'Координаты скопированы!';
$lang['Coordonnées appliquées !'] = 'Координаты применены!';
$lang['Position réinitialisée !'] = 'Позиция сброшена!';
$lang['Veuillez entrer des coordonnées'] = 'Пожалуйста, введите координаты';
$lang['Format invalide. Utilisez: latitude, longitude. Exemple: 45.433214, 12.339914'] = 'Неправильный формат. Используйте: широта, долгота. Пример: 45.433214, 12.339914';
$lang['Coordonnées invalides. Vérifiez les valeurs.'] = 'Неправильные координаты. Проверьте значения.';
$lang['Latitude invalide. Doit être entre -90 et 90.'] = 'Неправильная широта. Должна быть между -90 и 90.';
$lang['Longitude invalide. Doit être entre -180 et 180.'] = 'Неправильная долгота. Должна быть между -180 и 180.';
$lang['Aucune position originale à restaurer'] = 'Нет исходной прзиции для восстановления';
$lang['Erreur de copie. Coordonnées: '] = 'Ошибка копирования. Координаты: ';
$lang['Erreur inconnue'] = 'Неизвестная ошибка';
$lang['Erreur'] = 'Ошибка';
$lang['Erreur de communication'] = 'Ошибка связи';

$lang['Clic droit sur l\'image → "Rechercher une image avec Google Lens"'] = 'Щёлкните правой кнопкой по изображению → «Найти изображение в Google Lens»';

// ==================== MESSAGES (раздельное сохранение GPS/Описания) ====================
$lang['Veuillez placer un marqueur sur la carte ou saisir une description'] = 'Пожалуйста, поместите маркер на карту или введите описание';
$lang['Données enregistrées avec succès !'] = 'Данные успешно сохранены!';

// ==================== DESCRIPTION (IPTC Caption) ====================
$lang['Description'] = 'Описание';
$lang['Description de l\'image...'] = 'Описание изображения...';
$lang['Lecture seule : mise en forme HTML complexe détectée, non modifiable ici.'] = 'Только для чтения: обнаружено сложное HTML-форматирование, редактирование здесь недоступно.';
$lang['Ne pas enregistrer dans les métadonnées'] = 'Не сохранять в метаданных';

// ==================== СТРАНИЦА ПОМОЩИ ====================
$lang['Présentation'] = 'Обзор';
$lang['Le plugin geo_tag_editor permet d\'éditer les métadonnées de géolocalisation GPS des photos directement depuis Piwigo.'] = 'Плагин geo_tag_editor позволяет редактировать GPS-метаданные геолокации фотографий непосредственно из Piwigo.';
$lang['Fonctionnalités'] = 'Возможности';
$lang['Avec ce plugin vous pouvez :'] = 'С помощью этого плагина вы можете:';
$lang['Visualiser la photo avec sa position GPS actuelle'] = 'Просматривать фотографию с её текущей GPS-позицией';
$lang['Placer ou déplacer le marqueur GPS sur une carte interactive'] = 'Устанавливать или перемещать GPS-маркер на интерактивной карте';
$lang['Rechercher une localisation par nom (via Nominatim)'] = 'Искать местоположение по названию (через Nominatim)';
$lang['Saisir des coordonnées GPS, ou coller des coordonnées copiées depuis Google Maps'] = 'Вводить GPS-координаты или вставлять координаты, скопированные из Google Maps';
$lang['Copier les coordonnées d\'une photo pour les coller dans Google Maps'] = 'Копировать координаты фотографии, чтобы вставить их в Google Maps';
$lang['Copier une position d\'une photo et la coller sur une autre'] = 'Копировать позицию с одной фотографии и вставлять её на другую';
$lang['Modifier, supprimer ou enregistrer les coordonnées GPS'] = 'Изменять, удалять или сохранять GPS-координаты';
$lang['Rédiger une description enrichie de la photo'] = 'Составлять форматированное описание фотографии';
$lang['Identifier une localisation à l\'aide de Google Lens'] = 'Определять местоположение с помощью Google Lens';
$lang['Deux méthodes sont proposées pour identifier un lieu à partir de la photo :'] = 'Предлагаются два способа определить место по фотографии:';
$lang['Clic droit sur l\'image → "Rechercher une image avec Google Lens" (fonctionne directement si l\'image est accessible depuis le navigateur)'] = 'Щёлкните правой кнопкой по изображению → «Найти изображение в Google Lens» (работает напрямую, если изображение доступно из браузера)';
$lang['Ou téléchargement de l\'image, puis dépôt manuel de celle-ci dans Google Lens'] = 'Либо скачайте изображение, а затем вручную загрузите его в Google Lens';
$lang['Seuls les webmasters, les administrateurs et les utilisateurs appartenant au groupe GeoTag peuvent utiliser le plugin. Les webmasters et administrateurs ont toujours un accès total.'] = 'Только вебмастеры, администраторы и пользователи, входящие в группу GeoTag, могут использовать плагин. Вебмастеры и администраторы всегда имеют полный доступ.';
$lang['Pour les membres du groupe GeoTag, l\'onglet "Gestion des droits" propose deux modes :'] = 'Для членов группы GeoTag вкладка «Управление правами» предлагает два режима:';
$lang[': les utilisateurs du groupe peuvent géolocaliser toutes les photos qu\'ils peuvent voir'] = ': пользователи группы могут выполнять геолокацию всех фотографий, которые они видят';
$lang[': les albums autorisés sont configurés individuellement pour chaque utilisateur (jusqu\'à 5 albums, sous-albums inclus)'] = ': разрешённые альбомы настраиваются индивидуально для каждого пользователя (до 5 альбомов, включая под-альбомы)';
$lang['L\'onglet "Lieux personnels" permet, une fois l\'option activée, d\'établir une liste de lieux géolocalisés prêts à l\'emploi, disponible ensuite dans l\'éditeur de géo tag pour géolocaliser rapidement une photo.'] = 'Вкладка «Личные места», после активации этой опции, позволяет создать готовый список геолокализованных мест, который затем доступен в редакторе геотегов для быстрой геолокации фотографии.';
$lang['Si le plugin piwigo_openstreetmap est installé, ses lieux personnels peuvent être importés dans cette liste.'] = 'Если плагин piwigo_openstreetmap установлен, его личные места можно импортировать в этот список.';
$lang['Un éditeur de texte enrichi (Trumbowyg) permet de rédiger ou modifier la description de la photo directement depuis la fenêtre de géolocalisation : mise en forme (gras, italique, souligné, couleurs, polices), listes, liens, mode plein écran.'] = 'Редактор форматированного текста (Trumbowyg) позволяет составлять или изменять описание фотографии непосредственно из окна геолокации: форматирование (жирный, курсив, подчёркнутый, цвета, шрифты), списки, ссылки, полноэкранный режим.';
$lang['L\'enregistrement de la position GPS et celui de la description sont totalement indépendants : enregistrer l\'un ne modifie ni n\'efface l\'autre.'] = 'Сохранение GPS-позиции и сохранение описания полностью независимы друг от друга: сохранение одного не изменяет и не удаляет другое.';
$lang['Si une description existante contient une mise en forme HTML complexe, elle s\'affiche en lecture seule pour éviter de l\'altérer involontairement.'] = 'Если существующее описание содержит сложное HTML-форматирование, оно отображается только для чтения, чтобы не повредить его непреднамеренно.';
$lang['L\'enregistrement de la description dans les métadonnées de la photo est automatique. Pour gérer cet enregistrement manuellement, ajoutez'] = 'Сохранение описания в метаданных фото происходит автоматически. Чтобы управлять этим вручную, добавьте';
$lang['dans Local File Editor.'] = 'в Local File Editor.';
$lang['Formats de métadonnées GPS'] = 'Форматы GPS-метаданных';
$lang['Les tags GPS sont enregistrés dans les métadonnées des photos aux formats standards :'] = 'GPS-теги сохраняются в метаданных фотографий в стандартных форматах:';
$lang['GPSLatitude / GPSLongitude'] = 'GPSLatitude / GPSLongitude';
$lang['(coordonnées GPS principales)'] = '(основные GPS-координаты)';
$lang['GPSLatitudeRef / GPSLongitudeRef'] = 'GPSLatitudeRef / GPSLongitudeRef';
$lang['(Nord/Sud, Est/Ouest)'] = '(Север/Юг, Восток/Запад)';
$lang['Ces formats sont compatibles avec la plupart des logiciels de gestion de photos. Les tags GPS existants créés par d\'autres logiciels (Lightroom, digiKam, etc.) sont reconnus par geo_tag_editor.'] = 'Эти форматы совместимы с большинством программ управления фотографиями. Существующие GPS-теги, созданные другими программами (Lightroom, digiKam и т. д.), распознаются geo_tag_editor.';
$lang['Visualisation des résultats'] = 'Просмотр результатов';
$lang['Pour visualiser les résultats sur une carte, il faut installer et activer un plugin de géolocalisation compatible avec Piwigo, comme :'] = 'Чтобы просматривать результаты на карте, необходимо установить и активировать плагин геолокации, совместимый с Piwigo, например:';
$lang['Permissions requises'] = 'Необходимые права доступа';
$lang['Les fichiers photo doivent avoir des droits en écriture.'] = 'Файлы фотографий должны иметь права на запись.';
$lang['Pour les NAS Synology, il faut donner les droits lecture et écriture au groupe'] = 'Для NAS Synology необходимо предоставить права на чтение и запись группе';
$lang['sur les répertoires concernés :'] = 'на соответствующие каталоги:';
$lang['Compatibilité des chemins'] = 'Совместимость путей';
$lang['L\'édition des tags GPS fonctionne sur les photos situées dans :'] = 'Редактирование GPS-тегов работает для фотографий, находящихся в:';
$lang['directement'] = 'напрямую';
$lang['via des liens symboliques'] = 'через символические ссылки';
$lang['Carte interactive'] = 'Интерактивная карта';
$lang['La carte utilise :'] = 'Карта использует:';
$lang['pour l\'interface de carte interactive'] = 'для интерактивного интерфейса карты';
$lang['comme fond de carte'] = 'в качестве базовой карты';
$lang['pour la recherche de lieux'] = 'для поиска мест';
$lang['Fichiers autres que JPEG'] = 'Файлы, отличные от JPEG';
$lang['Outre les JPEG, le plugin permet de géolocaliser les fichiers PNG, GIF, PDF et les vidéos (mp4, mov, webm).'] = 'Помимо JPEG, плагин позволяет геотегировать файлы PNG, GIF и PDF, а также видео (mp4, mov, webm).';
$lang['Ces formats ne permettent pas l\'écriture dans les métadonnées du fichier : les coordonnées GPS et la description sont enregistrées uniquement dans la base de données de Piwigo. Le plugin piwigo-openstreetmap n\'est pas nécessaire pour cet enregistrement, mais un plugin de cartographie est utile pour afficher les résultats.'] = 'Эти форматы не позволяют записывать данные в метаданные файла: GPS-координаты и описание сохраняются только в базе данных Piwigo. Плагин piwigo-openstreetmap для этого не требуется, но плагин карт полезен для отображения результатов.';
$lang['Pour les PDF et les vidéos, l\'éditeur affiche la miniature (image représentative) du fichier. Sans image représentative, la zone d\'aperçu reste vide.'] = 'Для PDF и видео редактор показывает миниатюру (репрезентативное изображение) файла. Без репрезентативного изображения область предпросмотра остаётся пустой.';

// ==================== FONDS DE CARTE (v2.4) ====================
$lang['Fonds de carte'] = 'Подложки карты';
$lang['Fonds de carte proposés dans l\'éditeur'] = 'Подложки, доступные в редакторе';
$lang['Cochez les fonds proposés dans l\'éditeur de géolocalisation et dans l\'onglet "Lieux personnels", puis choisissez le fond affiché par défaut. Si plusieurs fonds sont proposés, un sélecteur apparaît en haut à droite de la carte ; le dernier fond choisi par chaque utilisateur est mémorisé dans son navigateur.'] = 'Отметьте подложки, доступные в редакторе геолокации и во вкладке «Личные места», затем выберите подложку по умолчанию. Если доступно несколько подложек, в правом верхнем углу карты появляется переключатель; последняя выбранная подложка запоминается в браузере каждого пользователя.';
$lang['Proposé'] = 'Доступна';
$lang['Par défaut'] = 'По умолчанию';
$lang['Fond de carte'] = 'Подложка';
$lang['Les fonds vectoriels nécessitent WebGL dans le navigateur ; à défaut, ils sont remplacés par la carte OpenStreetMap standard.'] = 'Векторным подложкам нужен WebGL в браузере; без него они заменяются стандартной картой OpenStreetMap.';
$lang['Sélectionnez au moins un fond de carte.'] = 'Выберите хотя бы одну подложку.';
$lang['Le fond par défaut a été ajouté aux fonds proposés.'] = 'Подложка по умолчанию добавлена в число доступных.';
$lang['Vectoriel, noms en caractères latins + locaux'] = 'Векторная, названия латиницей + на местном языке';
$lang['Vectoriel, couleurs vives'] = 'Векторная, яркие цвета';
$lang['Vectoriel, gris clair épuré'] = 'Векторная, светло-серая';
$lang['Carte OpenStreetMap standard'] = 'Стандартная карта OpenStreetMap';
$lang['Style OSM France, noms en français si disponibles'] = 'Стиль OSM France, названия на французском, если есть';
$lang['Carte claire et lisible'] = 'Светлая, удобочитаемая карта';
$lang['Topographique (relief, courbes de niveau), zoom max 17'] = 'Топографическая (рельеф, горизонтали), макс. масштаб 17';
$lang['Satellite (Esri)'] = 'Спутник (Esri)';
$lang['Imagerie satellite / aérienne'] = 'Спутниковые / аэроснимки';
$lang['Satellite + noms (Esri)'] = 'Спутник + названия (Esri)';
$lang['Imagerie satellite avec frontières et noms de lieux'] = 'Спутниковые снимки с границами и названиями мест';
$lang['L\'onglet "Fonds de carte" permet de choisir les fonds proposés (OpenFreeMap, OpenStreetMap, CARTO, OpenTopoMap, satellite Esri) et celui affiché par défaut.'] = 'Вкладка «Подложки карты» позволяет выбрать доступные подложки (OpenFreeMap, OpenStreetMap, CARTO, OpenTopoMap, спутник Esri) и подложку по умолчанию.';

?>