<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.html');
    exit;
}

$student_id = (int)$_SESSION['student_id'];

// fetch student
$stmt = $mysqli->prepare("SELECT id, name, usn, semester FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    echo "Student not found.";
    exit;
}

// fetch attendance rows for this student
$stmt = $mysqli->prepare("
    SELECT s.course_code, s.course_name, a.absents, a.fine
    FROM attendance a
    JOIN subjects s ON a.subject_id = s.id
    WHERE a.student_id = ?
    ORDER BY s.id
");
$stmt->bind_param('i', $student_id);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Details</title>
  <style>
    :root{--blue:#09a9e9;--shadow:0 4px 10px rgba(0,0,0,0.1);font-family:'Segoe UI', Roboto, Arial, sans-serif}
    body{margin:0;background:#f5f7fb;color:#333}
    header{background:var(--blue);color:#fff;padding:16px 22px;box-shadow:var(--shadow);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap}
    .title{font-size:20px;font-weight:600}
    .student-info{display:flex;gap:16px;font-size:14px;flex-wrap:wrap}
    .student-info div{background:rgba(255,255,255,0.12);padding:6px 12px;border-radius:4px}
    .container{padding:18px;max-width:1000px;margin:auto}
    table{width:100%;border-collapse:collapse;background:#fff;box-shadow:var(--shadow);border-radius:8px;overflow:hidden}
    th,td{text-align:left;padding:14px 12px}
    th{background:#f0f4f8;font-weight:600}
    tr:nth-child(even){background:#fafafa}
    .absents{background:#ffeaea;color:#c62828;font-weight:600;padding:6px 12px;border-radius:6px;border:none}
    .fine{background:#e3f2fd;color:#1565c0;font-weight:600;padding:6px 12px;border-radius:6px;border:none}

    /* MOBILE: convert each row to a card (keep content identical) */
    @media (max-width:700px) {
      table, thead, tbody, th, td, tr { display:block; width:100% }
      thead { display:none }
      tr { background:#fff; margin-bottom:14px; border-radius:8px; box-shadow:var(--shadow); overflow:hidden }
      td { display:flex; justify-content:space-between; align-items:center; padding:12px; border-bottom:1px solid #eee; }
      td::before { content: attr(data-label); font-weight:600; color:#555; flex:1; padding-right:10px; }
      td .absents, td .fine { flex-shrink:0; }
      td:nth-child(2) { flex-basis: 60%; text-align:right; }  /* course name area wider */
      td:nth-child(1) { flex-basis: 20%; }
      td:nth-child(3), td:nth-child(4) { flex-basis: 20%; text-align:right; }
    }
  </style>
</head>
<body>
  <header>
    <div class="title">Student Details</div>
    <div class="student-info">
      <div><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></div>
      <div><strong>USN:</strong> <?php echo htmlspecialchars($student['usn']); ?></div>
      <div><strong>Semester:</strong> <?php echo (int)$student['semester']; ?>th</div>
    </div>
  </header>

  <div class="container">
    <table>
      <thead>
        <tr>
          <th>Course Code</th>
          <th>Course Name</th>
          <th>No. of Absent Classes</th>
          <th>Total Fine (₹)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td data-label="Course Code"><?php echo htmlspecialchars($r['course_code']); ?></td>
          <td data-label="Course Name"><?php echo htmlspecialchars($r['course_name']); ?></td>
          <td data-label="Absent Classes"><span class="absents"><?php echo (int)$r['absents']; ?></span></td>
          <td data-label="Total Fine"><span class="fine">₹<?php echo (int)$r['fine']; ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <p style="margin-top:18px;text-align:right"><a href="logout.php">Logout</a></p>
  </div>
</body>
</html>
