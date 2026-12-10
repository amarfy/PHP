<?php 
session_start();


$clave = [
    'admin' => '$2y$10$mkP9JY/ss9XMxsaDb1XyzOYjRYEUZXRTm.oKd.CEGf47BYXoGhadC',
    'tecnico' => '$2y$10$IRnswVXittFcjnXPrMRUguNSopuXwBjbQDv/1Y.jLKeyNgGaqxGDW'
];

$perfiles = [
    'admin' => 'administrador',
    'tecnico' => 'operador'
];

$usuario = isset($_POST['usuario']) ? $_POST['usuario'] : '';
$pass = isset($_POST['clave']) ? $_POST['clave'] : '';

if(isset($clave[$usuario]) && password_verify($pass, $clave[$usuario])){
    $_SESSION['usuario'] = $usuario;
    $_SESSION['rol'] = $perfiles[$usuario];
    header("Location: panel.php");
    exit; 
}else{
    echo "<p>Usuario o clave incorrectos.</p>";
    echo '<a href="formulario.html" Volver al formulario';
}


?>