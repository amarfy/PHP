<?php

$numero1 = 15;
$numero2 = 300;
$numero3 = 45;

if($numero1 >= $numero2 && $numero1 >= $numero3){
    $mayor = $numero1;
}elseif($numero2 >= $numero1 && $numero2 >= $numero3){
    $mayor  = $numero2;
}else{
    $mayor = $numero3;
}

echo "El numero mayor \n $mayor";

?>