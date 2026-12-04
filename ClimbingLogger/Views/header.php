<?php
//This is going to be the header for all of our pages. It will include the nav bar and the opening html tags. Nav links point to the controller pages because that is what is going to load each page.
//There is no closing tags because the footer will close our html and body tags.
?>

<html>
    <head>
        <title>Rock Gym Climbing Logger</title>
        <link rel="stylesheet" href="/ClimbingLogger/style.css">
    </head>

    <body>
        <nav>
            <a href="/ClimbingLogger/index.php">Home</a>
            <a href="/ClimbingLogger/Controller/routesController.php">Routes</a>
            <a href="/ClimbingLogger/Controller/ascentsController.php">Log a Climb</a>
            <a href="/ClimbingLogger/Controller/usersController.php">Users</a>
        </nav>