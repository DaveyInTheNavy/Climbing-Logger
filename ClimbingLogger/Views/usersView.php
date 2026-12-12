<?php

//Shows the users table and add/edit forms

require __DIR__ . '/header.php';
?>

        <h2>Climbers</h2>
        <table>
            <tr>
                <th>User Number</th>
                <th>Name</th>
                <th>Email</th>
                <th>Belay Certified</th>
                <th>Lead Certified</th>
                <th></th>
                <th></th>
            </tr>

            <?php // Loop through the users and display them in the table ?>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td><?php echo $row['userId']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['belayCertified'] ? 'Yes' : 'No'; ?></td>
                    <td><?php echo $row['leadCertified'] ? 'Yes' : 'No'; ?></td>
                    <td>
                        <form method="POST">
                            <input type="submit" value="Edit" name="edit">
                            <input type="hidden" value="<?php echo $row['userId']; ?>" name="userId">
                        </form>
                    </td>
                     <td>
                        <form method="POST">
                            <input type="submit" value="Delete" name="delete"
                                onclick="return confirm('Delete this climber and all of their logged climbs?');">
                            <input type="hidden" value="<?php echo $row['userId']; ?>" name="userId">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3><?php echo $edit ? "Edit Climber" : "Add a Climber"; ?></h3>
        <form method="POST">
            <input type="hidden" value="<?php echo $userId; ?>" name="userId">

            <p>Name: <input type="text" name="name" required value="<?php echo htmlspecialchars($name); ?>"></p>
            <p>Email: <input type="text" name="email" required value="<?php echo htmlspecialchars($email); ?>"></p>
            <p><label>
                <input type="checkbox" name="belayCertified" <?php if ($belayCertified) echo "checked"; ?>>
                Belay Certified
            </label></p>
            <p><label>
                <input type="checkbox" name="leadCertified" <?php if ($leadCertified) echo "checked"; ?>>
                Lead Certified
            </label></p>

            <?php if (!$edit): ?>
                <input type="submit" value="Add Climber" name="add">
            <?php else: ?>
                <input type="submit" value="Update Climber" name="update">
                <a href="/ClimbingLogger/Controller/usersController.php">Cancel</a>
            <?php endif; ?>
        </form>

<?php require __DIR__ . '/footer.php'; ?>