<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo      = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $tipo        = !empty($_POST['tipo']) ? trim($_POST['tipo']) : null;
    $provincia   = !empty($_POST['provincia']) ? trim($_POST['provincia']) : null;
    $municipio   = !empty($_POST['municipio']) ? trim($_POST['municipio']) : null;
    $barrio      = !empty($_POST['barrio']) ? trim($_POST['barrio']) : null;

    $latitud  = $_POST['latitud'] ?? null;
    $longitud = $_POST['longitud'] ?? null;

    $muertos          = !empty($_POST['muertos']) ? intval($_POST['muertos']) : 0;
    $heridos          = !empty($_POST['heridos']) ? intval($_POST['heridos']) : 0;
    $perdida_estimada = !empty($_POST['perdida_estimada']) ? floatval($_POST['perdida_estimada']) : 0;

    $link_redes = trim($_POST['link_redes'] ?? '');

    if(empty($titulo) || empty($descripcion) || $latitud === null || $longitud === null){
        echo json_encode([
            "success" => false,
            "message" => "Título, descripción, latitud y longitud son obligatorios"
        ]);
        exit;
    }

    $sql = "INSERT INTO incidencias
        (fecha, titulo, descripcion, tipo, provincia, municipio, barrio,
         latitud, longitud, muertos, heridos, perdida_estimada, link_redes)
        VALUES (GETDATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $params = [
        $titulo,
        $descripcion,
        $tipo,
        $provincia,
        $municipio,
        $barrio,
        $latitud,
        $longitud,
        $muertos,
        $heridos,
        $perdida_estimada,
        $link_redes
    ];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if($stmt === false){
        echo "<pre>Error de SQL:\n";
        print_r(sqlsrv_errors());
        echo "</pre>";
        exit;
    }

    echo json_encode([
        "success" => true,
        "incidencia" => [
            "titulo"      => $titulo,
            "descripcion" => $descripcion,
            "tipo"        => $tipo ?? "No especificado",
            "provincia"   => $provincia ?? "No especificado",
            "municipio"   => $municipio ?? "No especificado",
            "barrio"      => $barrio ?? "No especificado",
            "latitud"     => $latitud,
            "longitud"    => $longitud,
            "muertos"     => $muertos,
            "heridos"     => $heridos,
            "perdida_estimada" => $perdida_estimada,
            "link_redes"  => $link_redes,
            "fecha_ocurrencia" => date("d/m/Y H:i")
        ]
    ]);
}
?>