<?php 
include "path.php"; 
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Candal|Lora">


    <title>Login</title>
</head>

<body>
<?php include ROOT_PATH . "/app/include/header.php"; ?>
<?php include ROOT_PATH . "/app/include/messages.php"; ?>


    <div class="auth-content">
        <form method="post" action="login.php" >
            <h2>Sign In</h2>
            <?php include(ROOT_PATH . "/app/helpers/formErrors.php"); ?>
            <div>
                <label for="username">Username</label>
                <input type="text" name="username" class="text-input" value="<?php echo $username; ?>"></input>
            </div>

            <div>
                <label for="Password">Password</label>
                <input type="Password" name="password" class="text-input" value="<?php echo $password; ?>"></input>
            </div>

            <button type="submit" class="btn" name="login-btn">Log In</button>
            <p>
                Not a member? <a href="register.php">Register</a>
            </p>
        </form>
    </div>
    
    
    </div>

    <div class="footer">
        <div class="footer-content">
            <div class="footer-section about">
                <h1 class="logo-text">Fahad</h1>
                <p>Fahad is a fictional blog. Lorem ipsum dolor sit amet
                    consectetur adipisicing elit. Possimus quo at nostrum
                    ducimus tenetur blanditiis sequi quibusdam,
                    ipsa repellendus maiores molestiae ea temporibus.
                    Similique sequi ducimus quidem, aliquid tempora
                    necessitatibus?
                </p>
                <div class="contact">
                    <span><i class="fas fa-phone"> &nbsp; 123-456-789</i></span>
                    <span><i class="fas fa-envelope"> &nbsp; info@gmail.com</i></span>
                </div>
                <div class="socials">
                    <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
                    <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/"><i class="fab fa-linkedin"></i></a>

                </div>
            </div>
            <div class="footer-section links">
                <h2>Quick Links</h2>
                <ul>
                    <a href=""><li>Events</li></a>
                    <a href=""><li>Contact</li></a>
                    <a href=""><li>Mentors</li></a>
                </ul>
            </div>
            <div class="footer-section contact-form">
                <h2>Contact Us</h2>
                <form action="index.html" method="post">
                    <input type="email" name="" id="" class="text-input contact-input" placeholder="Your Email address...">
                    <textarea rows="4" name="message" class="text-input contact-input" placeholder="Message..."></textarea>
                    <button type="Submit" class="btn btn-big"><i class="fas fa-envelope"></i> Send</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 TheLogoText | Designed by Fahad
        </div>
    </div>


    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>


    <script type="text/javascript" src="../js/script.js"></script>


</body>

</html>

</html>