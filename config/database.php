<?php

$host = 'localhost';
$port = '5432';
$dbname = 'crud_postgresql';
$username = 'postgres';
$password = '123';

try {

    $conexion = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $username,
        $password
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}