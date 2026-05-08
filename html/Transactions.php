<?php
include 'db.php';

if (isset($_POST['issue'])) {
    $bid = (int)$_POST['book_id'];
    $mid = (int)$_POST['member_id'];
    
    // Calling the Stored Procedure directly
    odbc_exec($conn, "CALL IssueBook($bid, $mid)");
    header("Location: Transactions.php?success=1");
}

$history = odbc_exec($conn, "SELECT t.*, b.Title, m.FullName 
                             FROM Transactions t 
                             JOIN Books b ON t.BookID = b.BookID 
                             JOIN Members m ON t.MemberID = m.MemberID");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Transactions</h1>
        <a href="index.php">Back to Dashboard</a>
        <br>
    
        <h2>Issue a Book</h2>
   
        <form method="post">
            <select name="book_id">
                <?php 
                $avail = odbc_exec($conn, "SELECT * FROM Books WHERE AvailableCopies > 0");
                while($b = odbc_fetch_array($avail)) echo "<option value='".$b['BookID']."'>".$b['Title']."</option>";
                ?>
            </select>
            <input type="number" name="member_id" placeholder="Member ID">
            <button type="submit" name="issue" class="btn">Check Out</button>
        </form>

        <h2>Transaction History</h2>
        <table>
            <tr><th>Book</th><th>Member</th><th>Date</th></tr>
            <?php while($h = odbc_fetch_array($history)) { ?>
                <tr>
                    <td><?php echo $h['Title']; ?></td>
                    <td><?php echo $h['FullName']; ?></td>
                    <td><?php echo $h['IssueDate']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>