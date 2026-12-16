<?php 
session_start();

if(!isset($_SESSION["operador"])){
    header("Location: acceso.hmtl");
    exit;
}


require_once "bd.php";
/** @var mysqli $conexion */

$sql = "SELECT * FROM reglas ORDER BY puerto ASC";

$resultado = mysqli_query($conexion,$sql);


if(!$resultado){
    die("Error al ver las reglas " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Formulario</title>
    <link rel='stylesheet' href='main.css'>
</head>
<body>
    <h1>Reglas del firewall</h1>
    <table border="1">
        <tr>
            <th>Numero</th>
            <th>IP</th>
            <th>Puerto</th>
            <th>Protocolo</th>
            <th>Accion</th>
        </tr>

        <?php 
        while($fila = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>". $fila['num_regla'] . "</td>";
            echo "<td>" . htmlspecialchars($fila['ip_orgien']) . "</td>";
            echo "<td>". $fila['puerto'] . "</td>";
            echo "<td>". $fila['protocolo'] . "</td>";
            echo "<td>" . ($fila['permitir'] ? "PERMITIR" : "BLOQUEAR") . "</td";
            echo "</tr>";
        }
?>
</table>

<p>Total de reglas: <?php echo mysqli_num_rows($resultado); ?></p>
<h2>Añadir Reglas</h2>
<form action="guardar_regla.php" method="$_POST">
    IP: <input type="text" name="ip_origen" required><br><br>
    Puerto: <input type="number" name="puerto" required><br><br>
    Protocolo : <select name="protocolo">
        <option value="TCP">TCP</option>
        <option value="UDP">UDP</option>
    </select><br><br>


    Accion: <select name="permitir">
        <option value="1">PERMITIR</option>
        <option value="2">BLOQUEAR</option>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>

<a href="logout.php">Cerrar sesion</a>

</body>
</html>


<?php 
mysqli_free_result($resultado);
mysqli_close($conexion);

?>
