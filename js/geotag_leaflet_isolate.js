// À charger juste après Leaflet (et MapLibre) : range notre Leaflet 1.9.4 dans window.GeoTagLeaflet et
// rend window.L à l'éventuel autre plugin ou thème qui utilise Leaflet (osm_map, piwigo-openstreetmap...).
if (typeof L !== "undefined" && typeof L.noConflict === "function") {
  window.GeoTagLeaflet = L.noConflict();
}
