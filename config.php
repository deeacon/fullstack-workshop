<?php
if (PHP_SAPI === 'cli-server') {
    // on your computer (through the tunnel)
    $host = '127.0.0.1;port=3307';
} else {
    // on the college server
    $host = 'localhost';
}

$db      = 'np03cs4a250163';
$user    = 'np03cs4a250163';
$pass    = 'y7thxZSiPnw2yA';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";