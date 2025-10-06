<?php
function validateTopic($topic)
{
    $errors = array();
    if (empty($topic['name'])) {
        array_push($errors, 'Topic name is required');
    }
    $existingTopic = select_all('topic', ['name' => $topic['name']]);
    //For Creation check if exists alread<
    if(isset($_POST['add-topic']) && count($existingTopic) > 0){
        array_push($errors,     'Add Topic name already exists');
    }

    //For Edit current topic name is equal to existing topic name
    if (isset($_POST['update-topic']) && count($existingTopic) > 0 && $_POST['id'] != $existingTopic[0]['id']) {
        array_push($errors,     'Update Topic, name already exists with another Topic');
    }

    return $errors;
}


?>