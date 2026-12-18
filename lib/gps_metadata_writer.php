<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

/**
 * GPS Metadata Writer - PHP pur, sans exiftool ni Imagick
 *
 * GPS (EXIF) : le segment APP1 "Exif" est modifié octet par octet. Seuls le
 * répertoire GPS et le pointeur qui y mène changent ; toutes les autres balises
 * (objectif, numéros de série, MakerNotes, vignette...) sont recopiées telles
 * quelles, aux mêmes positions. Remplace la bibliothèque PEL (jusqu'en 2.4a),
 * qui réécrivait tout le bloc EXIF et perdait les balises qu'elle ne
 * connaissait pas (LensModel, LensSpecification, BodySerialNumber...).
 *
 * Description (IPTC Caption-Abstract) : segment APP13, voir plus bas.
 */

class GPSMetadataWriter
{
  // Taille en octets d'une composante, par type TIFF
  private static $type_sizes = array(
    1 => 1, 2 => 1, 3 => 2, 4 => 4, 5 => 8, 6 => 1, 7 => 1,
    8 => 2, 9 => 4, 10 => 8, 11 => 4, 12 => 8, 13 => 4
  );

  const TAG_EXIF_IFD    = 0x8769;
  const TAG_GPS_IFD     = 0x8825;
  const TAG_INTEROP_IFD = 0xA005;
  const TAG_THUMB_OFF   = 0x0201;
  const TAG_THUMB_LEN   = 0x0202;

  // Ordre des octets du bloc TIFF en cours de traitement
  private $le = false;

  /**
   * Écrit les coordonnées GPS dans les métadonnées EXIF.
   * Les autres balises GPS déjà présentes (heure, direction...) sont conservées,
   * comme l'altitude si aucune n'est fournie.
   */
  public function writeGPS($image_path, $latitude, $longitude, $altitude = null)
  {
    try {
      $jpeg = $this->readJpeg($image_path);
      $app1 = $this->findExifApp1($jpeg);

      $new_gps = $this->buildGpsValues($latitude, $longitude, $altitude);

      if ($app1 === null) {
        // Pas d'EXIF : bloc TIFF minimal (IFD0 avec le seul pointeur GPS)
        $this->le = false;
        $tiff = "MM\x00\x2A" . $this->p32(8);
        $ifd0_entries = array(self::TAG_GPS_IFD => $this->p16(self::TAG_GPS_IFD) . $this->p16(4) . $this->p32(1) . $this->p32(26));
        $tiff .= $this->packRawIfd($ifd0_entries, 0);
        $tiff .= $this->buildIfd($this->gpsEntries($new_gps, array()), 26);
        $new_jpeg = $this->insertExifApp1($jpeg, $tiff);
      } else {
        $tiff = $app1['tiff'];
        $ifd0_off = $this->initTiff($tiff);
        $ifd0 = $this->readRawIfd($tiff, $ifd0_off);

        $old_entries = array();
        $old_gps_off = null;
        if (isset($ifd0['entries'][self::TAG_GPS_IFD])) {
          $old_gps_off = $this->u32($ifd0['entries'][self::TAG_GPS_IFD], 8);
          $old_entries = $this->readGpsEntries($tiff, $old_gps_off);
        }

        // Ancien répertoire GPS en fin de bloc (cas d'un enregistrement précédent) :
        // on le remplace au lieu d'accumuler des copies à chaque enregistrement.
        if ($old_gps_off !== null && $this->isRemovableTail($tiff, $ifd0_off, $old_gps_off)) {
          $tiff = substr($tiff, 0, $old_gps_off);
        }
        $tiff = $this->padEven($tiff);

        $gps_entries = $this->gpsEntries($new_gps, $old_entries);

        if ($old_gps_off !== null) {
          // Le pointeur existe : on le fait pointer vers le nouveau répertoire
          $gps_off = strlen($tiff);
          $tiff .= $this->buildIfd($gps_entries, $gps_off);
          $tiff = $this->patchIfd0GpsPointer($tiff, $ifd0_off, $gps_off);
        } else {
          // Pas de pointeur : IFD0 recopié en fin de bloc avec une entrée de plus.
          // Les valeurs gardent leurs positions, donc aucun autre décalage ne change.
          $new_ifd0_off = strlen($tiff);
          $entries = $ifd0['entries'];
          $ifd0_size = 2 + 12 * (count($entries) + 1) + 4;
          $gps_off = $new_ifd0_off + $ifd0_size;
          $entries[self::TAG_GPS_IFD] = $this->p16(self::TAG_GPS_IFD) . $this->p16(4) . $this->p32(1) . $this->p32($gps_off);
          $tiff .= $this->packRawIfd($entries, $ifd0['next']);
          $tiff .= $this->buildIfd($gps_entries, $gps_off);
          $tiff = substr($tiff, 0, 4) . $this->p32($new_ifd0_off) . substr($tiff, 8);
        }

        $new_jpeg = $this->replaceExifApp1($jpeg, $app1, $tiff);
      }

      $this->writeFileSafely($image_path, $new_jpeg);
      return array('success' => true);

    } catch (\Throwable $e) {
      return array('success' => false, 'error' => 'EXIF error: ' . $e->getMessage());
    }
  }

