<?php

// Host
$databaseHost = 'localhost';

// Nama database
$databaseName = 'simrs';

// Username MySQL
$databaseUsername = 'root';

// Password MySQL
$databasePassword = '';

// Membuat koneksi
$mysqli = mysqli_connect(
    $databaseHost,
    $databaseUsername,
    $databasePassword,
    $databaseName
);
?>