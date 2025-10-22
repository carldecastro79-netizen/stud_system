<?php
// Database connection
$host = 'sql113.infinityfree.com';
$dbname = 'if0_40217955_student_management';
$username = 'if0_40217955';
$password = 'Karl2025';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$error = '';
$student = null;

// Get student ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    $error = 'Invalid student ID.';
} else {
    // Fetch student data with ranking information using subqueries
    $student_query = "
        SELECT 
            s.*,
            (SELECT COUNT(*) FROM students s2 WHERE s2.grade > s.grade) + 1 as grade_rank,
            (SELECT COUNT(*) FROM students s3 WHERE s3.subject = s.subject) as subject_count,
            (SELECT COUNT(*) FROM students s4 WHERE s4.grade = s.grade AND s4.subject = s.subject) as same_grade_subject_count
        FROM students s
        WHERE s.id = :id
    ";
    
    $stmt = $pdo->prepare($student_query);
    $stmt->execute(['id' => $id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        $error = 'Student not found.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Student Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Student</h1>
            <div class="header-actions">
                <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </header>

        <?php if ($error): ?>
            <section class="form-section">
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </section>
        <?php else: ?>
            <!-- Student Performance Overview -->
            <section class="student-overview">
                <h2>Current Student Overview</h2>
                <div class="overview-grid">
                    <div class="overview-card">
                        <h3><?php echo htmlspecialchars($student['grade']); ?></h3>
                        <p>Current Grade</p>
                    </div>
                    <div class="overview-card">
                        <h3><?php echo htmlspecialchars($student['subject']); ?></h3>
                        <p>Subject</p>
                    </div>
                    <div class="overview-card">
                        <h3><?php echo $student['subject_count']; ?></h3>
                        <p>Students in Subject</p>
                    </div>
                    <div class="overview-card">
                        <h3><?php echo $student['same_grade_subject_count']; ?></h3>
                        <p>Same Grade & Subject</p>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <form method="POST" action="update.php" class="student-form">
                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="grade">Grade *</label>
                            <select id="grade" name="grade" required>
                                <option value="A+" <?php echo ($student['grade'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                                <option value="A" <?php echo ($student['grade'] == 'A') ? 'selected' : ''; ?>>A</option>
                                <option value="A-" <?php echo ($student['grade'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                                <option value="B+" <?php echo ($student['grade'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                                <option value="B" <?php echo ($student['grade'] == 'B') ? 'selected' : ''; ?>>B</option>
                                <option value="B-" <?php echo ($student['grade'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                                <option value="C+" <?php echo ($student['grade'] == 'C+') ? 'selected' : ''; ?>>C+</option>
                                <option value="C" <?php echo ($student['grade'] == 'C') ? 'selected' : ''; ?>>C</option>
                                <option value="C-" <?php echo ($student['grade'] == 'C-') ? 'selected' : ''; ?>>C-</option>
                                <option value="D" <?php echo ($student['grade'] == 'D') ? 'selected' : ''; ?>>D</option>
                                <option value="F" <?php echo ($student['grade'] == 'F') ? 'selected' : ''; ?>>F</option>
                            </select>
                            <small>Current: <?php echo htmlspecialchars($student['grade']); ?> | Students in Subject: <?php echo $student['subject_count']; ?></small>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <select id="subject" name="subject" required>
                                <option value="Computer Science" <?php echo ($student['subject'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Mathematics" <?php echo ($student['subject'] == 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                                <option value="Physics" <?php echo ($student['subject'] == 'Physics') ? 'selected' : ''; ?>>Physics</option>
                                <option value="Engineering" <?php echo ($student['subject'] == 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                                <option value="Biology" <?php echo ($student['subject'] == 'Biology') ? 'selected' : ''; ?>>Biology</option>
                                <option value="Chemistry" <?php echo ($student['subject'] == 'Chemistry') ? 'selected' : ''; ?>>Chemistry</option>
                                <option value="Psychology" <?php echo ($student['subject'] == 'Psychology') ? 'selected' : ''; ?>>Psychology</option>
                                <option value="English" <?php echo ($student['subject'] == 'English') ? 'selected' : ''; ?>>English</option>
                                <option value="History" <?php echo ($student['subject'] == 'History') ? 'selected' : ''; ?>>History</option>
                                <option value="Art" <?php echo ($student['subject'] == 'Art') ? 'selected' : ''; ?>>Art</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Student</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        <?php endif; ?>
    </div>
</body>
</html>

