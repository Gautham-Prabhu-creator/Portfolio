<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

function cleanInput($value) {
    return trim(htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8"));
}

$fullName = cleanInput($_POST["fullName"] ?? "");
$studentId = strtoupper(cleanInput($_POST["studentId"] ?? ""));
$email = strtolower(cleanInput($_POST["email"] ?? ""));
$phone = cleanInput($_POST["phone"] ?? "");
$department = cleanInput($_POST["department"] ?? "");
$semester = cleanInput($_POST["semester"] ?? "");
$gender = cleanInput($_POST["gender"] ?? "");
$address = cleanInput($_POST["address"] ?? "");

$allowedDepartments = [
    "Computer Science and Engineering (CSE)",
    "Information Science and Engineering (ISE)",
    "Electronics and Communication Engineering (ECE)",
    "Mechanical Engineering (ME)",
    "Civil Engineering (CE)",
    "Electrical and Electronics Engineering (EEE)"
];
$allowedSemesters = [
    "1st Semester", "2nd Semester", "3rd Semester", "4th Semester",
    "5th Semester", "6th Semester", "7th Semester", "8th Semester"
];
$allowedGenders = ["Male", "Female", "Other"];

$errors = [];
if (strlen($fullName) < 3) $errors[] = "Please enter a valid full name.";
if ($studentId === "") $errors[] = "Please enter a Student ID / USN.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) $errors[] = "Please enter a valid 10-digit Indian mobile number.";
if (!in_array($department, $allowedDepartments, true)) $errors[] = "Please select a valid department.";
if (!in_array($semester, $allowedSemesters, true)) $errors[] = "Please select a valid semester.";
if (!in_array($gender, $allowedGenders, true)) $errors[] = "Please select a valid gender.";
if (strlen($address) < 10) $errors[] = "Please enter a valid address.";

if ($errors) {
    http_response_code(400);
    $errorHtml = implode("<br>", array_map("htmlspecialchars", $errors));
} else {
    $check = $mysqli->prepare("SELECT id FROM students WHERE student_id = ? LIMIT 1");
    $check->bind_param("s", $studentId);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        http_response_code(409);
        $errorHtml = "A student with Student ID / USN <strong>" . htmlspecialchars($studentId) . "</strong> is already registered.";
    } else {
        $insert = $mysqli->prepare(
            "INSERT INTO students (full_name, student_id, email, phone, department, semester, gender, address)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $insert->bind_param(
            "ssssssss",
            $fullName,
            $studentId,
            $email,
            $phone,
            $department,
            $semester,
            $gender,
            $address
        );

        if ($insert->execute()) {
            $registrationSuccess = true;
        } else {
            http_response_code(500);
            $errorHtml = "The registration could not be saved. Please try again.";
        }
    }
    $check->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration <?php echo isset($registrationSuccess) ? "Successful" : "Error"; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page-shell">
    <header class="hero confirmation-hero">
        <div class="hero-copy">
            <?php if (!empty($registrationSuccess)): ?>
                <div class="status-icon" aria-hidden="true">&#10003;</div>
                <span class="academic-badge">REGISTRATION SUCCESSFUL</span>
                <h1>Thank you, <?php echo htmlspecialchars($fullName); ?>!</h1>
                <p>Your information has been added to the student directory.</p>
            <?php else: ?>
                <span class="academic-badge">REGISTRATION NOT COMPLETED</span>
                <h1>Unable to register</h1>
                <p>Please review the information and try again.</p>
            <?php endif; ?>
        </div>
    </header>

    <section class="confirmation-card">
        <?php if (!empty($registrationSuccess)): ?>
            <dl class="details-grid">
                <div class="detail-item"><dt>Full Name</dt><dd><?php echo htmlspecialchars($fullName); ?></dd></div>
                <div class="detail-item"><dt>Student ID / USN</dt><dd><?php echo htmlspecialchars($studentId); ?></dd></div>
                <div class="detail-item"><dt>Email Address</dt><dd><?php echo htmlspecialchars($email); ?></dd></div>
                <div class="detail-item"><dt>Phone Number</dt><dd><?php echo htmlspecialchars($phone); ?></dd></div>
                <div class="detail-item"><dt>Department</dt><dd><?php echo htmlspecialchars($department); ?></dd></div>
                <div class="detail-item"><dt>Semester</dt><dd><?php echo htmlspecialchars($semester); ?></dd></div>
                <div class="detail-item"><dt>Gender</dt><dd><?php echo htmlspecialchars($gender); ?></dd></div>
                <div class="detail-item full"><dt>Address</dt><dd><?php echo nl2br(htmlspecialchars($address)); ?></dd></div>
            </dl>
            <div class="form-actions">
                <a class="btn btn-primary" style="display:grid;place-items:center;text-decoration:none" href="students.php">View Registered Students</a>
                <a class="btn btn-secondary" style="display:grid;place-items:center;text-decoration:none" href="index.html">Register Another</a>
            </div>
        <?php else: ?>
            <div class="error-state">
                <p><?php echo $errorHtml; ?></p>
                <div class="form-actions" style="justify-content:center">
                    <a class="btn btn-primary" style="display:grid;place-items:center;text-decoration:none" href="index.html">Back to Form</a>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
