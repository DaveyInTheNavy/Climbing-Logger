<?php

    function getAllRoutes($conn) {
        $query = "SELECT * FROM routes ORDER BY type, gradeOrder";
        $result = mysqli_query($conn, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    function getRoute($conn, $routeId) {
        $stmt = mysqli_prepare($conn,"SELECT * FROM routes WHERE routeId = ?");
        mysqli_stmt_bind_param($stmt, "i", $routeId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    function addRoute($conn, $name, $type, $grade, $gradeOrder, $color, $requiredCert) {
        $stmt = mysqli_prepare($conn,"INSERT INTO routes (name, type, grade, gradeOrder, color, requiredCert)
        VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt,"sssiss", $name, $type, $grade, $gradeOrder, $color, $requiredCert);
        mysqli_stmt_execute($stmt);
    }

    function updateRoute($conn, $routeId, $name, $type, $grade, $gradeOrder, $color, $requiredCert) {
        $stmt = mysqli_prepare($conn, "UPDATE routes SET name = ?, type = ?, grade = ?, gradeOrder = ?, color = ?,  requiredCert = ? 
        WHERE routeId = ?");
        mysqli_stmt_bind_param($stmt, "sssissi", $name, $type, $grade, $gradeOrder, $color, $requiredCert, $routeId);
        mysqli_stmt_execute($stmt);
    }

    function deleteRoute($conn, $routeId) {
        $stmt = mysqli_prepare($conn, "DELETE FROM routes WHERE routeId = ?");
        mysqli_stmt_bind_param($stmt, "i", $routeId);
        mysqli_stmt_execute($stmt);
    }

    ?>