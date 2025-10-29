<?php

$conn= new mysqli("localhost","root","","sistema_grafico_centro");

if(mysqli_connect_error()){
    die("Error en la conexion: ").$conn->connect_error();
}else{
    return $conn;
}

?>