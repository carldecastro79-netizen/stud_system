<?php
// Database connection
$host = 'sql113.infinityfree.com';
$dbname = 'f0_40217955_student_management';
$username = 'if0_40217955';
$password = 'Karl2025';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $grade = trim($_POST['grade']);
    $subject = trim($_POST['subject']);

    // Validation
    if (empty($first_name) || empty($last_name) || empty($grade) || empty($subject)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            // Check if student already exists using subquery
            $check_query = "
                SELECT COUNT(*) as count 
                FROM students 
                WHERE first_name = :first_name AND last_name = :last_name AND subject = :subject
            ";
            $check_stmt = $pdo->prepare($check_query);
            $check_stmt->execute(['first_name' => $first_name, 'last_name' => $last_name, 'subject' => $subject]);
            $exists = $check_stmt->fetch(PDO::FETCH_ASSOC);

            if ($exists['count'] > 0) {
                $error = 'Student with this name and subject already exists.';
            } else {
                // Insert new student
                $insert_query = "
                    INSERT INTO students (first_name, last_name, grade, subject)
                    VALUES (:first_name, :last_name, :grade, :subject)
                ";
                $insert_stmt = $pdo->prepare($insert_query);
                $insert_stmt->execute([
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'grade' => $grade,
                    'subject' => $subject
                ]);

                $message = 'Student added successfully!';
                // Clear form data
                $_POST = array();
            }
        } catch(PDOException $e) {
            $error = 'Error adding student: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student - Student Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Add New Student</h1>
            <div class="header-actions">
                <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </header>

        <section class="form-section">
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="student-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="grade">Grade *</label>
                        <select id="grade" name="grade" required>
                            <option value="">Select Grade</option>
                            <option value="A+" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                            <option value="A" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'A') ? 'selected' : ''; ?>>A</option>
                            <option value="A-" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                            <option value="B" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'B') ? 'selected' : ''; ?>>B</option>
                            <option value="B-" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                            <option value="C+" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'C+') ? 'selected' : ''; ?>>C+</option>
                            <option value="C" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'C') ? 'selected' : ''; ?>>C</option>
                            <option value="C-" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'C-') ? 'selected' : ''; ?>>C-</option>
                            <option value="D" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'D') ? 'selected' : ''; ?>>D</option>
                            <option value="F" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'F') ? 'selected' : ''; ?>>F</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select Subject</option>
                            <option value="Computer Science" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                            <option value="Mathematics" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                            <option value="Physics" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Physics') ? 'selected' : ''; ?>>Physics</option>
                            <option value="Engineering" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                            <option value="Biology" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Biology') ? 'selected' : ''; ?>>Biology</option>
                            <option value="Chemistry" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Chemistry') ? 'selected' : ''; ?>>Chemistry</option>
                            <option value="Psychology" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Psychology') ? 'selected' : ''; ?>>Psychology</option>
                            <option value="English" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'English') ? 'selected' : ''; ?>>English</option>
                            <option value="History" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'History') ? 'selected' : ''; ?>>History</option>
                            <option value="Art" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Art') ? 'selected' : ''; ?>>Art</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Student</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</body>
</html>