  /**
   * Supprime les coordonnées GPS : retire le pointeur GPS de l'IFD0 (et le
   * répertoire GPS s'il est en fin de bloc). Le reste de l'EXIF est inchangé.
   */
  public function removeGPS($image_path)
  {
    try {
      $jpeg = $this->readJpeg($image_path);
      $app1 = $this->findExifApp1($jpeg);
      if ($app1 === null) {
        return array('success' => true);
      }

      $tiff = $app1['tiff'];
      $ifd0_off = $this->initTiff($tiff);
      $ifd0 = $this->readRawIfd($tiff, $ifd0_off);

      if (!isset($ifd0['entries'][self::TAG_GPS_IFD])) {
        return array('success' => true);
      }

      $gps_off = $this->u32($ifd0['entries'][self::TAG_GPS_IFD], 8);
      $removable = $this->isRemovableTail($tiff, $ifd0_off, $gps_off);

      // IFD0 réécrit à sa place avec une entrée de moins ; les 12 octets libérés
      // à la fin sont mis à zéro.
      $entries = $ifd0['entries'];
      unset($entries[self::TAG_GPS_IFD]);
      $old_size = 2 + 12 * count($ifd0['entries']) + 4;
      $block = $this->packRawIfd($entries, $ifd0['next']);
      $block .= str_repeat("\x00", $old_size - strlen($block));
      $tiff = substr($tiff, 0, $ifd0_off) . $block . substr($tiff, $ifd0_off + $old_size);

      if ($removable) {
        $tiff = substr($tiff, 0, $gps_off);
      }

      $this->writeFileSafely($image_path, $this->replaceExifApp1($jpeg, $app1, $tiff));
      return array('success' => true);

    } catch (\Throwable $e) {
      return array('success' => false, 'error' => 'EXIF error: ' . $e->getMessage());
    }
  }

  //========================================================================
  // GPS : valeurs
  //========================================================================

  /**
   * Valeurs GPS à écrire, encodées dans l'ordre des octets du fichier au
   * moment de buildIfd() (closures appelées plus tard).
   */
  private function buildGpsValues($latitude, $longitude, $altitude)
  {
    $values = array(
      'lat_ref' => $latitude >= 0 ? 'N' : 'S',
      'lat'     => $this->decimalToDMS(abs($latitude)),
      'lon_ref' => $longitude >= 0 ? 'E' : 'W',
      'lon'     => $this->decimalToDMS(abs($longitude)),
      'alt'     => null
    );
    if ($altitude !== null) {
      $values['alt'] = array($altitude >= 0 ? 0 : 1, (int)round(abs($altitude) * 100));
    }
    return $values;
  }

