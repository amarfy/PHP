<?php 
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect(
    "localhost",
    "root",
    "1234",
    "bibliotecaHU"
);

if(!$conn){
    die("Error " . mysqli_connect_errno(). ": " . mysqli_connect_error());
}
mysqli_set_charset($conn,"utf8mb4");

?>