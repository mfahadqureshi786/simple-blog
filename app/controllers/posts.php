<?php
include ROOT_PATH . '/app/database/db.php';
include ROOT_PATH . '/app/helpers/validatePost.php';
$table = 'post';
$cond = [];

$errors = array();

$topics = select_all("topic", $cond);
$posts = select_all($table, $cond);

$id = '';
$title = '';
$body = '';
$topic_id = '';
$published = '';

if (isset($_GET['del_id'])) {
   $count = deleteRecord($table, ['id' => $_GET['del_id']]);
   if ($count > 0) {
      $_SESSION['message'] = 'Post deleted successfully';
      $_SESSION['type'] = 'success';
      header('location:' . BASE_URL . '/admin/posts/index.php');
      exit();
   }
}

if(isset($_GET['published']) && isset($_GET['id'])) {
   $id = $_GET['id'];
   $isPublished = $_GET['published'] == 1 ? 'published' : 'unpublished';
   $count = update($table, ['published' => $_GET['published']], $id);
   if ($count > 0) {
      $_SESSION['message'] = 'Post ' . $isPublished . ' successfully';
      $_SESSION['type'] = 'success';
      header('location:' . BASE_URL . '/admin/posts/index.php');
      exit();
   }

}

if (isset($_GET['id'])) {
   $id = $_GET['id'];
   $data = select_one($table, ['id' => $_GET['id']]);
   $title = $data['title'];
   $body = $data['body'];
   $topic_id = $data['topic_id'];
   $published = $data['published'];
}

if (isset($_POST['add-post'])) {
   $errors = validatePost($_POST);

   if (count($errors) == 0 && isset($_SESSION['id']) && $_SESSION['id'] > 0) {
      unset($_POST['add-post']);
      $_POST['user_id'] = $_SESSION['id'];
      $_POST['published'] = isset($_POST['published']) ? 1 : 0;
      $_POST['body'] = htmlentities($_POST['body']);
      $post_id = create($table, data: $_POST);
      $_SESSION['message'] = 'Post created successfully';
      $_SESSION['type'] = 'success';
      header('location:' . BASE_URL . '/admin/posts/index.php');
      exit();
   } else {
      $title = $_POST['title'];
      $body = $_POST['body'];
      $topic_id = $_POST['topic_id'];
      $published = isset($_POST['published']) ? 1 : 0;
   }
}

if (isset($_POST['update-post'])) {
   $errors = validatePost($_POST);
   if (count($errors) == 0) {
      $id = $_POST['id'];
      unset($_POST['update-post'], $_POST['id']);

      $_POST['published'] = isset($_POST['published']) ? 1 : 0;
      $_POST['body'] = htmlentities($_POST['body']);
      update($table, $_POST, $id);
      $_SESSION['message'] = 'Post updated successfully';
      $_SESSION['type'] = 'success';
      header('location:' . BASE_URL . '/admin/posts/index.php');
      exit();
   } else {
      $title = $_POST['title'];
      $body = $_POST['body'];
      $topic_id = $_POST['topic_id'];
      $published = isset($_POST['published']) ? 1 : 0;
   }
}




?>