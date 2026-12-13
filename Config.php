<?php
// Datos de tu base de datos en Hostinger (hPanel → Bases de datos → Administración)
$host    = 'localhost';
$dbname  = 'u686747992_tienda';   // CAMBIA: nombre de tu base de datos
$usuario = 'u686747992_abel';    // CAMBIA: usuario de la base de datos
$clave   = 'Skyl4nder';       // CAMBIA: contraseña del usuario

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('No se pudo conectar a la base de datos. Revisa los datos en config.php.');
}
