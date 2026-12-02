<?php
session_start();

// Datos simulados (normalmente vienen de una BD; la contraseña es 'alumno1')
$usuario_valido = "alumno1";
$hash_guardado  = '$2y$10$KI194DkBcyfIIywNfK80V.riZyZWESd/ebhAq.6/8dVXencjYqCAm';

// Solo procesar si el formulario se envió por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario    = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if ($usuario === $usuario_valido && password_verify($contrasena, $hash_guardado)) {
        session_regenerate_id(true); // Previene fijación de sesión
        $_SESSION['autenticado'] = true;
        $_SESSION['usuario']     = $usuario_valido;
        $_SESSION['rol']         = 'editor';
        echo "Credenciales correctas. Sesión guardada.";
        exit();
    } else {
        echo "Credenciales incorrectas.";
    }
}
?>