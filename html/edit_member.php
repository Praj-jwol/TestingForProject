<?php
include 'auth.php';
include 'db.php';

// 1. Fetch current data
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $rs = odbc_exec($conn, "SELECT * FROM Members WHERE MemberID = $id");
    $member = odbc_fetch_array($rs);
    
    if (!$member) { die("Member not found."); }
}

// 2. Handle Update
if (isset($_POST['update_member'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $id    = (int)$_POST['target_id'];

    $sql = "UPDATE Members SET FullName = '$name', Email = '$email' WHERE MemberID = $id";
    
    if (odbc_exec($conn, $sql)) {
        header("Location: Members.php");
        exit();
    } else {
        echo "Error updating record: " . odbc_errormsg($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Member</h1>
        <form method="post">
            <input type="hidden" name="target_id" value="<?php echo $member['MemberID']; ?>">
            
            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo $member['FullName']; ?>" required>
            
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $member['Email']; ?>">
            
            <button type="submit" name="update_member">Save Changes</button>
            <a href="Members.php" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>