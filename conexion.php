<?php
    $conn = mysql_connect("localhost", "root", "", "bdemsad34");

    if (!$conn){
        die("error de conezion" . mysql_connect_error());
    }
    echo "Conexion exitosa";

?>