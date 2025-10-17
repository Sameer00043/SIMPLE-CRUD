<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Project CRUD</title>
</head>
<body>
    <h2>Add New Item</h2>
    <form method="POST" action="crud.php">
        Name: <input type="text" name="name" required>
        Description: <input type="text" name="description" required>
        <button type="submit" name="create">Add</button>
    </form>

    <h2>Items List</h2>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Description</th><th>Created At</th><th>Actions</th></tr>
        <?php
        include 'crud.php';
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <form method='POST' action='crud.php'>
                    <td>{$row['id']}</td>
                    <td><input name='name' value='{$row['name']}'></td>
                    <td><input name='description' value='{$row['description']}'></td>
                    <td>{$row['created_at']}</td>
                    <td>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <button type='submit' name='update'>Update</button>
                        <button type='submit' name='delete' onclick='return confirm(\"Are you sure?\")'>Delete</button>
                    </td>
                </form>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
