<?php 
require_once "conexion.php";
/** @var mysqli $conn */

if($_SERVER["REQUEST_METHOD"]== "POST"){
    $titulo = trim($_POST["titulo"] ?? "");
    $isbn = trim($_POST["isbn"] ?? "");
    $precio = trim($_POST["precio"] ?? "");

    $errores=[];

    if(strlen($titulo) < 4) {
        $errores[] = "El título debe tener al menos 4 caracteres";
    }

    if(strlen($isbn) < 10 ){
        $errores[] = "El ISBN debe tener al menos 10 caracteres";
    }

    $precioValidado = filter_var(
        $precio, FILTER_VALIDATE_FLOAT
    );

    if($precioValidado === false || $precioValidado < 0){
        $errores[] = "El precio no es valido";
    }

    if(!empty($errores)){
        foreach($errores as $error){
            echo $error . "<br>";
        }
    }else{
        $sql = "INSERT INTO libros(titulo, isbn, precio)
                VALUES (?, ?, ?)";
        
        $stmt = mysqli_prepare($conn,$sql);

        if (!$stmt) {
            die("Error en la consulta: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ssd",
            $titulo,
            $isbn,
            $precioValidado
        );

        if(mysqli_stmt_execute($stmt)){
            echo "Libro insertado dale otro";
        }else{
            if(mysqli_errno($conn) == 1062){
                echo "Ese ISBN ya lo registraron mi rey";
            }else {
                echo "Error: ". mysqli_error($conn);
            }
        }
        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);
?>
<br>
<a href="formulario.html">volver al formulario</a>
<a href="listar.php">Ver el listado de los datos insetados</a>