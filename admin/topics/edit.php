<?php
include "../../path.php";
include ROOT_PATH . '/app/controllers/topics.php';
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


    <title>Admin Section - Create Topics</title>
</head>

<body>
    <?php include ROOT_PATH . '/app/include/adminHeader.php'; ?>
    <?php include ROOT_PATH . "/app/include/messages.php"; ?>


    <div class="admin-wrapper">
    <?php include ROOT_PATH . '/app/include/adminSidebar.php'; ?>    
        <div class="admin-content">
            <div class="button-group">
                <a href="<?php echo BASE_URL . '/admin/topics/create.php' ?>" class="btn btn-big">Add Topics</a>
                <a href="<?php echo BASE_URL . '/admin/topics/index.php' ?>" class="btn btn-big">Manage Topics</a>
            </div>
            <div class="content">
                <h2 class="page-title">Edit Topics</h2>
                <?php include ROOT_PATH . "/app/helpers/formErrors.php"; ?>
                <?php include ROOT_PATH . "/app/include/messages.php"; ?>
                <form action="edit.php" method="post">
                <input type="hidden" name="id" class="text-input" value="<?php echo $topic_id; ?>">
                    <div>
                        <label>Title</label>
                        <input type="text" name="name" class="text-input" value="<?php echo $topic_name; ?>">
                    </div>
                    <div>
                        <label>Body</label>
                        <textarea name="description" id="editor"><?php echo htmlspecialchars($topic_desc); ?></textarea>
                        <script src="https://cdn.ckeditor.com/ckeditor5/45.0.0/ckeditor5.umd.js" crossorigin></script>
                        <script src="<?php echo BASE_URL . '/assets/js/main.js' ?>"></script>

                    </div>
                    <div>
                        <button type="submit" name="update-topic" class="btn btn-big">Update Topic</button>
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