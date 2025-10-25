<?php     

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
include "conexion.php";

/* <!-- Final revision, this just defines the variables in index.html -->
 */

$nombre    = trim($_POST['nombre'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$correo    = trim($_POST['correo'] ?? '');
$usuario   = trim($_POST['usuario'] ?? '');
$clave     = $_POST['clave'] ?? '';
$telefono  = trim($_POST['telefono'] ?? '');

//verificar si el usuario o correo ya existen

$verificar_usuario = mysqli_query($conexion, "SELECT id FROM usuarios WHERE usuario = '$usuario'");
if (mysqli_num_rows($verificar_usuario) > 0) {
    echo json_encode(['success' => false, 'message' => 'Este usuario ya existe']);
    exit;
}

$verificar_correo = mysqli_query($conexion, "SELECT id FROM usuarios WHERE correo = '$correo'");
if (mysqli_num_rows($verificar_correo) > 0) {
    echo json_encode(['success' => false, 'message' => 'Este correo ya está registrado']);
    exit;
}

//insertar datos a la bd

$insertar = "INSERT INTO usuarios(nombre, apellidos, correo, usuario, clave, telefono)
 VALUES ('$nombre', '$apellidos', '$correo', '$usuario', '$clave', '$telefono')";


//Insertar consulta a bd y definir si fue exitosa o no
$resultado = mysqli_query($conexion, $insertar);

if (!$resultado) {
    echo json_encode(['success' => false, 'message' => 'Error al registrar el usuario']);
} else {
    echo json_encode(['success' => true, 'message' => 'Usuario registrado exitosamente']);
}

mysqli_close($conexion);
?>




<!-- This works rn -->