  /**
   * Entrées du nouveau répertoire GPS : [tag => [type, nombre, octets]].
   * Part des entrées existantes et remplace celles qu'on écrit.
   */
  private function gpsEntries($v, $old_entries)
  {
    $entries = $old_entries;

    if (!isset($entries[0x0000])) {
      $entries[0x0000] = array(1, 4, "\x02\x02\x00\x00"); // GPSVersionID
    }
    $entries[0x0001] = array(2, 2, $v['lat_ref'] . "\x00");
    $entries[0x0002] = array(5, 3, $this->dmsRational($v['lat']));
    $entries[0x0003] = array(2, 2, $v['lon_ref'] . "\x00");
    $entries[0x0004] = array(5, 3, $this->dmsRational($v['lon']));
    if ($v['alt'] !== null) {
      $entries[0x0005] = array(1, 1, chr($v['alt'][0]));
      $entries[0x0006] = array(5, 1, $this->p32($v['alt'][1]) . $this->p32(100));
    }
    return $entries;
  }

  private function dmsRational($dms)
  {
    return $this->p32($dms[0]) . $this->p32(1)
         . $this->p32($dms[1]) . $this->p32(1)
         . $this->p32($dms[2]) . $this->p32(1000);
  }

  /**
   * Degrés décimaux -> [degrés, minutes, millièmes de seconde] entiers
   */
  private function decimalToDMS($decimal)
  {
    $degrees = (int)floor($decimal);
    $minutes_decimal = ($decimal - $degrees) * 60;
    $minutes = (int)floor($minutes_decimal);
    $millisec = (int)round(($minutes_decimal - $minutes) * 60000);

    // Arrondi à 60 secondes : report sur les minutes, puis sur les degrés
    if ($millisec >= 60000) {
      $millisec -= 60000;
      $minutes++;
    }
    if ($minutes >= 60) {
      $minutes -= 60;
      $degrees++;
    }
    return array($degrees, $minutes, $millisec);
  }

  //========================================================================
  // JPEG : segments
  //========================================================================

  private function readJpeg($image_path)
  {
    $data = @file_get_contents($image_path);
    if ($data === false) {
      throw new Exception('Cannot read image file');
    }
    if (substr($data, 0, 2) !== "\xFF\xD8") {
      throw new Exception('Not a valid JPEG file');
    }
    return $data;
  }

  /**
   * Premier segment APP1 "Exif" avant les données image.
   * @return array|null ['pos' => début du segment, 'len' => longueur totale, 'tiff' => bloc TIFF]
   */
  private function findExifApp1($jpeg)
  {
    $pos = 2;
    $len = strlen($jpeg);
    while ($pos + 4 <= $len && ord($jpeg[$pos]) === 0xFF) {
      $marker = ord($jpeg[$pos + 1]);
      if ($marker === 0xDA || $marker === 0xD9) {
        break;
      }
      if ($marker === 0xFF) { // octet de remplissage
        $pos++;
        continue;
      }
      $seg_len = unpack('n', substr($jpeg, $pos + 2, 2))[1];
      if ($seg_len < 2 || $pos + 2 + $seg_len > $len) {
        throw new Exception('Corrupted JPEG segment');
      }
      if ($marker === 0xE1 && substr($jpeg, $pos + 4, 6) === "Exif\x00\x00") {
        return array(
          'pos'  => $pos,
          'len'  => 2 + $seg_len,
          'tiff' => substr($jpeg, $pos + 10, $seg_len - 8)
        );
      }
      $pos += 2 + $seg_len;
    }
    return null;
  }

  private function buildExifApp1($tiff)
  {
    $seg_len = 2 + 6 + strlen($tiff);
    if ($seg_len > 0xFFFF) {
      throw new Exception('EXIF block too large');
    }
    return "\xFF\xE1" . pack('n', $seg_len) . "Exif\x00\x00" . $tiff;
  }

  private function replaceExifApp1($jpeg, $app1, $tiff)
  {
    return substr($jpeg, 0, $app1['pos'])
         . $this->buildExifApp1($tiff)
         . substr($jpeg, $app1['pos'] + $app1['len']);
  }

