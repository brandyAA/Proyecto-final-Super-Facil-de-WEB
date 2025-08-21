<?php
session_start();


include 'conexion.php';

// Traer incidencias existentes
$sql = "
SELECT id,
       titulo,
       descripcion,
       tipo,
       provincia,
       municipio,
       barrio,
       latitud,
       longitud,
       fecha AS fecha_ocurrencia,
       link_redes,
       muertos,
       heridos,
       perdida_estimada
FROM incidencias
";

$incidencias = [];
$sql = "SELECT * FROM incidencias";
$stmt = sqlsrv_query($conn, $sql);

if($stmt !== false){
    while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
        $fecha = isset($row['fecha']) && $row['fecha'] instanceof DateTime
            ? $row['fecha']->format('d/m/Y H:i') : "Sin fecha";

        $incidencias[] = [
            "id" => $row['id'],
            "titulo"      => $row['titulo'],
            "descripcion" => $row['descripcion'],
            "tipo"        => $row['tipo'] ?? "No especificado",
            "provincia"   => $row['provincia'] ?? "No especificado",
            "municipio"   => $row['municipio'] ?? "No especificado",
            "barrio"      => $row['barrio'] ?? "No especificado",
            "latitud"     => $row['latitud'],
            "longitud"    => $row['longitud'],
            "muertos"     => $row['muertos'] ?? 0,
            "heridos"     => $row['heridos'] ?? 0,
            "perdida"     => $row['perdida_estimada'] ?? 0,
            "link"        => $row['link_redes'] ?? "",
            "fecha_ocurrencia" => $fecha
        ];
    }
}

