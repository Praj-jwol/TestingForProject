<?php
include 'db.php';

if (isset($_POST['add_author'])) {
    $id = (int)$_POST['id'];
    $name = odbc_prepare($conn, "INSERT INTO Authors (AuthorID, AuthorName) VALUES (?, ?)");
    odbc_execute($name, [$id, $_POST['name']]);
    header("Location: Authors.php");
}

$authors = odbc_exec($conn, "SELECT * FROM Authors");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Authors</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Author Database</h1>
        <a href="index.php">Back to Dashboard</a>
        <br>
        
        <h2>Add New Author</h2>
        <form method="post">
            <input type="number" name="id" placeholder="Author ID" required>
            <input type="text" name="name" placeholder="Author Name" required>
            <button type="submit" name="add_author" class="btn">Add Author</button>
        </form>

        <table>
            <tr><th>ID</th><th>Author Name</th></tr>
            <?php while($row = odbc_fetch_array($authors)) { ?>
                <tr>
                    <td><?php echo $row['AuthorID']; ?></td>
                    <td><?php echo $row['AuthorName']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>