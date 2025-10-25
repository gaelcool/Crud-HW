<?php
/**
 * Test Completo - RegistryWDesign
 * 
 * Script para probar todo el sistema de registro y login
 */

echo "<h1>🧪 Test Completo del Sistema RegistryWDesign</h1>";

// Test 1: Conexión a base de datos
echo "<h2>1. Test de Conexión</h2>";
include 'conexion.php';
if ($conexion) {
    echo "✅ Conexión exitosa<br>";
} else {
    echo "❌ Error de conexión<br>";
    exit;
}

// Test 2: Verificar tabla usuarios
echo "<h2>2. Test de Tabla Usuarios</h2>";
$resultado = mysqli_query($conexion, "SHOW TABLES LIKE 'usuarios'");
if (mysqli_num_rows($resultado) > 0) {
    echo "✅ Tabla 'usuarios' existe<br>";
    
    // Contar usuarios existentes
    $count = mysqli_query($conexion, "SELECT COUNT(*) as total FROM usuarios");
    $total = mysqli_fetch_assoc($count)['total'];
    echo "📊 Total de usuarios registrados: $total<br>";
} else {
    echo "❌ Tabla 'usuarios' NO existe<br>";
}

// Test 3: Simular datos de registro
echo "<h2>3. Test de Validación de Datos</h2>";
$test_data = [
    'nombre' => 'JUAN',
    'apellidos' => 'PEREZ GARCIA',
    'correo' => 'juan@test.com',
    'usuario' => 'juan123',
    'clave' => '123456',
    'telefono' => '12345678'
];

echo "Datos de prueba:<br>";
foreach ($test_data as $key => $value) {
    echo "- $key: $value<br>";
}

// Test 4: Validaciones
echo "<h2>4. Test de Validaciones</h2>";

// Email validation
if (filter_var($test_data['correo'], FILTER_VALIDATE_EMAIL)) {
    echo "✅ Email válido<br>";
} else {
    echo "❌ Email inválido<br>";
}

// Phone validation
if (preg_match('/^[0-9]{8}$/', $test_data['telefono'])) {
    echo "✅ Teléfono válido (8 dígitos)<br>";
} else {
    echo "❌ Teléfono inválido<br>";
}

// Name validation
if (preg_match('/^[A-ZÁÉÍÓÚÑ ]+$/', $test_data['nombre'])) {
    echo "✅ Nombre válido (mayúsculas)<br>";
} else {
    echo "❌ Nombre inválido<br>";
}

// Username length
if (strlen($test_data['usuario']) >= 3 && strlen($test_data['usuario']) <= 20) {
    echo "✅ Usuario válido (3-20 caracteres)<br>";
} else {
    echo "❌ Usuario inválido<br>";
}

// Password length
if (strlen($test_data['clave']) >= 6) {
    echo "✅ Contraseña válida (mínimo 6 caracteres)<br>";
} else {
    echo "❌ Contraseña inválida<br>";
}

// Test 5: Verificar si usuario ya existe
echo "<h2>5. Test de Usuario Existente</h2>";
$consulta = "SELECT id FROM usuarios WHERE usuario = '{$test_data['usuario']}'";
$resultado = mysqli_query($conexion, $consulta);
if (mysqli_num_rows($resultado) > 0) {
    echo "⚠️ Usuario '{$test_data['usuario']}' ya existe<br>";
} else {
    echo "✅ Usuario '{$test_data['usuario']}' disponible<br>";
}

// Test 6: Verificar si email ya existe
echo "<h2>6. Test de Email Existente</h2>";
$consulta = "SELECT id FROM usuarios WHERE correo = '{$test_data['correo']}'";
$resultado = mysqli_query($conexion, $consulta);
if (mysqli_num_rows($resultado) > 0) {
    echo "⚠️ Email '{$test_data['correo']}' ya existe<br>";
} else {
    echo "✅ Email '{$test_data['correo']}' disponible<br>";
}

echo "<hr>";
echo "<h2>🔗 Enlaces de Prueba:</h2>";
echo "<a href='check_table.php'>🔍 Validar Estructura de Tabla</a><br>";
echo "<a href='../register.html'>📝 Formulario de Registro</a><br>";
echo "<a href='../login.html'>🔐 Formulario de Login</a><br>";

mysqli_close($conexion);
?>
