<?php include "path.php"; ?>
<?php include ROOT_PATH . '/app/controllers/user.php';?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Candal|Lora">
    <title>Register</title>
</head>

<body>
<?php include ROOT_PATH . "/app/include/header.php"; ?>

    <div class="auth-content">

        <form method="post" action="register.php" >
            <h2>Register</h2>
            <?php include(ROOT_PATH . "/app/helpers/formErrors.php"); ?>

            <div>
                <label for="username">Username</label>
                <input type="text" name="username" class="text-input" value="<?php echo $username; ?>"></input>
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" name="email" class="text-input" value="<?php echo $email; ?>"></input>
            </div>
            <div>
                <label for="Password">Password</label>
                <input type="password" name="password" class="text-input" value="<?php echo $password; ?>"></input>
            </div>
    
            <div>
                <label for="password-confirmation">Password Confirmation</label>
                <input type="password" name="password-confirmation" class="text-input" value="<?php echo $password_confirmation; ?>"></input>
            </div>
    
    
            <button type="submit" class="btn" name="register-btn">Register</button>
            <p>
                Not a member? <a href="register.php">Register</a>
            </p>
        </form>
    </div>
    
    
    </div>

    <?php include ROOT_PATH . "/app/include/footer.php" ; ?>  


    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>


    <script type="text/javascript" src="../js/script.js"></script>


</body>

</html>