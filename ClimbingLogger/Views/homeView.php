<?php
    // This is the home page view for the Climbing Logger application.
    require __DIR__ . '/header.php';
?>

        <h2>Welcome to the Climbing Logger</h2>
        <p>Track the routes in the gym and log the climbs you have accomplished!</p>

        <ul>
            <li><a href="/ClimbingLogger/Controller/routesController.php">Routes</a> &ndash; view and manage gym routes</li>
            <li><a href="/ClimbingLogger/Controller/ascentsController.php">Log a Climb</a> &ndash; log your climb and view other climbers ascents!</li>
            <li><a href="/ClimbingLogger/Controller/usersController.php">Users</a> &ndash; view climbers and their certifications</li>
        </ul>

<?php require __DIR__ . '/footer.php'; ?>