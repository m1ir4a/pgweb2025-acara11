<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- leaflet css link  -->
    <link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
    />

    <title>Web-GIS with Geoserver and Leaflet</title>

    <style>
      body {
        margin: 0;
        padding: 0;
      }
      #map {
        width: 100%;
        height: 100vh;
      }
      .legend {
        padding: 6px 8px;
        font: 14px Arial, Helvetica, sans-serif;
        background: white;
        background: rgba(255, 255, 255, 0.8);
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        border-radius: 5px;
      }
      .legend h4 {
        margin: 0 0 5px;
        color: #333;
      }
      .legend i {
        width: 18px;
        height: 18px;
        float: left;
        margin-right: 8px;
        opacity: 0.7;
      }
    </style>
  </head>

  <body>
    <div id="map"></div>

    <!-- leaflet js link  -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

    <script>
      // ===============================
      // MAP DASAR
      // ===============================
      var map = L.map("map").setView([-7.732521, 110.402376], 11);

      var osm = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "© OpenStreetMap contributors",
      }).addTo(map);

      // ===============================
      // LAYER WMS DARI GEOSERVER
      // ===============================

      // 1. ADMINISTRASIDESA_AR_25K
      var desa = L.tileLayer.wms(
        "http://localhost:8080/geoserver/pgweb/wms",
        {
          layers: "pgweb:ADMINISTRASIDESA_AR_25K",
          format: "image/png",
          transparent: true
        }
      ).addTo(map);

      // 2. JALAN_LN_25K
      var jalan = L.tileLayer.wms(
        "http://localhost:8080/geoserver/pgweb/wms",
        {
          layers: "pgweb:JALAN_LN_25K",
          format: "image/png",
          transparent: true
        }
      ).addTo(map);

      // 3. data_kecamatan
      var kecamatan = L.tileLayer.wms(
        "http://localhost:8080/geoserver/pgweb/wms",
        {
          layers: "pgweb:penduduk_sleman",
          format: "image/png",
          transparent: true
        }
      ).addTo(map);

      

      

      // ===============================
      // LAYER CONTROL
      // ===============================
      var overlayLayers = {
        "Administrasi Desa (AR_25K)": desa,
        "Jalan 25K": jalan,
        "Data Kecamatan": kecamatan
      };

      L.control.layers(null, overlayLayers).addTo(map);

      

      //https://geoportal.slemankab.go.id/geoserver/geonode/jalan_kabupaten_sleman_2023/ows
    //var wmsLayer2 = L.Geoserver.wms("https://geoportal.slemankab.go.id/geoserver/wms", {
        //layers: "geonode:jalan_kabupaten_sleman_2023",
        //transparent: true,
    //});
    //wmsLayer2.addTo(map);

      // ===============================
      // LEGEND
      // ===============================
      var legendRight = L.control({ position: "bottomright" });

legendRight.onAdd = function (map) {
  var div = L.DomUtil.create("div", "legend");

  // ----------- STYLE SCROLL ------------
  div.style.fontSize = "11px";
  div.style.padding = "6px 8px";
  div.style.maxHeight = "220px";       // batas tinggi
  div.style.overflowY = "auto";        // scroll vertikal
  div.style.background = "rgba(255,255,255,0.9)";
  div.style.boxShadow = "0 0 10px rgba(0,0,0,0.3)";
  div.style.borderRadius = "6px";
  div.style.width = "160px";           // lebar kotak
  // -------------------------------------

  // ====== JENIS JALAN ======
  div.innerHTML += "<h4 style='font-size:12px'>Jenis Jalan</h4>";

  div.innerHTML +=
    '<i style="background:#66D1C5; width:25px; height:3px; display:inline-block;"></i> Arteri<br>';
  div.innerHTML +=
    '<i style="background:#E5457A; width:25px; height:3px; display:inline-block;"></i> Kolektor<br>';
  div.innerHTML +=
    '<i style="background:#F6C04C; width:25px; height:2.5px; display:inline-block;"></i> Lain<br>';
  div.innerHTML +=
    '<i style="background:#6AD46A; width:25px; height:2.5px; display:inline-block;"></i> Lokal<br>';
  div.innerHTML +=
    '<i style="background:#D36CE5; width:25px; height:2.5px; display:inline-block;"></i> Sedang Dibangun<br>';
  div.innerHTML +=
    '<i style="border-bottom:3px solid #C5CF39; width:25px; height:1px; display:inline-block;"></i> Setapak<br>';

  // ====== ADMIN DESA ======
  div.innerHTML += "<hr>";
  div.innerHTML += "<h4 style='font-size:12px'>Administrasi Desa</h4>";

  div.innerHTML +=
    '<img width="130" src="http://localhost:8080/geoserver/pgweb/wms?' +
    'REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=pgweb:ADMINISTRASIDESA_AR_25K" /><br>';

  // ====== DATA KECAMATAN ======
  div.innerHTML += "<hr>";
  div.innerHTML += "<h4 style='font-size:12px'>Data Kecamatan</h4>";

  div.innerHTML +=
    '<img width="130" src="http://localhost:8080/geoserver/pgweb/wms?' +
    'REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=pgweb:penduduk_sleman" />';

  return div;
};

legendRight.addTo(map);

    </script>
  </body>
</html>