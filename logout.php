<?php
include 'path.php';
include ROOT_PATH . '/app/database/db.php';
session_destroy();
header("location: " . BASE_URL . "/index.php");
exit();

?>