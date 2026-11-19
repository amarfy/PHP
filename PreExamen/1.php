<?php
$media = $_POST["media"]  ?? 0;
$ingreso = $_POST["ingreso"] ?? 0;
$todo_aprobado = isset($_POST["todo_aprobado"]);
$discapacidad = isset($_POST["discapacidad"]);

$opcionA = $media >= 9 && $ingreso <24000 && $todo_aprobado;
$opcionB = $media >= 9.5 && $todo_aprobado;
$opcionC = $discapacidad && $media >=7;

if($opcionA || $opcionB || $opcionC){
    echo "Beca concedida";
}else{
    echo "Beca Denegada";
}

?>