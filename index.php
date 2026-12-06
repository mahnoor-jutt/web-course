<?php
session_start();

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [
        ['name' => 'Ayesha Khan', 'email' => 'ayesha@gmail.com', 'course' => 'Web Development'],
        ['name' => 'Ali Ahmed', 'email' => 'ali@gmail.com', 'course' => 'PHP Programming']
    ];
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $course !== '') {
        $_SESSION['students'][] = [
            'name' => $name,
            'email' => $email,
            'course' => $course
        ];
        $message = 'Student registered successfully!';
    } else {
        $message = 'Please enter valid information in all fields.';
    }
}

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <header>
        <div>
            <h1>Student Management</h1>
            <p>Web Development Coursework Project</p>
        </div>
        <span class="tag">Admin Dashboard</span>
    </header>

    <section class="welcome">
        <h2>Welcome to Student Portal 👋</h2>
        <p>Manage student registrations in one place.</p>
    </section>

    <section class="stats">
        <div class="stat-card">
            <h3><?php echo count($_SESSION['students']); ?></h3>
            <p>Total Students</p>
        </div>
        <div class="stat-card">
            <h3>3</h3>
            <p>Technologies Used</p>
        </div>
    </section>

    <section class="form-section">
        <h2>Register New Student</h2>

        <?php if ($message !== ''): ?>
            <p class="message"><?php echo safe($message); ?></p>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <input type="text" name="name" placeholder="Student Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <select name="course" required>
                <option value="">Select Course</option>
                <option value="Web Development">Web Development</option>
                <option value="PHP Programming">PHP Programming</option>
                <option value="JavaScript">JavaScript</option>
                <option value="Database Systems">Database Systems</option>
            </select>

            <button type="submit">Register Student</button>
        </form>
    </section>

    <section class="table-section">
        <h2>Registered Students</h2>

        <input type="text" id="searchInput"
               placeholder="Search students...">

        <div class="table-wrapper">
            <table id="studentTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($_SESSION['students'] as $index => $student): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo safe($student['name']); ?></td>
                        <td><?php echo safe($student['email']); ?></td>
                        <td><?php echo safe($student['course']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer>
        <p>Developed for Web Programming Assignment #01</p>
    </footer>

</div>

<script src="script.js"></script>
</body>
</html>