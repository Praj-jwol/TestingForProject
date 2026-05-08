<?php
include 'auth.php';
include 'db.php';

// --- 1. PAGINATION CONFIG ---
$limit = 5; // Books per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- 2. SEARCH LOGIC ---
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Query to get total records for pagination calculation
$count_query = "SELECT COUNT(*) AS total FROM View_BookDetails WHERE Title LIKE '%$search%'";
$count_rs = odbc_exec($conn, $count_query);
$total_rows = odbc_fetch_array($count_rs)['total'];
$total_pages = ceil($total_rows / $limit);

// Main Query with LIMIT and OFFSET (Note: MySQL syntax)
$query = "SELECT * FROM View_BookDetails 
          WHERE Title LIKE '%$search%' 
          LIMIT $offset, $limit";
$rs = odbc_exec($conn, $query);

// --- 3. ADD BOOK LOGIC ---
if (isset($_POST['add_book'])) {
    $id     = (int)$_POST['id'];
    $title  = $_POST['title'];
    $isbn   = $_POST['isbn'];
    $aid    = (int)$_POST['author_id'];
    $copies = (int)$_POST['copies'];
    
    $sql = "INSERT INTO Books (BookID, Title, ISBN, AuthorID, AvailableCopies) 
            VALUES ($id, '$title', '$isbn', $aid, $copies)";
            
    if (odbc_exec($conn, $sql)) {
        header("Location: Books.php?page=$page");
        exit();
    } else {
        echo "<script>alert('Error: " . odbc_errormsg($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Book Catalog</h1>
        <a href="index.php">Back to Dashboard</a>

        <form method="post">
            <h3>Add New Book</h3>
            <input type="number" name="id" placeholder="Book ID" required>
            <input type="text" name="title" placeholder="Title" required>
            <input type="text" name="isbn" placeholder="ISBN">
            <input type="number" name="copies" placeholder="Copies" value="1">
            <select name="author_id" required>
                <option value="">-- Select Author --</option>
                <?php 
                $auth_list = odbc_exec($conn, "SELECT * FROM Authors");
                while($a = odbc_fetch_array($auth_list)) {
                    echo "<option value='".$a['AuthorID']."'>".$a['AuthorName']."</option>";
                }
                ?>
            </select>
            <button type="submit" name="add_book">Save to Library</button>
        </form>

        <form method="get">
            <input type="text" name="search" placeholder="Search title..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>

        <table>
            <tr><th>Title</th><th>Author</th><th>Status</th></tr>
            <?php while($row = odbc_fetch_array($rs)) { ?>
                <tr>
                    <td><?php echo $row['Title']; ?></td>
                    <td><?php echo $row['AuthorName']; ?></td>
                    <td>
                        <span class="badge <?php echo ($row['AvailableCopies'] > 0) ? 'badge-available' : 'badge-borrowed'; ?>">
                            <?php echo ($row['AvailableCopies'] > 0) ? "Available (".$row['AvailableCopies'].")" : "Out of Stock"; ?>
                        </span>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="Books.php?page=<?php echo $page - 1; ?>&search=<?php echo $search; ?>">&laquo; Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="Books.php?page=<?php echo $i; ?>&search=<?php echo $search; ?>" 
                   style="<?php if($i == $page) echo 'background-color: #4CAF50; color: white;'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="Books.php?page=<?php echo $page + 1; ?>&search=<?php echo $search; ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>