<?php
    /*
     * VIEW: Climb Log
     * Shows every logged climb and the "Log a Climb" / "Edit Climb" form.
     * No SQL here: every variable comes from ascentsController.php.
     */
    require __DIR__ . '/header.php';
?>

        <h2>Climb Log</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>Climber</th>
                <th>Route</th>
                <th>Type</th>
                <th>Grade</th>
                <th>Attempts</th>
                <th>Result</th>
                <th></th>
                <th></th>
            </tr>

            <?php // Loop through the ascents and display them in the table ?>
            <?php foreach ($ascents as $row): ?>
                <tr>
                    <td><?php echo $row["dateClimbed"]; ?></td>
                    <td><?php echo htmlspecialchars($row["climberName"]); ?></td>
                    <td><?php echo htmlspecialchars($row["routeName"]); ?></td>
                    <td><?php echo $row["type"]; ?></td>
                    <td><?php echo htmlspecialchars($row["grade"]); ?></td>
                    <td><?php echo $row["attempts"]; ?></td>
                    <td><?php echo $row["result"]; ?></td>
                    <td>
                        <form method="POST">
                            <input type="submit" value="Edit" name="edit">
                            <input type="hidden" value="<?php echo $row["ascentId"]; ?>" name="ascentId">
                        </form>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="submit" value="Delete" name="delete"
                                onclick="return confirm('Delete this log entry?');">
                            <input type="hidden" value="<?php echo $row["ascentId"]; ?>" name="ascentId">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3><?php echo $edit ? "Edit Climb" : "Log a Climb"; ?></h3>

        <?php if ($message != ""): ?>
            <p class="<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" value="<?php echo $ascentId; ?>" name="ascentId">

            <p>Climber:
                <select name="userId" required>
                    <option value="">-- Choose a climber --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user["userId"]; ?>"
                            <?php if ($user["userId"] == $userId) echo "selected"; ?>>
                            <?php echo htmlspecialchars($user["name"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p>Route:
                <select name="routeId" required>
                    <option value="">-- Choose a route --</option>
                    <?php foreach ($routes as $route): ?>
                        <option value="<?php echo $route["routeId"]; ?>"
                            <?php if ($route["routeId"] == $routeId) echo "selected"; ?>>
                            <?php echo htmlspecialchars($route["name"] . " (" . $route["type"] . ", " . $route["grade"] . ")"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p>Date climbed: <input type="date" name="dateClimbed" required
                value="<?php echo $dateClimbed; ?>"></p>

            <p>Attempts: <input type="number" name="attempts" min="1" required
                value="<?php echo $attempts; ?>"></p>

            <p>Result:
                <select name="result">
                    <?php foreach (['Flash', 'Sent', 'Project'] as $option): ?>
                        <option <?php if ($climbResult == $option) echo "selected"; ?>><?php echo $option; ?></option>
                    <?php endforeach; ?>
                </select>
            </p>

            <?php if (!$edit): ?>
                <input type="submit" value="Log Climb" name="add">
            <?php else: ?>
                <input type="submit" value="Update Climb" name="update">
                <a href="/ClimbingLogger/Controller/ascentsController.php">Cancel</a>
            <?php endif; ?>
        </form>

<?php require __DIR__ . '/footer.php'; ?>