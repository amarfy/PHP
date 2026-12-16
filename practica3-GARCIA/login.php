<?php 

session_start();
$operadores = [
    "adminfw" => password_hash("fw1234", PASSWORD_DEFAULT),
    "guardia" => password_hash("red5678", PASSWORD_DEFAULT)
];

$operador = trim($_POST["operador"] ?? "");
$clave = $_POST["clave"] ?? "";

if(isset($operadores[$operador]) && password_verify($clave,$operadores[$operador])){
    $_SESSION["operador"] = $operadores[$operador];

    header("Location: cortafuegos.php");
    exit;
}else{
    echo "<h2>Error: usuario o contraseña incorrecta</h2>";
    echo '<a href="acceso.html">Volver al inicio</a>';
}


?>