<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usn = isset($_POST['usn']) ? trim($_POST['usn']) : '';
    $dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';

    if ($usn === '' || $dob === '') {
        $_SESSION['error'] = 'Please enter both USN and DOB.';
        header('Location: login.html');
        exit;
    }

    // Prepared statement to avoid SQL injection
    $stmt = $mysqli->prepare("SELECT id, name, usn, semester FROM students WHERE usn = ? AND dob = ? LIMIT 1");
    $stmt->bind_param('ss', $usn, $dob); // dob should be YYYY-MM-DD (HTML date provides that)
    $stmt->execute();
    $result = $stmt->get_result();

    if ($student = $result->fetch_assoc()) {
        // Save minimal info in session
        $_SESSION['student_id'] = (int)$student['id'];
        $_SESSION['student_name'] = $student['name'];
        header('Location: dashboard.php');
        exit;
    } else {
        // invalid
        $_SESSION['error'] = 'Invalid USN or DOB';
        header('Location: login.html');
        exit;
    }
} else {
    header('Location: login.html');
    exit;
}
