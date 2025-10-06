<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog";

    $conn = new MySQLi($servername, $username, $password, $dbname);
    // check connection for errors
    if ($conn->connect_error) {
        die("Database Connection failed: " . $conn->connect_error);
    } else {
        // echo "Connected successfully</br>";
    }


?>