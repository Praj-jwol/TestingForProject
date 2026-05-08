-- 1. Create the Database
CREATE DATABASE IF NOT EXISTS LibraryDB;
USE LibraryDB;

-- 2. Drop existing tables to ensure a clean start (Order matters due to FKs)
DROP TABLE IF EXISTS Transactions;
DROP TABLE IF EXISTS Books;
DROP TABLE IF EXISTS Members;
DROP TABLE IF EXISTS Authors;

-- 3. Create Authors Table
CREATE TABLE Authors (
    AuthorID INT PRIMARY KEY,
    AuthorName VARCHAR(100) NOT NULL,
    Bio TEXT
);

-- 4. Create Members Table
CREATE TABLE Members (
    MemberID INT PRIMARY KEY,
    FullName VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE,
    JoinDate DATE NOT NULL
);

-- 5. Create Books Table (Linked to Authors)
CREATE TABLE Books (
    BookID INT PRIMARY KEY,
    Title VARCHAR(255) NOT NULL,
    ISBN VARCHAR(20),
    AuthorID INT,
    AvailableCopies INT DEFAULT 5,
    FOREIGN KEY (AuthorID) REFERENCES Authors(AuthorID) ON DELETE SET NULL
);

-- 6. Create Transactions Table (Linked to Books and Members)
CREATE TABLE Transactions (
    TransactionID INT AUTO_INCREMENT PRIMARY KEY,
    BookID INT,
    MemberID INT,
    IssueDate DATE NOT NULL,
    ReturnDate DATE DEFAULT NULL,
    FOREIGN KEY (BookID) REFERENCES Books(BookID),
    FOREIGN KEY (MemberID) REFERENCES Members(MemberID)
);

-- 7. [Indexing Concept]
-- Speed up searching by Book Title (Essential for your Books.php search bar)
CREATE INDEX idx_book_title ON Books(Title);

-- 8. [View Concept] 
-- Simplifies your PHP code so you don't have to write JOINs constantly
CREATE VIEW View_BookDetails AS
SELECT 
    b.BookID, 
    b.Title, 
    b.ISBN, 
    b.AvailableCopies, 
    a.AuthorName
FROM Books b
JOIN Authors a ON b.AuthorID = a.AuthorID;

-- 9. [Stored Procedure Concept]
-- Handles borrowing a book: inserts a record AND reduces the library stock in one call
DELIMITER //
CREATE PROCEDURE IssueBook(IN p_BookID INT, IN p_MemberID INT)
BEGIN
    -- Start Transaction Logic
    INSERT INTO Transactions (BookID, MemberID, IssueDate) 
    VALUES (p_BookID, p_MemberID, CURDATE());
    
    -- Update Book Inventory
    UPDATE Books 
    SET AvailableCopies = AvailableCopies - 1 
    WHERE BookID = p_BookID;
END //
DELIMITER ;

-- 10. [Sample Data]
INSERT INTO Authors VALUES (1, 'J.K. Rowling', 'Author of Harry Potter');
INSERT INTO Authors VALUES (2, 'George R.R. Martin', 'Author of Game of Thrones');

INSERT INTO Books (BookID, Title, ISBN, AuthorID, AvailableCopies) VALUES 
(101, 'Harry Potter and the Sorcerers Stone', '9780590353403', 1, 5),
(102, 'A Game of Thrones', '9780553103540', 2, 3);

INSERT INTO Members VALUES (1, 'John Doe', 'john@example.com', CURDATE());
