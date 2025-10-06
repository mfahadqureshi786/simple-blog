<?php
include "../../path.php";
include ROOT_PATH . '/app/controllers/user.php';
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


    <title>Admin Section - Manage Users</title>
</head>

<body>
    <?php include ROOT_PATH . '/app/include/adminHeader.php'; ?>
    <?php include ROOT_PATH . "/app/include/messages.php"; ?>


    <div class="admin-wrapper">
    <?php include ROOT_PATH . '/app/include/adminSidebar.php'; ?>    
        <div class="admin-content">
            <div class="button-group">
                <a href="<?php echo BASE_URL . '/admin/users/create.php' ?>" class="btn btn-big">Add Users</a>
                <a href="<?php echo BASE_URL . '/admin/users/index.php' ?>" class="btn btn-big">Manage Users</a>
            </div>
            <div class="content">
                <h2 class="page-title">Manage Users</h2>
                <?php include ROOT_PATH . "/app/include/messages.php"; ?>
                <table>
                    <thead>
                        <th>SN</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th colspan="2">Action</th>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $key => $user): ?>
                        <tr>
                            <td><?php echo $key + 1; ?></td>
                            <td><?php echo $user['username']; ?></td>
                            <td><?php echo $user['admin'] ?'Admin':'User'; ?></td>
                            <td>
                                <a href="<?php echo BASE_URL . '/admin/users/edit.php?id='.$user['id'] ?>" class="edit">edit</a>
                                <a href="<?php echo BASE_URL . '/admin/users/edit.php?del_id='.$user['id'] ?>" class="delete">delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>


    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="<?php echo BASE_URL . '/assets/js/script.js' ?>"></script>


</body>

</html>

</html>