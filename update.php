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

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $grade = trim($_POST['grade']);
    $subject = trim($_POST['subject']);

    // Validation
    if ($id <= 0) {
        $error = 'Invalid student ID.';
    } elseif (empty($first_name) || empty($last_name) || empty($grade) || empty($subject)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            // Check if student exists
            $check_exists_query = "SELECT id FROM students WHERE id = :id";
            $check_exists_stmt = $pdo->prepare($check_exists_query);
            $check_exists_stmt->execute(['id' => $id]);
            
            if (!$check_exists_stmt->fetch()) {
                $error = 'Student not found.';
            } else {
                // Check if student with same name and subject already exists for other students using subquery
                $check_duplicate_query = "
                    SELECT COUNT(*) as count 
                    FROM students 
                    WHERE first_name = :first_name AND last_name = :last_name AND subject = :subject 
                    AND id != :id
                ";
                $check_duplicate_stmt = $pdo->prepare($check_duplicate_query);
                $check_duplicate_stmt->execute([
                    'first_name' => $first_name, 
                    'last_name' => $last_name,
                    'subject' => $subject,
                    'id' => $id
                ]);
                $duplicate_exists = $check_duplicate_stmt->fetch(PDO::FETCH_ASSOC);

                if ($duplicate_exists['count'] > 0) {
                    $error = 'Student with this name and subject already exists for another student.';
                } else {
                    // Update student with subquery to track changes
                    $update_query = "
                        UPDATE students 
                        SET 
                            first_name = :first_name,
                            last_name = :last_name,
                            grade = :grade,
                            subject = :subject,
                            updated_at = CURRENT_TIMESTAMP
                        WHERE id = :id
                    ";
                    
                    $update_stmt = $pdo->prepare($update_query);
                    $update_stmt->execute([
                        'id' => $id,
                        'first_name' => $first_name,
                        'last_name' => $last_name,
                        'grade' => $grade,
                        'subject' => $subject
                    ]);

                    if ($update_stmt->rowCount() > 0) {
                        $message = 'Student updated successfully!';
                        
                        // Get updated student info for display
                        $updated_student_query = "
                            SELECT 
                                s.*,
                                (SELECT COUNT(*) FROM students s2 WHERE s2.grade > s.grade) + 1 as new_grade_rank,
                                (SELECT COUNT(*) FROM students s3 WHERE s3.subject = s.subject) as new_subject_count
                            FROM students s
                            WHERE s.id = :id
                        ";
                        $updated_stmt = $pdo->prepare($updated_student_query);
                        $updated_stmt->execute(['id' => $id]);
                        $updated_student = $updated_stmt->fetch(PDO::FETCH_ASSOC);
                    } else {
                        $error = 'No changes were made.';
                    }
                }
            }
        } catch(PDOException $e) {
            $error = 'Error updating student: ' . $e->getMessage();
        }
    }
} else {
    $error = 'Invalid request method.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student - Student Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Update Student</h1>
            <div class="header-actions">
                <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </header>

        <section class="form-section">
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                
                <?php if (isset($updated_student)): ?>
                <div class="update-summary">
                    <h3>Updated Student Information</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <strong>Name:</strong> <?php echo htmlspecialchars($updated_student['first_name'] . ' ' . $updated_student['last_name']); ?>
                        </div>
                        <div class="summary-item">
                            <strong>New Grade:</strong> <?php echo htmlspecialchars($updated_student['grade']); ?>
                        </div>
                        <div class="summary-item">
                            <strong>New Subject:</strong> <?php echo htmlspecialchars($updated_student['subject']); ?>
                        </div>
                        <div class="summary-item">
                            <strong>Grade Rank:</strong> #<?php echo $updated_student['new_grade_rank']; ?>
                        </div>
                        <div class="summary-item">
                            <strong>Students in Subject:</strong> <?php echo $updated_student['new_subject_count']; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="form-actions">
                    <a href="index.php" class="btn btn-primary">View Dashboard</a>
                    <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-secondary">Edit Again</a>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
                    <?php if (isset($id) && $id > 0): ?>
                        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Try Again</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