  /**
   * Nouveau segment EXIF : après SOI, et après l'APP0 (JFIF) s'il suit SOI.
   */
  private function insertExifApp1($jpeg, $tiff)
  {
    $pos = 2;
    if (substr($jpeg, 2, 2) === "\xFF\xE0" && strlen($jpeg) >= 6) {
      $pos = 4 + unpack('n', substr($jpeg, 4, 2))[1];
    }
    return substr($jpeg, 0, $pos) . $this->buildExifApp1($tiff) . substr($jpeg, $pos);
  }

  /**
   * Écrit dans un fichier temporaire du même dossier puis le renomme :
   * l'original n'est jamais laissé à moitié écrit.
   */
  private function writeFileSafely($image_path, $data)
  {
    $tmp = $image_path . '.geotag_tmp';
    if (@file_put_contents($tmp, $data) !== strlen($data)) {
      @unlink($tmp);
      throw new Exception('Cannot write image file');
    }
    $perms = @fileperms($image_path);
    if ($perms !== false) {
      @chmod($tmp, $perms & 0777);
    }
    if (!@rename($tmp, $image_path)) {
      @unlink($tmp);
      throw new Exception('Cannot replace image file');
    }
    clearstatcache(true, $image_path);
  }

  //========================================================================
  // TIFF : lecture / écriture des répertoires (IFD)
  //========================================================================

  /**
   * Lit l'en-tête TIFF, fixe l'ordre des octets, renvoie la position de l'IFD0
   */
  private function initTiff($tiff)
  {
    if (strlen($tiff) < 8) {
      throw new Exception('EXIF block too short');
    }
    $order = substr($tiff, 0, 2);
    if ($order === 'II') {
      $this->le = true;
    } elseif ($order === 'MM') {
      $this->le = false;
    } else {
      throw new Exception('Unknown EXIF byte order');
    }
    if ($this->u16($tiff, 2) !== 42) {
      throw new Exception('Invalid TIFF header');
    }
    $off = $this->u32($tiff, 4);
    if ($off < 8) {
      throw new Exception('Invalid IFD0 offset');
    }
    return $off;
  }

  /**
   * Lit un IFD : entrées brutes de 12 octets indexées par balise, et le
   * pointeur vers l'IFD suivant.
   */
  private function readRawIfd($tiff, $off)
  {
    $len = strlen($tiff);
    if ($off + 2 > $len) {
      throw new Exception('IFD out of bounds');
    }
    $n = $this->u16($tiff, $off);
    if ($off + 2 + 12 * $n + 4 > $len) {
      throw new Exception('IFD out of bounds');
    }
    $entries = array();
    for ($i = 0; $i < $n; $i++) {
      $raw = substr($tiff, $off + 2 + 12 * $i, 12);
      $entries[$this->u16($raw, 0)] = $raw;
    }
    return array('entries' => $entries, 'next' => $this->u32($tiff, $off + 2 + 12 * $n));
  }

  /**
   * Taille et position (absolue) de la valeur d'une entrée brute ; position
   * null si la valeur tient dans l'entrée (4 octets ou moins).
   */
  private function entryValue($raw)
  {
    $type = $this->u16($raw, 2);
    $count = $this->u32($raw, 4);
    $unit = isset(self::$type_sizes[$type]) ? self::$type_sizes[$type] : 1;
    $size = $unit * $count;
    return array($type, $count, $size, $size > 4 ? $this->u32($raw, 8) : null);
  }

  /**
   * Entrées d'un répertoire GPS existant, au format de gpsEntries(). Un
   * répertoire illisible est ignoré (remplacé par un nouveau).
   */
  private function readGpsEntries($tiff, $off)
  {
    try {
      $ifd = $this->readRawIfd($tiff, $off);
    } catch (Exception $e) {
      return array();
    }
    $entries = array();
    foreach ($ifd['entries'] as $tag => $raw) {
      list($type, $count, $size, $value_off) = $this->entryValue($raw);
      if ($value_off === null) {
        $bytes = substr($raw, 8, $size);
      } elseif ($value_off + $size <= strlen($tiff)) {
        $bytes = substr($tiff, $value_off, $size);
      } else {
        continue;
      }
      $entries[$tag] = array($type, $count, $bytes);
    }
    return $entries;
  }

