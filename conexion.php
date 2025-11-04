<?php

$conex = mysqli_connect("localhost", "root", "", "parvularia1");

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>