<?php
  if($_SERVER['REQUEST_METHOD']== 'POST'){
        if(filter_has_var(INPUT_POST, 'pizzas')){
            $pizzas = $_POST['pizzas'];
            if($pizzas){
                echo "Has seleccionado varias pizzas: <br>";
                foreach($pizzas as $pizza){
                    echo "$pizza <br>";
                }
            }
            else{
                echo "No has seleccionado ninguna pizza pizza.<br>";
            }
        }
    }


 foreach ($_POST as $nombre => $valor  ){
    if($nombre ==='pizzas') continue;
   echo $nombre . " : " . $valor . "<br>";
    }
  

?>
