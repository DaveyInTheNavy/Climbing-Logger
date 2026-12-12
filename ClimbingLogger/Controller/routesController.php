<?php
    require __DIR__ . '/../Model/dbconnect.php';
    require __DIR__ . '/../Model/routesModel.php';

    // Initialize variables for route data and form actions
    $routeId = -1;
    $name = "";
    $type = "Boulder";
    $grade = "";
    $gradeOrder = "";
    $color = "";
    $requiredCert = "None";

    // Initialize variables for messages and form actions
    $add = false;
    $edit = false;
    $update = false;
    $delete = false;

    // Check if a routeId is set in the POST request and determine the action (add, edit, update, delete)
    if (isset($_POST["routeId"])) {
        $routeId = (int) $_POST['routeId'];
        $add = isset($_POST['add']);
        $edit = isset($_POST['edit']);
        $update = isset($_POST['update']);
        $delete = isset($_POST['delete']);
    }

    if ($add) {
        addRoute($conn, $_POST['name'], $_POST['type'], $_POST['grade'], (int) $_POST['gradeOrder'], $_POST['color'], $_POST['requiredCert']);
        $routeId = -1;
    }

    else if ($edit) {
        $route = getRoute($conn, $routeId);
        $name = $route['name'];
        $type = $route['type'];
        $grade = $route['grade'];
        $gradeOrder = $route['gradeOrder'];
        $color = $route['color'];
        $requiredCert = $route['requiredCert'];
    }

    else if ($update) {
        updateRoute($conn, $routeId, $_POST['name'], $_POST['type'], $_POST['grade'], (int) $_POST['gradeOrder'], $_POST['color'], $_POST['requiredCert']);
        $routeId = -1;
    }

    else if ($delete) {
        deleteRoute($conn, $routeId);
        $routeId = -1;
    }

    $routes = getAllRoutes($conn);
    require __DIR__ . '/../Views/routesView.php'; 
?>