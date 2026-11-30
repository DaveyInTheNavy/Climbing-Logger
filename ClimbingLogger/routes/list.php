//Display all routes in the climbing gym
<?php
    require __DIR__ . '/../shared/db.php';

    //Query for all routes, easiest to hardest
    $query = "SELECT * FROM routes ORDER BY type, gradeOrder";
    $result = mysqli_query($conn, $query);

    require __DIR__ . '/../shared/header.php';
?>

        <h2>Gym Routes</h2>
        <table>
            <tr>
                <th>Route #</th>
                <th>Name</th>
                <th>Type</th>
                <th>Grade</th>
                <th>Color</th>
                <th>Required Cert</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row["routeId"]; ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo $row["type"]; ?></td>
                    <td><?php echo $row["grade"]; ?></td>
                    <td><?php echo htmlspecialchars($row["color"]); ?></td>
                    <td><?php echo $row["requiredCert"]; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

<?php require __DIR__ . '/../Shared/footer.php'; ?>