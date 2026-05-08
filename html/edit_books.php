<?php 
include 'db.php'; 

// 1. Safety: Make sure an ID was actually sent in the URL
if (!isset($_GET['id'])) {
    header("Location: Books.php");
    exit();
}

// 2. Safety: Force the ID to be a number to prevent SQL Injection
$id = (int)$_GET['id'];

$rs = odbc_exec($conn, "SELECT * FROM Class WHERE class_id = $id");

// 3. Check if the class actually exists
$row = odbc_fetch_array($rs);
if (!$row) {
    echo "Class not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Class</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Class</h2>
    <form method="post" action="class.php">
        <input type="hidden" name="id" value="<?php echo $row['class_id']; ?>">
        
        <label>Class Name:</label>
        <input type="text" name="class_name" value="<?php echo $row['class_name']; ?>" required>
        
        <label>Section:</label>
        <input type="text" name="section" value="<?php echo $row['section']; ?>">
        
        <div style="margin-top: 10px;">
            <button type="submit" name="update">Update Class</button>
            <a href="class.php" style="margin-left: 10px; color: #666;">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>