  /**
   * Construit un IFD placé à la position $base : entrées triées par balise,
   * valeurs de plus de 4 octets rangées juste après.
   */
  private function buildIfd($entries, $base)
  {
    ksort($entries);
    $n = count($entries);
    $data_off = $base + 2 + 12 * $n + 4;
    $dir = $this->p16($n);
    $data = '';
    foreach ($entries as $tag => $e) {
      list($type, $count, $bytes) = $e;
      $dir .= $this->p16($tag) . $this->p16($type) . $this->p32($count);
      if (strlen($bytes) <= 4) {
        $dir .= str_pad($bytes, 4, "\x00");
      } else {
        $dir .= $this->p32($data_off + strlen($data));
        $data .= $bytes;
        if (strlen($data) % 2) {
          $data .= "\x00";
        }
      }
    }
    return $dir . $this->p32(0) . $data;
  }

  /**
   * IFD à partir d'entrées brutes de 12 octets (valeurs non déplacées)
   */
  private function packRawIfd($entries, $next)
  {
    ksort($entries);
    return $this->p16(count($entries)) . implode('', $entries) . $this->p32($next);
  }

  private function patchIfd0GpsPointer($tiff, $ifd0_off, $gps_off)
  {
    $n = $this->u16($tiff, $ifd0_off);
    for ($i = 0; $i < $n; $i++) {
      $p = $ifd0_off + 2 + 12 * $i;
      if ($this->u16($tiff, $p) === self::TAG_GPS_IFD) {
        return substr($tiff, 0, $p + 8) . $this->p32($gps_off) . substr($tiff, $p + 12);
      }
    }
    throw new Exception('GPS pointer not found');
  }

  /**
   * Vrai si tout ce qui suit $gps_off dans le bloc TIFF n'appartient qu'au
   * répertoire GPS : aucune autre structure (IFD, valeur, vignette) n'y est
   * rangée, on peut donc couper le bloc à cet endroit.
   */
  private function isRemovableTail($tiff, $ifd0_off, $gps_off)
  {
    $len = strlen($tiff);
    if ($gps_off < 8 || $gps_off >= $len) {
      return false;
    }
    try {
      $todo = array($ifd0_off);
      $seen = array();
      while (!empty($todo)) {
        $off = array_pop($todo);
        if ($off === 0 || isset($seen[$off])) {
          continue;
        }
        $seen[$off] = true;
        $ifd = $this->readRawIfd($tiff, $off);
        if ($off + 2 + 12 * count($ifd['entries']) + 4 > $gps_off) {
          return false;
        }
        $thumb_off = null;
        $thumb_len = 0;
        foreach ($ifd['entries'] as $tag => $raw) {
          if ($tag === self::TAG_GPS_IFD) {
            continue;
          }
          if ($tag === self::TAG_EXIF_IFD || $tag === self::TAG_INTEROP_IFD) {
            $todo[] = $this->u32($raw, 8);
            continue;
          }
          if ($tag === self::TAG_THUMB_OFF) {
            $thumb_off = $this->u32($raw, 8);
          } elseif ($tag === self::TAG_THUMB_LEN) {
            $thumb_len = $this->u32($raw, 8);
          }
          list(, , $size, $value_off) = $this->entryValue($raw);
          if ($value_off !== null && $value_off + $size > $gps_off) {
            return false;
          }
        }
        if ($thumb_off !== null && $thumb_off + $thumb_len > $gps_off) {
          return false;
        }
        if ($ifd['next']) {
          $todo[] = $ifd['next'];
        }
      }
    } catch (Exception $e) {
      return false;
    }
    return true;
  }

