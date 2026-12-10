<?php
$conn = mysqli_connect("localhost", "root", "1234");
if(!$conn){
    die("Error de conexion: " . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS bibliotecaHU CHARACTER SET utf8mb4";

mysqli_query($conn,$sql);
mysqli_select_db($conn, "bibliotecaHU");

mysqli_query($conn, "DROP TABLE IF EXISTS libros");

$sql = "CREATE TABLE IF NOT EXISTS libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    precio DECIMAL(6,2) DEFAULT 0.00,
    fecha_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if(mysqli_query($conn,$sql)){
    echo "Base de datos y tabla creadas a lo bien. ";
}else{
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>