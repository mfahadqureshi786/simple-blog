<?php

include ROOT_PATH . '/app/database/db.php';
include ROOT_PATH . '/app/helpers/validateUser.php';
$errors = array();
$id = '';
$username = '';
$email = '';
$password = '';
$password_confirmation = '';
$isAdmin = null;
$table = 'user';

$users = select_all($table, []);

if (isset($_POST['register-btn'])) {
    $errors = validateUser($_POST);

    if (count($errors) === 0) {
        unset($_POST['register-btn']);
        unset($_POST['password-confirmation']);
        $_POST['admin'] = 0;
        $_POST['password'] = hash("sha256", $_POST['password']);
        $id = create($table, $_POST);
        $user = select_all('user', ['id' => $id])[0];
        loginUser($user);

    } else {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $password_confirmation = $_POST['password-confirmation'];
    }
}

if (isset($_POST['login-btn'])) {

    $errors = validateLogin($_POST);

    if (count($errors) === 0) {
        $existing_user = select_one($table, ['username' => $_POST['username'], 'password' => hash("sha256", $_POST['password'])]);

        if ($existing_user && hash("sha256", $_POST['password']) === $existing_user['password']) {
            loginUser($existing_user);

        } else {
            array_push($errors, 'Invalid username or password');
        }
    } else {

        $username = $_POST['username'];
        $password = $_POST['password'];
    }
}

if (isset($_POST['add-user'])) {
    $errors = validateUser($_POST);

    if (count($errors) === 0) {
        $_POST['admin'] = isset($_POST['isAdmin']) ? 1 : 0;
        unset($_POST['add-user'], $_POST['password-confirmation'], $_POST['isAdmin']);
        $_POST['password'] = hash("sha256", $_POST['password']);
        $id = create($table, $_POST);
        // $user = select_one($table, ['id' => $id]);

        // // Login
        // $_SESSION['id'] = $user['id'];
        // $_SESSION['username'] = $user['username'];
        // $_SESSION['admin'] = $user['admin'];
        $_SESSION['message'] = 'User created successfully';
        $_SESSION['type'] = 'success';
        header('location: ' . BASE_URL . '/admin/users/index.php');
        exit();
    } else {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $password_confirmation = $_POST['password-confirmation'];
        $isAdmin = isset($_POST['isAdmin']) ? 1 : null;
    }

}

//Edit Get Request
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $user = select_one($table, ['id' => $id]);
    $username = $user['username'];
    $email = $user['email'];
    $isAdmin = $user['admin'];
}

//Edit Get Request Delete
if(isset($_GET['del_id'])){
    $id = $_GET['del_id'];
    $isDeleted = deleteRecord($table, ['id'=> $id]);
    if($isDeleted){
        $_SESSION['message'] = 'User deleted successfully';
        $_SESSION['type'] = 'success';
        header('location: ' . BASE_URL . '/admin/users/index.php');
        exit();
    } else {
        $_SESSION['message'] = 'User could not be deleted';
        $_SESSION['type'] = 'error';
        header('location: ' . BASE_URL . '/admin/users/index.php');
        exit();
    }

}

if (isset($_POST['update-user'])) {
    $errors = validateUser($_POST);
    if (count($errors) === 0) {
        $id = $_POST['id'];
        $_POST['admin'] = isset($_POST['isAdmin']) ? 1 : 0;
        unset($_POST['id'],$_POST['update-user'], $_POST['password-confirmation'], $_POST['isAdmin']);
        $_POST['password'] = hash("sha256", $_POST['password']);
 
        update($table, $_POST, $id);

        $_SESSION['message'] = 'User updated successfully';
        $_SESSION['type'] = 'success';
        header('location: ' . BASE_URL . '/admin/users/index.php');
        exit();
    } else {
        $id = $_POST['id'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $password_confirmation = $_POST['password-confirmation'];
        $isAdmin = isset($_POST['isAdmin']) ? 1 : null;
    }

}

function loginUser($user)
{
    // Login
    $_SESSION['id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['admin'] = $user['admin'];
    $_SESSION['message'] = 'You are now logged in';
    $_SESSION['type'] = 'success';
    header('location: ' . BASE_URL . '/index.php');
    exit();
}

?>