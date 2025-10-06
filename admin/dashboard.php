<?php
include "../path.php";
include ROOT_PATH . '/app/database/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo BASE_URL . '/assets/css/style.css' ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL . '/assets/css/admin.css' ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Candal|Lora">


    <title>Admin Section - Add Posts</title>
</head>

<body>
    <?php include ROOT_PATH . '/app/include/adminHeader.php'; ?>
    <div class="admin-wrapper">
        <?php include ROOT_PATH . '/app/include/adminSidebar.php'; ?>
        <div class="admin-content">
            <div class="content">
                <h2 class="page-title">Dashboard</h2>
                <?php include ROOT_PATH . "/app/include/messages.php"; ?>
            </div>
        </div>

    </div>



    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="<?php echo BASE_URL . '/assets/js/script.js' ?>"></script>


</body>

</html>

</html>