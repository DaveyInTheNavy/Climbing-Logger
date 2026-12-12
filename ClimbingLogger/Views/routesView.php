<?php

    // Shows the routes page and table along with the add/edit forms
    require __DIR__ . '/header.php';

?>

        <h2>Gym Routes</h2>
        <table>
            <tr>
                <th>Route Number</th>
                <th>Name</th>
                <th>Type</th>
                <th>Grade</th>
                <th>Color</th>
                <th>Required Certification</th>
                <th></th>
                <th></th>
            </tr>

            <?php // Loop through the routes and display them in the table ?>
            <?php foreach ($routes as $row): ?>
                <tr>
                    <td><?php echo $row["routeId"]; ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo $row["type"]; ?></td>
                    <td><?php echo htmlspecialchars($row["grade"]); ?></td>
                    <td><?php echo htmlspecialchars($row["color"]); ?></td>
                    <td><?php echo $row["requiredCert"]; ?></td>
                    <td>
                        <form method="POST">
                            <input type="submit" value="Edit" name="edit">
                            <input type="hidden" value="<?php echo $row["routeId"]; ?>" name="routeId">
                        </form>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="submit" value="Delete" name="delete"
                                onclick="return confirm('Delete this route and all logged climbs?');">
                            <input type="hidden" value="<?php echo $row["routeId"]; ?>" name="routeId">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3><?php echo $edit ? "Edit Route" : "Add a Route"; ?></h3>
        <form method="POST">
            <input type="hidden" value="<?php echo $routeId; ?>" name="routeId">

            <p>Name: <input type="text" name="name" required value="<?php echo htmlspecialchars($name); ?>"></p>
            <p>Type:
                <select name="type">
                    <?php foreach (["Boulder", "Top Rope", "Lead"] as $option): ?>
                        <option <?php if ($type == $option) echo "selected"; ?>> <?php echo $option; ?></option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p>Grade (example: V3 or 5.10): <input type="text" name="grade" required value="<?php echo htmlspecialchars($grade); ?>"></p>

            <p>Grade order (number for sorting): <input type="number" name="gradeOrder" required value="<?php echo ($gradeOrder); ?>"></p>

            <p>Color: <input type="text" name="color" required value="<?php echo htmlspecialchars($color); ?>"></p>

            <p>Required Certification: <select name="requiredCert">
                <?php foreach (["None", "Belay", "Lead"] as $option): ?>
                    <option <?php if ($requiredCert == $option) echo "selected"; ?>> <?php echo $option; ?></option>
                <?php endforeach; ?>
            </select>
        </p>

        <?php if (!$edit): ?>
            <input type="submit" value="Add Route" name="add">
        <?php else: ?>
            <input type="submit" value="Update Route" name="update">
            <a href="/ClimbingLogger/Controller/routesController.php">Cancel</a>
        <?php endif; ?>
    </form>

<?php require __DIR__ . '/footer.php'; ?>