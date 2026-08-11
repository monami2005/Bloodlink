<?php
$mysqli = new mysqli('127.0.0.1', 'root', '');
if ($mysqli->connect_error) {
    die('Connect error: ' . $mysqli->connect_error);
}

$mysqli->query('CREATE DATABASE IF NOT EXISTS blood_donation');
$mysqli->select_db('blood_donation');

$sqlPath = __DIR__ . '/sql/blood_bank_database.sql';
$sql = file_get_contents($sqlPath);
$sql = str_replace("create database blood_donation; /* creating database*/", '', $sql);
$sql = str_replace('use blood_donation;', '', $sql);

if (!$mysqli->multi_query($sql)) {
    die('Import failed: ' . $mysqli->error);
}

do {
    if ($result = $mysqli->store_result()) {
        $result->free();
    }
} while ($mysqli->more_results() && $mysqli->next_result());

echo "DB_READY";
?>
