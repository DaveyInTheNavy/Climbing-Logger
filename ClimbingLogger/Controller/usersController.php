<?php
    require __DIR__. '/../Model/dbconnect.php';
    require __DIR__ . '/../Model/usersModel.php';

    // Initialize variables for user data and form actions
    $userId = -1;
    $name = "";
    $email = "";
    $belayCertified = 0;
    $leadCertified = 0;

    // Initialize variables for messages and form actions
    $add = false;
    $edit = false;
    $update = false;
    $delete = false;

    // Check if a userId is set in the POST request and determine the action (add, edit, update, delete)
    if (isset($_POST["userId"])) {
        $userId = (int) $_POST['userId'];
        $add = isset($_POST['add']);
        $edit = isset($_POST['edit']);
        $update = isset($_POST['update']);
        $delete = isset($_POST['delete']);
    }

    $belayChecked = isset($_POST['belayCertified']) ? 1 : 0;
    $leadChecked = isset($_POST['leadCertified']) ? 1 : 0;

    if ($add) {
        addUser($conn, $_POST['name'], $_POST['email'], $belayChecked, $leadChecked);
        $userId = -1;
    }

    else if ($edit) {
        $user = getUser($conn, $userId);
        $name = $user['name'];
        $email = $user['email'];
        $belayCertified = $user['belayCertified'];
        $leadCertified = $user['leadCertified'];
    }

    else if ($update) {
        updateUser($conn, $userId, $_POST['name'], $_POST['email'], $belayChecked, $leadChecked);
        $userId = -1;
    }

    else if ($delete) {
        deleteUser($conn, $userId);
        $userId = -1;
    }

    $users = getAllUsers($conn);
    require __DIR__ . '/../Views/usersView.php';
?>