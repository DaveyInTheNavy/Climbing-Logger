<?php
    // This page is to connect to database
    //Connect to Database
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $dbname = "climbinglogger";
    $conn = mysqli_connect($hostname, $username, $password, $dbname);

    //Stop the page if connection fails
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>