  private function padEven($s)
  {
    return (strlen($s) % 2) ? $s . "\x00" : $s;
  }

  // Lecture / écriture d'entiers dans l'ordre des octets du fichier
  private function u16($s, $o)
  {
    return unpack($this->le ? 'v' : 'n', substr($s, $o, 2))[1];
  }

  private function u32($s, $o)
  {
    return unpack($this->le ? 'V' : 'N', substr($s, $o, 4))[1];
  }

  private function p16($v)
  {
    return pack($this->le ? 'v' : 'n', $v);
  }

  private function p32($v)
  {
    return pack($this->le ? 'V' : 'N', $v);
  }

  //========================================================================
  // SECTION IPTC - Gestion de la description (Caption-Abstract)
  // PHP pur - sans dépendance Imagick ou ImageMagick CLI
  //
  // Seule la ressource IPTC (8BIM 0x0404) du segment APP13 "Photoshop 3.0" est
  // remplacée, à sa place. Les autres ressources Photoshop (résolution, vignette...)
  // sont conservées, le condensé IPTC (0x0425) est recalculé s'il existe, et un
  // APP13 nouveau est placé après les segments APPn de tête (JFIF, Exif, XMP).
  // Logique reprise de face_tag_editor/lib/jpeg_segments.php (copie autonome).
  //========================================================================

  /**
   * Écrit la description IPTC (Caption-Abstract, tag 2#120) dans l'image
   *
   * @param string $image_path Chemin vers l'image
   * @param string|null $description Description à écrire (null ou vide pour supprimer)
   * @return array ['success' => bool, 'error' => string|null]
   */
  public function writeDescription($image_path, $description = null)
  {
    try {
      $jpeg = $this->readJpeg($image_path);
      $j = $this->parseJpegSegments($jpeg);

      $ps_index = $this->findSegment($jpeg, $j['segs'], 0xED, self::PS_ID);
      $ps = array('res' => array(), 'tail' => '');
      if ($ps_index >= 0) {
        $ps = $this->parsePhotoshop($this->segmentPayload($jpeg, $j['segs'][$ps_index]));
        if ($ps === null) {
          throw new Exception('Photoshop APP13 segment not readable');
        }
      }

      $existing_iptc = false;
      foreach ($ps['res'] as $r) {
        if ($r['id'] === 0x0404) {
          $existing_iptc = $r['data'];
          break;
        }
      }

      $iptc_data = ($existing_iptc !== false && strlen($existing_iptc) > 0)
                  ? $this->parseIptcProfile($existing_iptc)
                  : array();

      if ($description !== null && strlen(trim($description)) > 0) {
        $iptc_data['2#120'] = trim($description);
      } else {
        unset($iptc_data['2#120']);
      }

      $new_iptc = $this->buildIptcProfile($iptc_data);

      // Remplacer la ressource IPTC à sa place (ou l'ajouter)
      $found = false;
      foreach ($ps['res'] as $k => $r) {
        if ($r['id'] === 0x0404) {
          $ps['res'][$k]['data'] = $new_iptc;
          $found = true;
        }
      }
      if (!$found) {
        $ps['res'][] = array('id' => 0x0404, 'name' => "\x00\x00", 'data' => $new_iptc);
      }
      // Condensé IPTC (0x0425 = MD5 des données IPTC) : recalculé s'il existe, sinon les
      // outils (exiftool, Lightroom...) considéreraient l'IPTC comme modifié par un tiers.
      foreach ($ps['res'] as $k => $r) {
        if ($r['id'] === 0x0425) {
          $ps['res'][$k]['data'] = md5($new_iptc, true);
        }
      }

      $ps_payload = $this->buildPhotoshop($ps);
      if (strlen($ps_payload) > 65533) {
        throw new Exception('IPTC block too large');
      }
      $app13 = "\xFF\xED" . pack('n', 2 + strlen($ps_payload)) . $ps_payload;

      // Point d'insertion d'un APP13 absent : après les segments APPn et COM de tête
      $insert_at = 0;
      foreach ($j['segs'] as $s) {
        if (!(($s['m'] >= 0xE0 && $s['m'] <= 0xEF) || $s['m'] === 0xFE)) {
          break;
        }
        $insert_at++;
      }

      $out = substr($jpeg, 0, 2);
      $count = count($j['segs']);
      for ($i = 0; $i <= $count; $i++) {
        if ($i === $insert_at && $ps_index < 0) {
          $out .= $app13;
        }
        if ($i === $count) {
          break;
        }
        $s = $j['segs'][$i];
        $out .= ($i === $ps_index) ? $app13 : substr($jpeg, $s['s'], $s['e'] - $s['s']);
      }
      $out .= substr($jpeg, $j['sos']);

      // Vérification : structure relisible et image (à partir de SOS) identique
      $check = $this->parseJpegSegments($out);
      if (substr($out, $check['sos']) !== substr($jpeg, $j['sos'])) {
        throw new Exception('JPEG rewrite verification failed');
      }

      $this->writeFileSafely($image_path, $out);
      return array('success' => true);

    } catch (\Throwable $e) {
      error_log('geo_tag_editor: writeDescription - ' . $e->getMessage());
      return array('success' => false, 'error' => 'IPTC error: ' . $e->getMessage());
    }
  }

