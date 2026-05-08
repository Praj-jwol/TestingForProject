<?php
include 'auth.php'; // Ensure user is logged in
include 'db.php';   // Connect to database

// Fetch counts for the Dashboard Stats
// We use odbc_exec to run the query and odbc_fetch_array to get the count
$bookCount = odbc_fetch_array(odbc_exec($conn, "SELECT COUNT(*) AS total FROM Books"))['total'];
$memberCount = odbc_fetch_array(odbc_exec($conn, "SELECT COUNT(*) AS total FROM Members"))['total'];
$issuedCount = odbc_fetch_array(odbc_exec($conn, "SELECT COUNT(*) AS total FROM Transactions WHERE ReturnDate IS NULL"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Management App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">
        <h1>Library Management System</h1>
        <p style="text-align: center;">Welcome! Use the links below to manage the database.</p>
        
        <div class="stats-grid">
            <div class="stat-card" >
                <h3>Total Books</h3>
                <p><?php echo $bookCount; ?></p>
            </div>
            <div class="stat-card" >
                <h3>Active Members</h3>
                <p><?php echo $memberCount; ?></p>
            </div>
            <div class="stat-card" >
                <h3>Books Issued</h3>
                <p><?php echo $issuedCount; ?></p>
            </div>
        </div>

        

        <nav>
            <ul>
                <li><a href="Books.php"> Manage Books</a></li>
                <li><a href="Members.php">Manage Members</a></li>
                <li><a href="Authors.php"> Manage Authors</a></li>
                <li><a href="Transactions.php">Manage Transactions</a></li>
                <li><a href="logout.php" style="color: red;">Logout</a></li>
            </ul>
        </nav>
    </div> </body>
</html>