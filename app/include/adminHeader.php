<header>
        <div class="logo">
            <a href="<?php echo BASE_URL . '/index.php' ?> ">
            <h1 class="logo-text"><span>TheLogoText</span></h1>
            </a>
        </div>
        <i class="fa fa-bars menu-toggle"></i>
        <ul class="nav">
            <li><a href="<?php echo BASE_URL . '/index.php' ?> ">Home</a></li>
            <?php if (isset($_SESSION['id'])): ?>

                <li><a href="#"><i class="fa fa-user"></i>
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                        <i class="fa fa-chevron-down"></i></a>
                    <ul>
                        <li><a href="#">Dashboard</a></li>
                        <li><a href="<?php echo BASE_URL . '/logout.php' ?>" class="logout">Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="<?php echo BASE_URL . '/register.php' ?>">Sign Up</a></li>
                <li><a href="<?php echo BASE_URL . '/login.php' ?>">Login</a></li>
            <?php endif; ?>

        </ul>
    </header>