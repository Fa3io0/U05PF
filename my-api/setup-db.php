<?php

// Configuración de la base de datos
$host = '127.0.0.1';
$port = 3306;
$dbname = 'laravel';
$username = 'root';
$password = '';

try {
    // Conectar a MySQL
    $pdo = new PDO("mysql:host=$host;port=$port", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear base de datos
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    
    // Seleccionar base de datos
    $pdo->exec("USE $dbname");
    
    // Leer el archivo SQL
    $sql = file_get_contents(__DIR__ . '/setup-database.sql');
    
    // Ejecutar cada statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
            echo "✓ " . substr($statement, 0, 50) . "...\n";
        }
    }
    
    echo "\n✓ Base de datos creada exitosamente!\n";
    
} catch (PDOException $e) {
    die("❌ Error: " . $e->getMessage() . "\n");
}
