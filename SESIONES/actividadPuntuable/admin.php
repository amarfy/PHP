<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: formulario.html");
    exit();
}

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'administrador') {
    http_response_code(403);
    echo '<p>Acceso denegado: no tienes permisos suficientes.</p>';
    echo '<a href="panel.php">Volver al panel</a>';
    exit();
}

echo '<h1>Panel de administración</h1>';
echo '<p>BIENVENIDO AL PANEL CRITICO DEL SERVIDOR: ' . htmlspecialchars($_SESSION['usuario']) . '</p>';
echo '<a href="panel.php">Volver al panel</a>';
?>