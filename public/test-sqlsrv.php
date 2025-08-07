<?php
$serverName = "ci_sqlserver"; // ini nama service di docker-compose
$connectionOptions = [
    "Database" => "monolith_ci", // ganti sesuai database kamu
    "Uid" => "SA",
    "PWD" => "Rahasia123*"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn) {
    echo "✅ Koneksi ke SQL Server berhasil!";
} else {
    echo "❌ Gagal koneksi:<br>";
    die(print_r(sqlsrv_errors(), true));
}
