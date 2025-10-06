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
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/45.0.0/ckeditor5.css" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Candal|Lora">


    <title>Admin Section - Add Users</title>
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
                <h2 class="page-title">Edit User</h2>
                <?php include ROOT_PATH . "/app/helpers/formErrors.php"; ?>
                <form action="edit.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <div>
                        <label for="username">Username</label>
                        <input type="text" name="username" class="text-input" value="<?php echo $username; ?>"></input>
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input type="email" name="email" class="text-input" value="<?php echo $email; ?>"></input>
                    </div>
                    <div>
                        <label for="password">New Password</label>
                        <input type="password" name="password" class="text-input" value=""></input>
                    </div>
                    <div>
                        <label for="password-confirmation">Password Confirmation</label>
                        <input type="password" name="password-confirmation" class="text-input" value="<?php echo $password_confirmation;?>"></input>
                    </div>
                    <div>
                    <label>Admin Previledge
                        <?php if ($isAdmin == 1): ?>
                            <input type="checkbox" name="isAdmin" checked>
                        <?php else: ?>
                            <input type="checkbox" name="isAdmin">           
                        <?php endif; ?>
                        </label>
                    </div>

                    <div>
                        <button type="submit" name="update-user" class="btn btn-big">Update User</button>
                    </div>
                </form>
            </div>
        </div>

    </div>



    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
   
    <script type="text/javascript" src="<?php echo BASE_URL . '/assets/js/script.js' ?>"></script>


</body>

</html>

</html>