  const PS_ID = "Photoshop 3.0\x00";

  /**
   * Découpe un JPEG en segments jusqu'au marqueur SOS.
   * @return array ['segs' => [[m, s (début), e (fin), p (charge utile)]...], 'sos' => position de SOS]
   */
  private function parseJpegSegments($d)
  {
    $n = strlen($d);
    if ($n < 4 || substr($d, 0, 2) !== "\xFF\xD8") {
      throw new Exception('Not a valid JPEG file');
    }
    $segs = array();
    $o = 2;
    while ($o < $n) {
      if ($d[$o] !== "\xFF") {
        break;
      }
      while ($o < $n && $d[$o] === "\xFF") {
        $o++; // octets de bourrage
      }
      if ($o >= $n) {
        break;
      }
      $m = ord($d[$o]);
      $start = $o - 1;
      $o++;
      if ($m === 0xDA) {
        return array('segs' => $segs, 'sos' => $start);
      }
      if ($m === 0x01 || ($m >= 0xD0 && $m <= 0xD8)) {
        $segs[] = array('m' => $m, 's' => $start, 'e' => $o, 'p' => $o);
        continue;
      }
      if ($o + 2 > $n) {
        break;
      }
      $len = (ord($d[$o]) << 8) | ord($d[$o + 1]);
      if ($len < 2 || $o + $len > $n) {
        break;
      }
      $segs[] = array('m' => $m, 's' => $start, 'e' => $o + $len, 'p' => $o + 2);
      $o += $len;
    }
    throw new Exception('JPEG structure not supported');
  }

  private function segmentPayload($d, $seg)
  {
    return substr($d, $seg['p'], $seg['e'] - $seg['p']);
  }

  /** Index du premier segment de ce marqueur dont la charge utile commence par $prefix, ou -1 */
  private function findSegment($d, $segs, $marker, $prefix)
  {
    $l = strlen($prefix);
    foreach ($segs as $i => $s) {
      if ($s['m'] === $marker && substr($d, $s['p'], $l) === $prefix) {
        return $i;
      }
    }
    return -1;
  }

  /** Ressources 8BIM d'un segment APP13 "Photoshop 3.0", ou null si illisible */
  private function parsePhotoshop($payload)
  {
    $l = strlen(self::PS_ID);
    if (substr($payload, 0, $l) !== self::PS_ID) {
      return null;
    }
    $o = $l;
    $n = strlen($payload);
    $res = array();
    while ($o + 12 <= $n && substr($payload, $o, 4) === '8BIM') {
      $id = unpack('n', substr($payload, $o + 4, 2))[1];
      $namelen = 1 + ord($payload[$o + 6]);
      if ($namelen % 2) {
        $namelen++;
      }
      $p = $o + 6 + $namelen;
      if ($p + 4 > $n) {
        return null;
      }
      $size = unpack('N', substr($payload, $p, 4))[1];
      $p += 4;
      if ($p + $size > $n) {
        return null;
      }
      $res[] = array('id' => $id, 'name' => substr($payload, $o + 6, $namelen), 'data' => substr($payload, $p, $size));
      $o = $p + $size + ($size % 2);
    }
    return array('res' => $res, 'tail' => substr($payload, min($o, $n)));
  }

