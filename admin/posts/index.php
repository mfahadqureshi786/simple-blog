<?php
include "../../path.php";
include ROOT_PATH . '/app/controllers/posts.php';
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


    <title>Admin Section - Manage Posts</title>
</head>

<body>
    <?php include ROOT_PATH . '/app/include/adminHeader.php'; ?>
    <div class="admin-wrapper">
    <?php include ROOT_PATH . '/app/include/adminSidebar.php'; ?>    
        <div class="admin-content">
            <div class="button-group">
                <a href="<?php echo BASE_URL . '/admin/posts/create.php' ?>" class="btn btn-big">Add Post</a>
                <a href="<?php echo BASE_URL . '/admin/posts/index.php' ?>" class="btn btn-big">Manage Post</a>
            </div>
            <div class="content">
                <h2 class="page-title">Manage Posts</h2>
                <?php include ROOT_PATH . "/app/include/messages.php"; ?>
                <table>
                    <thead>
                        <th>SN</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th colspan="3">Action</th>
                    </thead>
                    <tbody>
                        <?php foreach($posts as $key => $post): ?>
                            <tr>
                            <td><?php echo $key +1 ?></td>
                            <td><?php echo $post['title'] ?></td>
                            <td>Faddy</td>

                            <td>
                                <a href="edit.php?id=<?php echo $post['id'] ?>" class="edit">edit</a>
                                <a href="edit.php?del_id=<?php echo $post['id'] ?>" class="delete">delete</a>
                            <?php if($post['published']): ?>
                                <a href="edit.php?id=<?php echo $post['id'] ?>&published=0" class="unpublish">unpublish</a>
                            <?php else: ?>
                                <a href="edit.php?id=<?php echo $post['id'] ?>&published=1" class="publish">publish</a>
                            <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <tr>
                            <td>1</td>
                            <td>The Land of Dreams</td>
                            <td>Faddy</td>

                            <td>
                                <a href="" class="edit">edit</a>
                                <a href="" class="delete">delete</a>
                                <a href="" class="publish">publish</a>
                            </td>
                        </tr>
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