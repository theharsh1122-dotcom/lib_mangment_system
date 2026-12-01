<?php

session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
    SELECT students.*, users.username
    FROM students
    INNER JOIN users ON students.user_id = users.id
    WHERE students.user_id = '$user_id'
";

$result = mysqli_query($conn, $query);

$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student profile not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile</title>

    <link rel="stylesheet" href="../assets/css/students_profile.css">

</head>

<body>


<div class="sidebar">

    <div class="logo">

        <h2>Library</h2>
        <span>Management System</span>

    </div>

    <nav>

        <a href="dashboard.php">
           🏠 Dashboard
        </a>

        <a href="books.php">
            📚Books
        </a>

        <a href="issued_books.php">
            📗My Issued Books
        </a>

        <a href="profile.php" class="active">
            👥My Profile
        </a>

        <a href="../auth/logout.php" class="logout">
            Logout
        </a>

    </nav>

</div>


<div class="main">


    <header class="topbar">

        <div>

            <h1>My Profile</h1>

            <p>
                View your personal and academic information
            </p>

        </div>

    </header>


    <div class="profile-card">


        <div class="profile-header">

            <div class="profile-avatar">

                <?php
                echo strtoupper(substr($student['name'], 0, 1));
                ?>

            </div>

            <div>

                <h2>
                    <?php echo htmlspecialchars($student['name']); ?>
                </h2>

                <p>Student</p>

            </div>

        </div>


        <div class="section">

            <h3>Personal Information</h3>

            <div class="info-grid">


                <div class="info-item">

                    <span>Full Name</span>

                    <strong>
                        <?php echo htmlspecialchars($student['name']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Father Name</span>

                    <strong>
                        <?php echo htmlspecialchars($student['father_name']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Email</span>

                    <strong>
                        <?php echo htmlspecialchars($student['email']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Mobile</span>

                    <strong>
                        <?php echo htmlspecialchars($student['mobile']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Date of Birth</span>

                    <strong>
                        <?php echo htmlspecialchars($student['dob']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Gender</span>

                    <strong>
                        <?php echo htmlspecialchars($student['gender']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Category</span>

                    <strong>
                        <?php echo htmlspecialchars($student['category']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Address</span>

                    <strong>
                        <?php echo htmlspecialchars($student['address']); ?>
                    </strong>

                </div>


            </div>

        </div>


        <div class="section">

            <h3>Academic Information</h3>

            <div class="info-grid">


                <div class="info-item">

                    <span>Course</span>

                    <strong>
                        <?php echo htmlspecialchars($student['course']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Semester</span>

                    <strong>
                        <?php echo htmlspecialchars($student['semester']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Enrollment Number</span>

                    <strong>
                        <?php echo htmlspecialchars($student['enrollment_no']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Join Date</span>

                    <strong>
                        <?php echo htmlspecialchars($student['join_date']); ?>
                    </strong>

                </div>


            </div>

        </div>


        <div class="section">

            <h3>Login Information</h3>

            <div class="info-grid">


                <div class="info-item">

                    <span>Username</span>

                    <strong>
                        <?php echo htmlspecialchars($student['username']); ?>
                    </strong>

                </div>


                <div class="info-item">

                    <span>Role</span>

                    <strong>Student</strong>

                </div>


            </div>

        </div>


    </div>

</div>


</body>

</html>