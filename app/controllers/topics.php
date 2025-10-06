<?php
include ROOT_PATH . '/app/database/db.php';
include ROOT_PATH . '/app/helpers/validateTopic.php';
$table = 'topic';

$errors = array();
$topic_id = '';
$topic_name = '';
$topic_desc = '';



$cond = [];
$topics = select_all($table, $cond);

if (isset($_POST['add-topic'])) {
    $errors = validateTopic($_POST);

    if (count($errors) == 0) {
        unset($_POST['add-topic']);
        $topic_id = create($table, $_POST);
        $_SESSION['message'] = 'Topic created successfully';
        $_SESSION['type'] = 'success';
        header('location:' . BASE_URL . '/admin/topics/index.php');
        exit();
    } else {
        $topic_name = $_POST['name'];
        $topic_desc = $_POST['description'];

        $_SESSION['type'] = 'error';
    }

}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $topic = select_one($table, ['id' => $id]);
    $topic_id = $topic['id'];
    $topic_name = $topic['name'];
    $topic_desc = $topic['description'];
}

if (isset($_GET['del_id'])) {
    echo 'inside delete method';
    $conditions = ['id' => $_GET['del_id']];
    $counter = deleteRecord($table, $conditions);
    if ($counter > 0) {
        $_SESSION['message'] = 'Topic deleted successfully';
        $_SESSION['type'] = 'success';
        header('location:' . BASE_URL . '/admin/topics/index.php');
        exit();
    }
}


if (isset($_POST['update-topic'])) {
    $errors = validateTopic($_POST);
    if (count($errors) == 0) {
        $id = $_POST['id'];
        $topic_name = $_POST['name'];
        $topic_desc = $_POST['description'];
        unset($_POST['update-topic'], $_POST['id']);
        $topic_id = update($table, $_POST, $id);
        $_SESSION['message'] = 'Topic updated successfully';
        $_SESSION['type'] = 'success';
        header('location:' . BASE_URL . '/admin/topics/edit.php?id=' . $id);
        exit();
    } else {
        $topic_id = $_POST['id'];
        $topic_name = $_POST['name'];
        $topic_desc = $_POST['description'];
    }
}

?>