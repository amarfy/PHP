<?php

$edad = 20;
$sueldo = 30;

if($edad > 18 && $sueldo >= 22000){
    echo " ERES mayor Debes pagar impuestos";
}elseif($edad <= 18 && $sueldo <= 22000){
    echo "Eres menor de edad no debes pagar umpuesto";
}else{
    echo "eres un jubilado paga el cafe";
}


?>