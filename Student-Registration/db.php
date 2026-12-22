<?php
// Update these values only if your local MySQL setup uses different credentials.
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "student_registration";

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);

if ($mysqli->connect_error) {
    http_response_code(500);
    exit("Database connection failed. Start MySQL in XAMPP and verify db.php credentials.");
}

// Create the database and table automatically for a simple local setup.
$mysqli->query("CREATE DATABASE IF NOT EXISTS `{$DB_NAME}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
if (!$mysqli->select_db($DB_NAME)) {
    http_response_code(500);
    exit("Unable to select the student_registration database.");
}

$createTableSql = "
CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(10) NOT NULL,
    department VARCHAR(100) NOT NULL,
    semester VARCHAR(30) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    address VARCHAR(500) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_student_id (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if (!$mysqli->query($createTableSql)) {
    http_response_code(500);
    exit("Unable to create the students table.");
}
