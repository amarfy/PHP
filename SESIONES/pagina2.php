<?php

session_start();


if(isset($_SESSION['usuario'])){
    echo "hola, " . htmlspecialchars($_SESSION['usuario']) . "<br>";
    echo "Visitas en esta session: " . $_SESSION['visitas'];

}else{
    echo"No hay session iniciada";
}
?>

<br><a href="pagina3.php">Cerrar session</a>

