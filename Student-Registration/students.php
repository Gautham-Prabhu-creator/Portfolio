<?php
require_once "db.php";

$result = $mysqli->query(
    "SELECT full_name, student_id, email, phone, department, semester, gender, address, created_at
     FROM students
     ORDER BY created_at DESC, id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page-shell">
    <header class="hero confirmation-hero">
        <div class="hero-copy">
            <span class="academic-badge">ACADEMIC YEAR 2026-27</span>
            <h1>Registered Students</h1>
            <p>View all students in the registration directory.</p>
        </div>
        <a class="view-link" href="index.html"><span>&larr;</span><span>Back to Registration</span></a>
    </header>

    <section class="confirmation-card">
        <?php if (!$result): ?>
            <div class="error-state">Unable to load registered students.</div>
        <?php elseif ($result->num_rows === 0): ?>
            <div class="empty-state">
                <h2>No registrations yet</h2>
                <p>Submit the registration form to add the first student.</p>
                <a class="btn btn-primary" style="display:inline-grid;place-items:center;text-decoration:none" href="index.html">Register Student</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Student ID / USN</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Gender</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($student = $result->fetch_assoc()):
                            $address = nl2br(htmlspecialchars($student["address"]));
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student["full_name"]); ?></td>
                                <td><strong><?php echo htmlspecialchars($student["student_id"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($student["email"]); ?></td>
                                <td><?php echo htmlspecialchars($student["phone"]); ?></td>
                                <td><?php echo htmlspecialchars($student["department"]); ?></td>
                                <td><?php echo htmlspecialchars($student["semester"]); ?></td>
                                <td><?php echo htmlspecialchars($student["gender"]); ?></td>
                                <td><?php echo $address; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
