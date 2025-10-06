<?php
    function validateUser($user) {
     $errors = array();

    if(empty($user['username'])){
        array_push($errors, 'Username is requried');
        
    }
    if(empty($user['email'])){
        array_push($errors, 'Email is requried');
        
    }
    if(empty($user['password'])){
        array_push($errors, 'Password is requried');
        
    }
    if($user['password-confirmation'] !== $user['password']){
        array_push($errors, 'Passwords do not match');
    }

    $existing_user = select_all('user', ['email' => $user['email']]);
    // if (count($existing_user) > 0) {
    //     array_push($errors,     'Email already exists');
    // }


//For Creation check if exists already
if(isset($_POST['add-user']) && count($existing_user) > 0){
    array_push($errors,     'Cannot create User, email already exists');
}

// //For Edit curr user email is equal to another user email 
if (isset($_POST['update-user']) && count($existing_user) > 0 && $_POST['id'] != $existing_user[0]['id']) {
    array_push($errors,     'Cannot Update User, email already exists with another user');
}


    return $errors;
}

function validateLogin($user) {
    $errors = array();
   if(empty($user['username']) || empty($user['password'])){
       array_push($errors, 'Username or Password is missing');
   }

   return $errors;
}


?>