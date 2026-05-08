<?php
include 'auth.php';
include 'db.php';

// --- ADD MEMBER LOGIC ---
if (isset($_POST['add_member'])) {
    $id    = (int)$_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $date  = date('Y-m-d');
    
    $sql = "INSERT INTO Members (MemberID, FullName, Email, JoinDate) VALUES ($id, '$name', '$email', '$date')";
    $result = odbc_exec($conn, $sql);
    header("Location: Members.php");
    exit();
}

// --- DELETE MEMBER LOGIC ---
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    
    // Check if member has active transactions before deleting
    $check = odbc_exec($conn, "SELECT COUNT(*) as active FROM Transactions WHERE MemberID = $del_id AND ReturnDate IS NULL");
    $active_loans = odbc_fetch_array($check)['active'];

    if ($active_loans > 0) {
        echo "<script>alert('Cannot delete: Member has unreturned books!'); window.location='Members.php';</script>";
    } else {
        odbc_exec($conn, "DELETE FROM Members WHERE MemberID = $del_id");
        header("Location: Members.php");
    }
    exit();
}

$rs = odbc_exec($conn, "SELECT * FROM Members");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Members</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Member Management</h1>
        <nav><a href="index.php">Back to Dashboard</a></nav>

        <form method="post">
            <h3>Register New Member</h3>
            <input type="number" name="id" placeholder="ID" required>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email">
            <button type="submit" name="add_member">Add Member</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = odbc_fetch_array($rs)) { ?>
                    <tr>
                        <td><?php echo $row['MemberID']; ?></td>
                        <td><?php echo $row['FullName']; ?></td>
                        <td><?php echo $row['Email']; ?></td>
                        <td>
                            <a href="edit_member.php?id=<?php echo $row['MemberID']; ?>" style="color: #2196F3;">Edit</a> | 
                            <a href="Members.php?delete=<?php echo $row['MemberID']; ?>" 
                               style="color: #f44336;" 
                               onclick="return confirm('Are you sure you want to delete this member?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>