<?php 
require_once "conexion.php";
/** @var mysqli $conn */

$sql = "SELECT id, titulo, isbn, precio
        FROM libros
        ORDER BY titulo";
$resultado = mysqli_query($conn, $sql);

if(!$resultado){
    die("Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de libros</title>
</head>
<body>
    <h1>Listado de libros</h1>

    <?php if(mysqli_num_rows($resultado) == 0): ?>
        <p>No hay libros registrados todavía.</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>ISBN</th>
                <th>Precio</th>
            </tr>
            <?php while($libro = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?= $libro["id"] ?></td>
                    <td><?= htmlspecialchars($libro["titulo"]) ?></td>
                    <td><?= htmlspecialchars($libro["isbn"]) ?></td>
                    <td><?= number_format($libro["precio"], 2, ",", ".") ?> €</td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>

    <br>
    <a href="formulario.html">Volver al formulario</a>
</body>
</html>
<?php
mysqli_free_result($resultado);
mysqli_close($conn);
?>