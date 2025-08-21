<?php
include "conexion.php";

$id = $_GET['id'] ?? 0;

if($id){
    $sql = "DELETE FROM incidencias WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    echo "<script>alert('Incidencia eliminada 🗑️'); window.location='index.php';</script>";
} else {
    echo "ID inválido";
}
?>