<?php
$host = "sql213.infinityfree.com";
$dbname = "if0_43561976_malo";
$username = "if0_43561976";
$password = "bYEOwYiNe5";

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, $username, $password, $opciones);
    
} catch (PDOException $e) {
    die("Error de conexión con la base de datos. Inténtalo más tarde.");
}
?>