<?php
include_once 'config/Database.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
  echo "Koneksi Berhasil";
}