  private function buildPhotoshop($ps)
  {
    $out = self::PS_ID;
    foreach ($ps['res'] as $r) {
      $out .= '8BIM' . pack('n', $r['id']) . $r['name'] . pack('N', strlen($r['data'])) . $r['data'];
      if (strlen($r['data']) % 2) {
        $out .= "\x00";
      }
    }
    return $out . $ps['tail'];
  }

  //========================================================================
  // SECTION IPTC - Parse / Build (inchangé)
  //========================================================================

  /**
   * Parse un profil IPTC binaire en tableau associatif
   * Format: 0x1C + record + tag + size (2 bytes big-endian) + value
   *
   * @param string $binary Données binaires du profil IPTC
   * @return array Tableau associatif [record#tag => value]
   */
  private function parseIptcProfile($binary)
  {
    $data = array();
    $pos = 0;
    $len = strlen($binary);

    while ($pos < $len) {
      if (ord($binary[$pos]) != 0x1C) {
        $pos++;
        continue;
      }

      if ($pos + 4 >= $len) break;

      $record = ord($binary[$pos + 1]);
      $tag    = ord($binary[$pos + 2]);
      $size   = (ord($binary[$pos + 3]) << 8) | ord($binary[$pos + 4]);

      if ($pos + 5 + $size > $len) break;

      $value = substr($binary, $pos + 5, $size);
      $key   = sprintf('%d#%03d', $record, $tag);

      // Keywords (2#025) peuvent être multiples
      if ($key == '2#025') {
        if (!isset($data[$key])) {
          $data[$key] = array();
        }
        $data[$key][] = $value;
      } else {
        $data[$key] = $value;
      }

      $pos += 5 + $size;
    }

    return $data;
  }

  /**
   * Construit un profil IPTC binaire à partir d'un tableau associatif
   *
   * @param array $data Tableau associatif [record#tag => value]
   * @return string Données binaires du profil IPTC
   */
  private function buildIptcProfile($data)
  {
    $binary = '';

    // Envelope Record (1#000) - Version du format
    if (!isset($data['1#000'])) {
      $data['1#000'] = pack('n', 4);
    }
    $val = $data['1#000'];
    $binary .= chr(0x1C) . chr(1) . chr(0) . pack('n', strlen($val)) . $val;

    // Envelope Record (1#090) - Marqueur UTF-8
    if (!isset($data['1#090'])) {
      $data['1#090'] = "\x1B%G";
    }
    $val = $data['1#090'];
    $binary .= chr(0x1C) . chr(1) . chr(90) . pack('n', strlen($val)) . $val;

    // Application Record (2#000) - Version
    if (!isset($data['2#000'])) {
      $data['2#000'] = pack('n', 4);
    }
    $val = $data['2#000'];
    $binary .= chr(0x1C) . chr(2) . chr(0) . pack('n', strlen($val)) . $val;

    // Autres tags (description, keywords, etc.)
    foreach ($data as $key => $value) {
      if ($key === '1#000' || $key === '1#090' || $key === '2#000') {
        continue;
      }

      list($record, $tag) = explode('#', $key);
      $record = intval($record);
      $tag    = intval($tag);

      $values = is_array($value) ? $value : array($value);

      foreach ($values as $val) {
        $size    = strlen($val);
        $binary .= chr(0x1C);
        $binary .= chr($record);
        $binary .= chr($tag);
        $binary .= pack('n', $size);
        $binary .= $val;
      }
    }

    return $binary;
  }
}
?>