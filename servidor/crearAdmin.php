<?php

// Crear la primera cuenta desde la consola, después de importar admin_roles.sql.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/conexionDB.php';

echo 'Nombre de usuario: ';
$nombre = trim(fgets(STDIN));
echo 'Contraseña (visible al escribir): ';
$contrasena = rtrim(fgets(STDIN), "\r\n");

if ($nombre === '' || $contrasena === '') {
    exit("Rellena el nombre y la contraseña.\n");
}

$conexion = (new Conexion())->conectar();
$consulta = $conexion->prepare(
    'INSERT INTO USUARIOS (nombre_usuario, contrasena_hash, es_admin) VALUES (?, ?, TRUE)'
);
$consulta->execute([$nombre, password_hash($contrasena, PASSWORD_DEFAULT)]);
echo "Administrador creado.\n";
