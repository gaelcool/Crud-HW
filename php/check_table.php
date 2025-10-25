<?php
/**
 * Table Structure Check - RegistryWDesign
 * 
 * Validates that the 'usuarios' table has the correct structure
 * for the RegistryWDesign system to work properly.
 */

include 'conexion.php';

// Expected table structure
$expected_structure = [
    'id' => 'int',
    'nombre' => 'varchar',
    'apellidos' => 'varchar', 
    'correo' => 'varchar',
    'usuario' => 'varchar',
    'clave' => 'varchar',
    'telefono' => 'varchar',
    'fecha_registro' => 'timestamp'
];

echo "<h2>🔍 Table Structure Validation</h2>";

// Check if table exists
$table_check = mysqli_query($conexion, "SHOW TABLES LIKE 'usuarios'");
if (mysqli_num_rows($table_check) == 0) {
    echo "❌ Table 'usuarios' does not exist<br>";
    echo "<strong>Required SQL:</strong><br>";
   /*  echo "<pre>";
    echo "CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    clave VARCHAR(50) NOT NULL,
    telefono VARCHAR(8) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP */
    
    exit;
}

echo "✅ Table 'usuarios' exists<br>";

// Get actual table structure
$structure = mysqli_query($conexion, "DESCRIBE usuarios");
$actual_fields = [];

while ($field = mysqli_fetch_assoc($structure)) {
    $actual_fields[$field['Field']] = $field['Type'];
}

// Validate each expected field
$missing_fields = [];
$incorrect_fields = [];

foreach ($expected_structure as $field_name => $expected_type) {
    if (!isset($actual_fields[$field_name])) {
        $missing_fields[] = $field_name;
    } elseif (strpos($actual_fields[$field_name], $expected_type) === false) {
        $incorrect_fields[] = $field_name . " (expected: $expected_type, actual: " . $actual_fields[$field_name] . ")";
    }
}

// Report results
if (empty($missing_fields) && empty($incorrect_fields)) {
    echo "✅ Table structure is correct!<br>";
    echo "✅ All required fields are present and properly typed<br>";
} else {
    if (!empty($missing_fields)) {
        echo "❌ Missing fields: " . implode(', ', $missing_fields) . "<br>";
    }
    if (!empty($incorrect_fields)) {
        echo "❌ Incorrect field types: " . implode(', ', $incorrect_fields) . "<br>";
    }
}

// Show current structure
echo "<h3>Current Table Structure:</h3>";
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";

$structure = mysqli_query($conexion, "DESCRIBE usuarios");
while ($field = mysqli_fetch_assoc($structure)) {
    echo "<tr>";
    echo "<td>" . $field['Field'] . "</td>";
    echo "<td>" . $field['Type'] . "</td>";
    echo "<td>" . $field['Null'] . "</td>";
    echo "<td>" . $field['Key'] . "</td>";
    echo "<td>" . $field['Default'] . "</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($conexion);
?>
