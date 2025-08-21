<?php
include "conexion.php";

// Validar que venga el ID por GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Error: ID inválido");
}

$id = (int)$_GET['id'];

// Si enviaron el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
    $tipo = $_POST["tipo"];
    $provincia = $_POST["provincia"];
    $municipio = $_POST["municipio"];
    $barrio = $_POST["barrio"];
    $latitud = $_POST["latitud"];
    $longitud = $_POST["longitud"];
    $muertos = $_POST["muertos"];
    $heridos = $_POST["heridos"];
    $perdida = $_POST["perdida_estimada"];
    $link = $_POST["link_redes"];

    $sql = "UPDATE incidencias
            SET titulo = ?, descripcion = ?, tipo = ?, provincia = ?, municipio = ?, 
                barrio = ?, latitud = ?, longitud = ?, muertos = ?, heridos = ?, 
                perdida_estimada = ?, link_redes = ?
            WHERE id = ?";

    $params = [$titulo, $descripcion, $tipo, $provincia, $municipio, $barrio,
               $latitud, $longitud, $muertos, $heridos, $perdida, $link, $id];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {
        echo "<p style='color:green;'>Incidencia actualizada correctamente.</p>";
    }
}

// Cargar datos de la incidencia
$sql = "SELECT * FROM incidencias WHERE id = ?";
$params = [$id];
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$incidencia = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$incidencia) {
    die("No se encontró la incidencia.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Incidencia</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e0eafc, #cfdef3);
    margin: 0;
    padding: 0;
}

/* --- Contenedor principal --- */
.container {
    max-width: 650px;
    margin: 60px auto;
    background: #ffffff;
    padding: 35px 40px;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    transition: all 0.3s ease;
}

.container:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 35px rgba(0,0,0,0.18);
}

/* --- Títulos --- */
h2 {
    text-align: center;
    color: #222;
    font-size: 28px;
    margin-bottom: 25px;
}

/* --- Labels --- */
form label {
    display: block;
    margin-top: 18px;
    font-weight: 600;
    color: #555;
    font-size: 15px;
}

/* --- Inputs, textarea y select --- */
form input, form textarea, form select {
    width: 100%;
    padding: 12px 14px;
    margin-top: 6px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 15px;
    transition: all 0.2s ease;
    background-color: #f9f9f9;
}

form input:focus, form textarea:focus, form select:focus {
    border-color: #007BFF;
    box-shadow: 0 0 6px rgba(0,123,255,0.3);
    outline: none;
    background-color: #fff;
}

/* --- Botón --- */
form button {
    margin-top: 25px;
    width: 100%;
    padding: 14px;
    background: #007BFF;
    color: #fff;
    font-size: 17px;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

form button:hover {
    background: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

/* --- Alertas --- */
.alert {
    background: #d1ecf1;
    color: #0c5460;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 18px;
    text-align: center;
    font-weight: 500;
}

/* --- Textarea ajustado --- */
textarea {
    min-height: 100px;
    resize: vertical;
}

/* --- Pequeños detalles --- */
select {
    cursor: pointer;
    background-color: #f9f9f9;
}
</style>
</head>
<body>
    <h2>Editar incidencia</h2>

    <form method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?= htmlspecialchars($incidencia['titulo']) ?>"><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion"><?= htmlspecialchars($incidencia['descripcion']) ?></textarea><br><br>

        <label>Tipo:</label><br>
        <input type="text" name="tipo" value="<?= htmlspecialchars($incidencia['tipo']) ?>"><br><br>

        <label>Provincia:</label><br>
        <input type="text" name="provincia" value="<?= htmlspecialchars($incidencia['provincia']) ?>"><br><br>

        <label>Municipio:</label><br>
        <input type="text" name="municipio" value="<?= htmlspecialchars($incidencia['municipio']) ?>"><br><br>

        <label>Barrio:</label><br>
        <input type="text" name="barrio" value="<?= htmlspecialchars($incidencia['barrio']) ?>"><br><br>

        <label>Latitud:</label><br>
        <input type="text" name="latitud" value="<?= htmlspecialchars($incidencia['latitud']) ?>"><br><br>

        <label>Longitud:</label><br>
        <input type="text" name="longitud" value="<?= htmlspecialchars($incidencia['longitud']) ?>"><br><br>

        <label>Muertos:</label><br>
        <input type="number" name="muertos" value="<?= htmlspecialchars($incidencia['muertos']) ?>"><br><br>

        <label>Heridos:</label><br>
        <input type="number" name="heridos" value="<?= htmlspecialchars($incidencia['heridos']) ?>"><br><br>

        <label>Pérdida estimada (RD$):</label><br>
        <input type="number" step="0.01" name="perdida_estimada" value="<?= htmlspecialchars($incidencia['perdida_estimada']) ?>"><br><br>

        <label>Link a redes sociales:</label><br>
        <input type="text" name="link_redes" value="<?= htmlspecialchars($incidencia['link_redes']) ?>"><br><br>

        <button type="submit">Guardar cambios</button>
    </form>
</body>
</html>

