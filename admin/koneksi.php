<?php
$host = getenv('DB_HOST') ?: 'db';   // nama service MySQL
$user = getenv('DB_USER') ?: 'reza';
$pass = getenv('DB_PASSWORD') ?: 'reza123';
$db   = getenv('DB_NAME') ?: 'kantinn';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
echo "Koneksi berhasil!";
$attempts = 0;
$max_attempts = 5;

do {
    $koneksi = mysqli_connect($host, $user, $pass, $db);
    if ($koneksi) break;
    $attempts++;
    sleep(2);
} while ($attempts < $max_attempts);

?>
