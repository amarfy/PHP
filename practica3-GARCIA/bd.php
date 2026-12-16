<?php 

mysqli_report(MYSQLI_REPORT_OFF);

$conexion = mysqli_connect(
    "localhost",
    "root",
    "1234",
    "seguridad"
);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_errno() . " - " . mysqli_connect_error());
}

if (!mysqli_set_charset($conexion, "utf8mb4")) {
    die("Error al configurar utf8mb4: " . mysqli_error($conexion));
}

echo "Conexion hecha"


?>