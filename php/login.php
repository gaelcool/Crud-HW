<?php
/**
 * User Login - RegistryWDesign
 * Simple and efficient user authentication
 */

session_start();
include 'conexion.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.html");
    exit;
}

// Get form data
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

// Basic validation
if (empty($usuario) || empty($clave)) {
    die("Username and password are required");
}

// Find user in database
$query = "SELECT id, usuario, clave, nombre, apellidos, correo, telefono, fecha_registro 
          FROM usuarios WHERE usuario = '$usuario'";

$result = mysqli_query($conexion, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("User not found");
}

$user_data = mysqli_fetch_assoc($result);

// Verify password
if ($clave !== $user_data['clave']) {
    die("Incorrect password");
}

// Login successful - create session
$_SESSION['usuario_id'] = $user_data['id'];
$_SESSION['usuario'] = $user_data['usuario'];
$_SESSION['nombre'] = $user_data['nombre'];
$_SESSION['apellidos'] = $user_data['apellidos'];
$_SESSION['correo'] = $user_data['correo'];
$_SESSION['telefono'] = $user_data['telefono'];
$_SESSION['fecha_registro'] = $user_data['fecha_registro'];
$_SESSION['login_time'] = time();

// Redirect to dashboard
header("Location: ../dashboard.php");
exit;
?>