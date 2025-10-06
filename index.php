<?php
include "path.php";
include ROOT_PATH . '/app/controllers/topics.php';

$posts = array();
if(isset($_POST['search-term'])) {
    $posts = searchPublishedPosts($_POST['search-term']);
} else {
    $posts = getAllPublishedPosts();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Candal|Lora">


    <title>Blog</title>
</head>

<body>
    <?php include ROOT_PATH . "/app/include/header.php"; ?>
    <?php include ROOT_PATH . "/app/include/messages.php"; ?>


    <div class="page-wrapper">
        <div class="post-slider">
            <h2 class="slider-title">Trending Post</h2>
            <i class="fas fa-chevron-left prev"></i>
            <i class="fas fa-chevron-right next"></i>
            <div class="post-wrapper">
                <?php foreach ($posts as $post): ?>
                    <div class="post ">
                        <img src="<?php echo BASE_URL . '/assets/images/' . $post['image']; ?>" class="slider-image" alt="">
                        <div class="post-info">
                            <h4><a href="single.html"><?php echo $post['title']; ?></a></h4>
                            <i class="far fa-user"> <?php echo $post['username']; ?></i>
                            &nbsp;
                            <i class="far fa-calender"><?php echo date('F j, Y', strtotime($post['created_at'])); ?></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- content -->

        <div class="content clearfix">


            <div class="main-content">
                <h2 class="recent-post-title">Recent Posts</h2>
                <?php foreach ($posts as $post): ?>
                    <div class="post clearfix">
                        <img src="<?php echo BASE_URL . '/assets/images/' . $post['image']; ?>" class="post-image" alt="">
                        <div class="post-preview">
                            <h1><a href="single.html"><?php echo $post['title']; ?></a></h1>
                            &nbsp;
                            <i class="far fa-user"> <?php echo $post['username']; ?></i>
                            &nbsp;
                            <i class="far calander">Mar 05,2025</i>
                            <p><?php echo html_entity_decode(substr($post['body'], 0,150) . '...'); ?></p>
                            <a href="single.html" class="btn read-more">Read more</a>

                        </div>
                    </div>
                <?php endforeach; ?>
        
            </div>


            <div class="sidebar">
                <div class="section search">
                    <h2 class="section-title">Search</h2>
                    <form action="index.php" method="post">
                        <input type="text" name="search-term" class="text-input" placeholder="Search...">
                    </form>
                </div>

                <div class="section topics">
                    <h2 class="section-title">Topics</h2>
                    <ul>
                        <?php foreach ($topics as $key => $topic): ?>
                            <li><a href=""><?php echo $topic['name']; ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="">Fiction</a></li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- content -->


    </div>

    <?php include ROOT_PATH . "/app/include/footer.php"; ?>

    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script type="text/javascript" src="./assets/js/script.js"></script>


</body>

</html>

</html>