<?php

function getPDO() {
    $host = 'localhost';
    $port = 8889;
    $db   = 'project';
    $user = 'root';
    $pass = 'root';

    $dsnNoDb = "mysql:host=$host;port=$port;charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsnNoDb, $user, $pass, $options);

    $pdo->exec("
        CREATE DATABASE IF NOT EXISTS `$db`
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci
    ");

    $pdo->exec("USE `$db`");

    return $pdo;
}
