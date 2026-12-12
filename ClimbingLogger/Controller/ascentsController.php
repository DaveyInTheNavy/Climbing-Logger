<?php

    require __DIR__.'/../Model/dbconnect.php';
    require __DIR__.'/../Model/ascentsModel.php';
    require __DIR__.'/../Model/usersModel.php';
    require __DIR__.'/../Model/routesModel.php';

    // Initialize variables for ascent data and form actions
    $ascentId = -1;
    $userId = "";
    $routeId = "";
    $dateClimbed = date('Y-m-d');
    $attempts = 1;
    $climbResult = "Sent";

    // Initialize variables for messages and form actions
    $message = "";
    $messageType = "";

    // Initialize variables for form actions
    $add = false;
    $edit = false;
    $update = false;
    $delete = false;

    // Check if a ascentId is set in the POST request and determine the action (add, edit, update, delete)
    if (isset($_POST["ascentId"])) {
        $ascentId = (int) $_POST['ascentId'];
        $add = isset($_POST['add']);
        $edit = isset($_POST['edit']);
        $update = isset($_POST['update']);
        $delete = isset($_POST['delete']);
    }

    if ($add || $update) {
        $userId = (int) $_POST['userId'];
        $routeId = (int) $_POST['routeId'];
        $dateClimbed = $_POST['dateClimbed'];
        $attempts = (int) $_POST['attempts'];
        $climbResult = $_POST['result'];

        $user = getUser($conn, $userId);
        $route = getRoute($conn, $routeId);

        //If statement to check if the user has the required certification for the route. If not, set an error message and prevent the ascent from being logged or updated. Else they add the ascent or update an ascent.
        if (!hasRequiredCert($user, $route)) {
            $message = $user['name'] . " needs a " . $route['requiredCert'] .
            " certification to climb " . $route['name'] . ".";
            $messageType = "error";
            $edit = $update;
        }
            else {
                if ($add) {
                    addAscent($conn, $userId, $routeId, $dateClimbed, $attempts, $climbResult);
                    $message = "Climb logged, congrtatulations!";
            }
            else {
                updateAscent($conn, $ascentId, $userId, $routeId, $dateClimbed, $attempts, $climbResult);
                $message = "Climb updated!";
            }
            $messageType = "success";

            //Clear the form
            $ascentId = -1;
            $userId = "";
            $routeId = "";
            $dateClimbed = date('Y-m-d');
            $attempts = 1;
            $climbResult = "Sent";
        }
    }

    //To load an ascent into the form for editing
    else if ($edit) {
        $ascent = getAscent($conn, $ascentId);
        $userId = $ascent['userId'];
        $routeId = $ascent['routeId'];
        $dateClimbed = $ascent['dateClimbed'];
        $attempts = $ascent['attempts'];
        $climbResult = $ascent['result'];
    }

    //To delete a log entry
    else if ($delete) {
        deleteAscent($conn, $ascentId);
        $ascentId = -1;
    }

    //Get data for the table and the dropdowns, then show the page
    $ascents = getAllAscents($conn);
    $users = getAllUsers($conn);
    $routes = getAllRoutes($conn);
    require __DIR__ . '/../Views/ascentsView.php';
?>