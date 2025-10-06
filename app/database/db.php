<?php
session_start();
require('connect.php');

// $data = [
//     'admin' => 1,
//     'username' => 'faddy123',
//     'email' => 'abc@gmail.com',
//     'password' => '123456',
//     'created_at' => date('Y-m-d H:i:s', time())
// ];

// dd(data: create('user', $data));
// $data['email'] = "updatedEmail@gmail.com";
// dd(update("user",$data,17));

// $users = select_all('user', ['admin' => 1]);
// dd($users);

// delete("user", ['id' => 17]);
// $users = select_all('user', ['admin' => 1]);
// echo 'After deletion';
// dd($users);

function deleteRecord($table, $conditions) {
    global $conn;
    if (empty($conditions)) {
        return false;
    }
    $sql = "DELETE FROM $table WHERE ";
    $index = 0;
    foreach ($conditions as $key => $value) {
        if ($index == 0) {
            $sql .= "$key = ?";
        } else {
            $sql .= " AND $key = ?";
        }
        $index++;
    }
    try {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparing statement: {$conn->error}");
        }

        $conditionValues = array_values($conditions);
        $stmt->bind_param(str_repeat('s', count($conditions)), ...$conditionValues);
        $stmt->execute();

        $isDeleted = $stmt->affected_rows > 0;

        return $isDeleted;
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    } finally {
        if (isset($stmt) && $stmt !== false) {
            $stmt->close();
        }
    }
}

function update($table, $data, $id){
    global $conn;
    $sql = "";
   
        $sql = "UPDATE $table set";
        $index = 0;
        foreach ($data as $key => $value) {
            if ($index == 0) {
                $sql .= " $key = ? ";
            } else {
                $sql .= ", $key = ? ";
            }
            $index++;
        }
        $sql .= " WHERE id = $id";
        try {
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error preparing statement: {$conn->error}");
            }
            $dataValues = array_values($data);
            $stmt->bind_param(str_repeat('s', count($data)), ...$dataValues);

            $stmt->execute();
            $isUpdated = $stmt->affected_rows > 0;
            return $isUpdated;
    } catch (Exception $e){
        die("Error: " . $e->getMessage());
    } finally {
        if (isset($stmt) && $stmt !== false) {
            $stmt->close();
        }
    }
}

function create($table, $data)
{
    global $conn;
    $sql = "";
    try {
        $sql = "INSERT into $table set";
        $index = 0;
        foreach ($data as $key => $value) {
            if ($index == 0) {
                $sql .= " $key = ? ";
            } else {
                $sql .= ", $key = ? ";
            }
            $index++;
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparing statement: {$conn->error}");
        }
        $dataValues = array_values($data);
        $stmt->bind_param(str_repeat('s', count($data)), ...$dataValues);
        $stmt->execute();
        $id = $stmt->insert_id;

        return $id;
    } catch (Exception $e){
        die("Error: " . $e->getMessage());
    } finally {
        if (isset($stmt) && $stmt !== false) {
            $stmt->close();
        }
    }
}


function select_all($table, $conditions)
{

    global $conn;
    $sql = "";
    
    if (empty($conditions)) {
        $sql = "SELECT * FROM " . $table;
    } else {
        $index = 0;
        foreach ($conditions as $key => $value) {
            if ($index == 0) {
                $sql .= "SELECT * FROM " . $table . " WHERE " . $key . " = ?";
            } else {
                $sql .= " AND " . $key . " = ?";
            }
            $index++;
        }
    }
    try {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparing statement: {$conn->error}");
        }
        $conditionValues = array_values($conditions);
        if (!empty($conditions)) {
            $stmt->bind_param(str_repeat('s', count($conditions)), ...$conditionValues);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $users = $result->fetch_all(MYSQLI_ASSOC);

        return $users;
    } catch (Exception $e){
        die("Error: " . $e->getMessage());
    } finally {
        if (isset($stmt) && $stmt !== false) {
            $stmt->close();
        }
    }
}

function select_one($table, $conditions)
{

    global $conn;
    $sql = "";

    if (empty($conditions)) {
        $sql = "SELECT * FROM " . $table . " LIMIT 1";
    } else {
        $index = 0;
        foreach ($conditions as $key => $value) {
            if ($index == 0) {
                $sql .= "SELECT * FROM " . $table . " WHERE " . $key . " = ?";
            } else {
                $sql .= " AND " . $key . " = ?";
            }
            $index++;
        }
        $sql .= " LIMIT 1";
    }
    try {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparing statement: {$conn->error}");
        }
        $conditionValues = array_values($conditions);
        if (!empty($conditions)) {
            $stmt->bind_param(str_repeat('s', count($conditions)), ...$conditionValues);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        return $user;
    } catch (Exception $e){
        die("Error: " . $e->getMessage());
    } finally {
        if (isset($stmt) && $stmt !== false) {
            $stmt->close();
        }
    }
}


function getAllPublishedPosts() : array {
    global $conn;
    $sql = "SELECT p.*, u.username FROM post AS p 
            JOIN user AS u ON p.user_id = u.id 
            WHERE p.published = ?";
    try {        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparing statement: {$conn->error}");
        }
        $published = 1;
        $stmt->bind_param('i', $published);
        $stmt->execute();
        $result = $stmt->get_result();
        $records = $result->fetch_all(MYSQLI_ASSOC);

        return $records;
    } catch (Exception $e){
        die("Error: " . $e->getMessage());
    } finally {
        if (isset($stmt) && $stmt !== false) {
            $stmt->close();
        }
    }
}

function searchPublishedPosts($searchTerm) : array {
    global $conn;
    $sql = "SELECT p.*, u.username FROM post AS p 
            JOIN user AS u ON p.user_id = u.id 
            WHERE p.published = ? AND (p.title LIKE ? OR p.body LIKE ?)";
    try {         
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparing statement: {$conn->error}");
        }
        $published = 1;
        $likeSearchTerm = "%" . $searchTerm . "%";
        $stmt->bind_param('iss', $published, $likeSearchTerm, $likeSearchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        $records = $result->fetch_all(MYSQLI_ASSOC);

        return $records;
    } catch (Exception $e){
        die("Error: " . $e->getMessage());
    } finally {
        if (isset($stmt) && $stmt !== false) {
            $stmt->close();
        }
    }
}

function dd($data)
{
    echo "<pre>", print_r($data, true), "</pre>";
}


?>