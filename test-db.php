<?php
$serverName = "sqlserver"; // atau sesuaikan dengan nama service di docker-compose
$connectionOptions = [
    "Database" => "monolith_ci",
    "Uid" => "sa",
    "PWD" => "Rahasia123*",
    "Encrypt" => true,
    "TrustServerCertificate" => true, // ini penting!
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn) {
    echo "Koneksi ke SQL Server berhasil!";
} else {
    echo "Koneksi gagal.<br>";
    die(print_r(sqlsrv_errors(), true));
}
