<?php
/**
 * User Registration - RegistryWDesign
 * Simple and efficient user registration system
 */

include 'conexion.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.html");
    exit;
}

// Get form data
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];
$telefono = $_POST['telefono'];

// Basic validation
if (empty($nombre) || empty($apellidos) || empty($correo) || empty($usuario) || empty($clave) || empty($telefono)) {
    die("All fields are required");
}

// Email validation
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

// Phone validation (8 digits)
if (!preg_match('/^[0-9]{8}$/', $telefono)) {
    die("Phone must be exactly 8 digits");
}

// Name validation (uppercase only)
if (!preg_match('/^[A-ZÁÉÍÓÚÑ ]+$/', $nombre) || !preg_match('/^[A-ZÁÉÍÓÚÑ ]+$/', $apellidos)) {
    die("Names must be in uppercase letters only");
}

// Username length
if (strlen($usuario) < 3 || strlen($usuario) > 20) {
    die("Username must be 3-20 characters");
}

// Password length
if (strlen($clave) < 6) {
    die("Password must be at least 6 characters");
}

// Check if user already exists
$check_user = mysqli_query($conexion, "SELECT id FROM usuarios WHERE usuario = '$usuario'");
if (mysqli_num_rows($check_user) > 0) {
    die("Username already exists");
}

// Check if email already exists
$check_email = mysqli_query($conexion, "SELECT id FROM usuarios WHERE correo = '$correo'");
if (mysqli_num_rows($check_email) > 0) {
    die("Email already exists");
}

// Insert new user
$insert = "INSERT INTO usuarios (nombre, apellidos, correo, usuario, clave, telefono, fecha_registro) 
           VALUES ('$nombre', '$apellidos', '$correo', '$usuario', '$clave', '$telefono', NOW())";

if (mysqli_query($conexion, $insert)) {
    echo "Registration successful! Welcome, $nombre";
    echo "<br><a href='../login.html'>Go to Login</a>";
} else {
    die("Registration failed: " . mysqli_error($conexion));
}

mysqli_close($conexion);
?>