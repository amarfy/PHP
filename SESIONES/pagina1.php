<?php

session_start();

$_SESSION['usuario'] = 'amapy';

if(isset($_SESSION['visitas'])){
    $_SESSION['visitas'] = $_SESSION['visitas'] + 1;

}else{
    $_SESSION['visitas'] = 1;
}

?>

<p>Datos guardados en la sesion</p>
<a href="pagina2.php">Ir a la pagina siguiente</a>