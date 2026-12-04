<?php
    function getAllAscents($conn) {
        $query = "SELECT ascents.ascentId, ascents.dateClimbed, ascents.attempts, ascents.result,
                users.name AS climberName,
                routes.name AS routeName, routes.type, routes.grade 
            FROM ascents 
            JOIN users ON ascents.userId = users.userId
            JOIN routes ON ascents.routeId = routes.routeId
            ORDER BY ascents.dateClimbed DESC";
        $result = mysqli_query($conn, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    function getAscent($conn, $ascentId) {
        $stmt = mysqli_prepare($conn,"SELECT * FROM ascents WHERE ascentId = ?");
        mysqli_stmt_bind_param($stmt, "i", $ascentId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    function addAscent($conn, $userId, $routeId, $dateClimbed, $attempts, $result) {
        $stmt = mysqli_prepare($conn,"INSERT INTO ascents (userId, routeId, dateClimbed, attempts, result)
        VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt,"iisis", $userId, $routeId, $dateClimbed, $attempts, $result);
        mysqli_stmt_execute($stmt);
    }

    function updateAscent($conn, $ascentId, $userId, $routeId, $dateClimbed, $attempts, $result) {
        $stmt = mysqli_prepare($conn, "UPDATE ascents SET userId = ?, routeId = ?, dateClimbed = ?, attempts = ?, result = ? 
        WHERE ascentId = ?");
        mysqli_stmt_bind_param($stmt, "iisisi", $userId, $routeId, $dateClimbed, $attempts, $result, $ascentId);
        mysqli_stmt_execute($stmt);
    }

    function deleteAscent($conn, $ascentId) {
        $stmt = mysqli_prepare($conn, "DELETE FROM ascents WHERE ascentId = ?");
        mysqli_stmt_bind_param($stmt, "i", $ascentId);
        mysqli_stmt_execute($stmt);
    }

    function hasRequiredCert($user, $route) {
        if ($route['requiredCert'] == 'Belay') {
            return $user['belayCertified'] == 1;
        }
        if ($route['requiredCert'] == 'Lead') {
            return $user['leadCertified'] == 1;
        }
        return true; // No certification required
    }
?>