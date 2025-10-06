<?php
function validatePost($post)
{
    $errors = array();

    if (empty($post['title'])) {
        array_push($errors, 'Title is required');
    }

    if (empty($post['body'])) {
        array_push($errors, 'Body is required');
    }

    if (empty($post['topic_id'])) {
        array_push($errors, 'Please select a topic');
    }

    $existingPost = select_one('post', ['title' => $post['title']]);
    if ($existingPost) {
        array_push($errors, 'Post with that title already exists.');
    }

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        $destination = ROOT_PATH . '/assets/images/' . $image_name;
        $isMoved = move_uploaded_file($_FILES['image']['tmp_name'], $destination);

        if ($isMoved) {
            $_POST['image'] = $image_name;
        } else {
            array_push($errors, 'Failed to upload image');
        }

    } else {
        array_push($errors, 'Post image required');
    }

    // $existingTopic = select_all('topic', ['name' => $topic['name']]);
    // //For Creation check if exists alread<
    // if(isset($_POST['add-topic']) && count($existingTopic) > 0){
    //     array_push($errors,     'add Topic name already exists');
    // }

    // //For Edit new topic is equal to existing topic name
    // if (isset($_POST['update-topic']) && count($existingTopic) > 0 && $_POST['id'] != $existingTopic[0]['id']) {
    //     array_push($errors,     'update Topic name already exists');
    // }


    return $errors;
}


?>