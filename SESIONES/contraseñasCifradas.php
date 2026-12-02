<?php
$cifrada_hash = password_hash('root', PASSWORD_DEFAULT);
echo "La contraseña 'root' hasheada es: $cifrada_hash<br>";


echo "<hr>";

$cifrada_otro_numero = password_hash('root', PASSWORD_DEFAULT);
echo "La misma contraseña pero cambiada del hash es: $cifrada_otro_numero<br>";
?>




