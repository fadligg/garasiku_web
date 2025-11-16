<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "bengkel_sari_indah";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if($db->connect_error) {
    echo "koneksi database rusak";
    die("error!");
}
?>