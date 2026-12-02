<?php
session_start();
session_unset();
session_destroy();
echo"Session eliminada. <a href='pagina2.php'>Volver a pagina 2 para comprobarlo</a>";


?>