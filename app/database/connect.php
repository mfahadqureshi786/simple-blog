<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog";
    try {
        $conn = new mysqli($servername, $username, $password, $dbname);
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        die('Connection error');
    }

?>