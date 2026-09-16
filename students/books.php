<?php

session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$query = "SELECT * FROM books";

if ($search != "") {
    $query .= " WHERE book_name LIKE '%$search%'
                OR author LIKE '%$search%'
                OR category LIKE '%$search%'";
}

$query .= " ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Books</title>

    <link rel="stylesheet" href="../assets/css/student_books.css">

</head>

<body>

<div class="sidebar">

    <div class="logo">

        <h2>Library</h2>
        <span>Management System</span>

    </div>

    <nav>

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="books.php" class="active">
            Books
        </a>

        <a href="issued_books.php">
            My Issued Books
        </a>

        <a href="profile.php">
            My Profile
        </a>

        <a href="../auth/logout.php" class="logout">
            Logout
        </a>

    </nav>

</div>


<div class="main">

    <header class="topbar">

        <div>

            <h1>Library Books</h1>

            <p>
                Browse books available in the library
            </p>

        </div>

    </header>


    <div class="search-box">

        <form method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search book, author or category..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">
                Search
            </button>

        </form>

    </div>


    <div class="books-container">

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($book = mysqli_fetch_assoc($result)) {

        ?>

        <div class="book-card">

            <div class="book-icon">
                📚
            </div>

            <div class="book-details">

                <h2>
                    <?php echo htmlspecialchars($book['book_name']); ?>
                </h2>

                <p>
                    <strong>Author:</strong>
                    <?php echo htmlspecialchars($book['author']); ?>
                </p>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($book['category']); ?>
                </p>

                <p>
                    <strong>Quantity:</strong>
                    <?php echo $book['quantity']; ?>
                </p>

            </div>

            <div class="availability">

                <?php if ($book['quantity'] > 0) { ?>

                    <span class="available">
                        Available
                    </span>

                <?php } else { ?>

                    <span class="unavailable">
                        Not Available
                    </span>

                <?php } ?>

            </div>

        </div>

        <?php

            }

        } else {

        ?>

            <div class="no-books">
                No books found.
            </div>

        <?php } ?>

    </div>

</div>

</body>

</html>