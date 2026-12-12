<?php

    // This file contains functions to interact with the users table in the database.
    // Function to get all users
    function getAllUsers($conn) {
        $query = "SELECT * FROM users ORDER BY name";
        $result = mysqli_query($conn, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Function to get a single user by ID
    function getUser($conn, $userId) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE userId = ?");
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Function to add a new user
    function addUser($conn, $name, $email, $belayCertified, $leadCertified) {
        $stmt = mysqli_prepare($conn,"INSERT INTO users (name, email, belayCertified, leadCertified) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt,"ssii", $name, $email, $belayCertified, $leadCertified);
        mysqli_stmt_execute($stmt);
    }

    // Function to update an existing user
    function updateUser($conn, $userId, $name, $email, $belayCertified, $leadCertified) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ?, belayCertified = ?, leadCertified = ? WHERE userId = ?");
        mysqli_stmt_bind_param($stmt, "ssiii", $name, $email, $belayCertified, $leadCertified, $userId);
        mysqli_stmt_execute($stmt);
    }

    // Function to delete a user
    function deleteUser($conn, $userId) {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE userId = ?");
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
    }
?>