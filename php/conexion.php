<?php
// Database connection
$conexion = mysqli_connect("localhost", "root", "", "bd_pruepa");

if (!$conexion) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set charset for proper text handling
mysqli_set_charset($conexion, "utf8");
?>