$incidencias_json = json_encode($incidencias, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mapa de Incidencias</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<style>
body { font-family:'Segoe UI', Arial,sans-serif; margin:0; background:#f4f6f9; }
header { background:#1e3c72; color:white; padding:15px; text-align:center; font-size:20px; font-weight:bold; box-shadow:0 2px 5px rgba(0,0,0,0.2);}
#map { height:75vh; width:100%; }
a { color:white; text-decoration:none; }
a:hover { text-decoration:underline; }
#filtros { padding:10px; background:white; box-shadow:0 2px 4px rgba(0,0,0,0.2); display:flex; gap:10px; justify-content:center; }
#filtros select { padding:8px; border:1px solid #ccc; border-radius:6px; }
.popup-card { font-size:14px; line-height:1.4em; }
.popup-card h3 { margin:0 0 5px 0; font-size:16px; color:#b30000; }
.popup-card p { margin:2px 0; }
.popup-label { font-weight:bold; color:#333; }
#btnNuevaIncidencia {
    position:absolute; top:180px; right:20px; z-index:1500;
    background:linear-gradient(90deg,#1e3c72,#2a5298);
    color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer;
    font-weight:bold; font-size:14px; box-shadow:0 3px 6px rgba(0,0,0,0.3);
}
#btnNuevaIncidencia:hover { transform:scale(1.05); background:linear-gradient(90deg,#2a5298,#1e3c72); }

#modalIncidencia {
    display:none; position:fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:2000;
}
#modalIncidencia .contenido {
    background:white; padding:25px; border-radius:12px; width:450px; position:relative; max-height:95vh; overflow-y:auto;
}
#modalIncidencia h2 { margin-top:0; font-size:18px; color:#1e3c72; text-align:center; }
#modalIncidencia input, #modalIncidencia textarea, #modalIncidencia select { width:100%; margin:6px 0; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
#modalIncidencia button[type="submit"] { background:#1e3c72; color:white; border:none; padding:12px; border-radius:8px; font-weight:bold; cursor:pointer; width:100%; margin-top:10px; }
#cerrarModal { position:absolute; top:10px; right:10px; cursor:pointer; background:#e74c3c; color:white; border:none; border-radius:50%; width:28px; height:28px; font-weight:bold; }
#btnUbicacion { background:#27ae60; color:white; border:none; padding:8px; border-radius:6px; cursor:pointer; font-size:12px; margin-top:5px; }
#btnUbicacion:hover { background:#219150; }
</style>
</head>
<body>

<header>
<h1>Mapa de Incidencias</h1>
<a href="logout.php">Cerrar sesión</a>
</header>

<!-- Filtros -->
<div id="filtros">
    <select id="filtroProvincia">
        <option value="">-- Todas las provincias --</option>
        <option value="Distrito Nacional">Distrito Nacional</option>
        <option value="Santo Domingo">Santo Domingo</option>
        <option value="Santiago">Santiago</option>
    </select>
    <select id="filtroTipo">
        <option value="">-- Todos los tipos --</option>
        <option value="Accidente">Accidente</option>
        <option value="Pelea">Pelea</option>
        <option value="Robo">Robo</option>
        <option value="Desastre">Desastre</option>
    </select>
    <select id="filtroFecha">
        <option value="">-- Todas las fechas --</option>
        <option value="24h">Últimas 24 horas</option>
    </select>
</div>

<div id="map"></div>
<button id="btnNuevaIncidencia">Registrar Nueva Incidencia</button>

<!-- Modal -->
<div id="modalIncidencia">
<div class="contenido">
<button id="cerrarModal">X</button>
<h2>Registrar Incidencia</h2>
<form id="formIncidencia">
<input type="text" name="titulo" placeholder="Título" required>
<textarea name="descripcion" placeholder="Descripción detallada" required></textarea>
<input type="datetime-local" name="fecha" required>

<label>Provincia:</label>
<select name="provincia" required>
<option value="">Seleccione...</option>
<option value="Distrito Nacional">Distrito Nacional</option>
<option value="Santo Domingo">Santo Domingo</option>
<option value="Santiago">Santiago</option>
</select>

<label>Tipo de incidencia:</label>
<select name="tipo">
  <option value="">Seleccione...</option>
  <option value="Accidente">Accidente</option>
  <option value="Pelea">Pelea</option>
  <option value="Robo">Robo</option>
  <option value="Desastre">Desastre</option>
</select>

<label>Municipio:</label>
<input type="text" name="municipio" placeholder="Municipio" required>
<label>Barrio:</label>
<input type="text" name="barrio" placeholder="Barrio">

<label>Coordenadas:</label>
<input type="number" step="any" name="latitud" id="latitud" placeholder="Latitud" required>
<input type="number" step="any" name="longitud" id="longitud" placeholder="Longitud" required>
<button type="button" id="btnUbicacion">Usar mi ubicación</button>

<input type="number" name="muertos" placeholder="Muertos" value="0" min="0">
<input type="number" name="heridos" placeholder="Heridos" value="0" min="0">
<input type="number" step="0.01" name="perdida_estimado" placeholder="Pérdida estimada en RD$" value="0">
<input type="text" name="link_redes" placeholder="Link redes sociales (opcional)">
<button type="submit">Guardar Incidencia</button>
</form>
</div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>




var map = L.map('map').setView([18.7357, -70.1627], 7);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:'&copy; OpenStreetMap contributors'
}).addTo(map);

var incidencias = <?= $incidencias_json ?>;
var markers = [];

// Iconos personalizados según tipo
var iconos = {
    "Accidente": L.icon({ iconUrl: 'icons/accidente.png', iconSize:[32,32] }),
    "Pelea": L.icon({ iconUrl: 'icons/pelea.png', iconSize:[32,32] }),
    "Robo": L.icon({ iconUrl: 'icons/robo.png', iconSize:[32,32] }),
    "Desastre": L.icon({ iconUrl: 'icons/desastre.png', iconSize:[32,32] }),
    "default": L.icon({ iconUrl: 'icons/default.png', iconSize:[32,32] })
};

// Función para agregar marcador
function agregarMarcador(inc){
    let popup = `<div class="popup-card">
        <h3>${inc.titulo}</h3>
        <p><span class="popup-label">Tipo:</span> ${inc.tipo}</p>
        <p><span class="popup-label">Provincia:</span> ${inc.provincia}</p>
        <p><span class="popup-label">Municipio:</span> ${inc.municipio}</p>
        <p><span class="popup-label">Barrio:</span> ${inc.barrio}</p>
        <p><span class="popup-label">Fecha:</span> ${inc.fecha_ocurrencia}</p>
        <p><span class="popup-label">Muertos:</span> ${inc.muertos}</p>
        <p><span class="popup-label">Heridos:</span> ${inc.heridos}</p>
        <p><span class="popup-label">Pérdida estimada:</span> RD$ ${inc.perdida}</p>
        ${inc.link ? `<p><a href="${inc.link}" target="_blank">Ver en redes</a></p>` : ""}


        <div style="margin-top:10px; display:flex; gap:8px;">
           <a href="editar.php?id=${inc.id}" class="btn btn-sm btn-warning">✏️ Editar</a>
<a href="eliminar.php?id=${inc.id}" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esta incidencia?')">🗑️ Eliminar</a>

         </div>

    </div>
    </div>`;


    // Seleccionamos el icono según tipo
    let icono = iconos[inc.tipo] || iconos["default"];
    let marker = L.marker([parseFloat(inc.latitud), parseFloat(inc.longitud)], {icon: icono})
                  .addTo(map)
                  .bindPopup(popup);

    markers.push({marker, inc});
}

// Función para cargar marcadores con filtros
function cargarMarcadores(){
    markers.forEach(m => map.removeLayer(m.marker));
    markers = [];

    let provincia = document.getElementById("filtroProvincia").value;
    let tipo = document.getElementById("filtroTipo").value;
    let fecha = document.getElementById("filtroFecha").value;
    let ahora = Math.floor(Date.now() / 1000);

    incidencias.forEach(inc=>{
        let cumpleProvincia = (!provincia || inc.provincia === provincia);
        let cumpleTipo = (!tipo || inc.tipo === tipo);
        let cumpleFecha = true;
        if(fecha === "24h"){
            cumpleFecha = (ahora - inc.fecha_timestamp <= 86400);
        }
        if(cumpleProvincia && cumpleTipo && cumpleFecha){
            agregarMarcador(inc);
        }
    });
}

// Cargar todos al inicio
cargarMarcadores();

// Filtros
document.getElementById("filtroProvincia").addEventListener("change", cargarMarcadores);
document.getElementById("filtroTipo").addEventListener("change", cargarMarcadores);
document.getElementById("filtroFecha").addEventListener("change", cargarMarcadores);

// Modal y ubicación
document.getElementById("btnNuevaIncidencia").onclick = ()=>{ document.getElementById("modalIncidencia").style.display="flex"; }
document.getElementById("cerrarModal").onclick = ()=>{ document.getElementById("modalIncidencia").style.display="none"; }
window.onclick = e => { if(e.target.id=="modalIncidencia") e.target.style.display="none"; }

document.getElementById("btnUbicacion").onclick = ()=>{
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(pos=>{
            document.getElementById("latitud").value = pos.coords.latitude.toFixed(6);
            document.getElementById("longitud").value = pos.coords.longitude.toFixed(6);
        }, ()=> alert("No se pudo obtener la ubicación"));
    } else { alert("Geolocalización no soportada"); }
};

// Guardar nueva incidencia
document.getElementById("formIncidencia").onsubmit = function(e){
    e.preventDefault();
    let formData = new FormData(this);
    fetch("guardar_incidencia.php", { method:"POST", body:formData })
    .then(res => res.json())
    .then(data=>{
        if(data.success){
            incidencias.push(data.incidencia);
            cargarMarcadores();
            alert("Incidencia guardada ✅");
            document.getElementById("modalIncidencia").style.display="none";
            this.reset();
        } else {
            alert("Error: " + data.message);
        }
    }).catch(err=> console.error(err));
};

</script>
</body>
</html>
