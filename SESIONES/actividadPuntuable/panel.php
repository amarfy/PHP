<?php 
session_start();

if(isset($_SESSION['usuario'])){
    echo '<h1>Bienvenido: ' . htmlspecialchars($_SESSION['usuario']) .'</h1>';
    echo '<p>Rol: ' . htmlspecialchars($_SESSION['rol']) . '</p>';
    echo '<a href="admin.php">zona de administradores</a><br>';
    echo '<a href="logout.php">Cerrar session</a>';
    
}else{
    header("Location: formulario.html");

}
?>
