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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Candal|Lora">


    <title>Admin Section - Manage Topics</title>
</head>

<body>
    <?php include ROOT_PATH . '/app/include/adminHeader.php'; ?>



    <div class="admin-wrapper">
    <?php include ROOT_PATH . '/app/include/adminSidebar.php'; ?>    
        <div class="admin-content">
            <div class="button-group">
                <a href="<?php echo BASE_URL . '/admin/topics/create.php' ?>" class="btn btn-big">Add Topics</a>
                <a href="<?php echo BASE_URL . '/admin/topics/index.php' ?>" class="btn btn-big">Manage Topics</a>
            </div>
            <div class="content">
                <h2 class="page-title">Manage Topics</h2>
                <?php include ROOT_PATH . "/app/include/messages.php"; ?>
                <table>
                <thead>
                        <th>SN</th>
                        <th>Name</th>
                        <th colspan="2">Action</th>
                    </thead>
                    <tbody>
<?php foreach ($topics as $key => $topic): ?>
    <tr>
    <td> <?php echo $key +1 ; ?>  </td>
    <td> <?php echo $topic['name'] ; ?>  </td>   
    <td>
        <a href="<?php echo BASE_URL;?>/admin/topics/edit.php?id=<?php echo $topic['id']; ?>" class="edit">edit</a>
        <a href="<?php echo BASE_URL;?>/admin/topics/index.php?del_id=<?php echo $topic['id']; ?>" class="delete">delete</a>
    </td>
</tr>
<?php  endforeach; ?>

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