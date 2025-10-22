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
$student = null;

// Get student ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    $error = 'Invalid student ID.';
} else {
    // Get student information before deletion using subqueries
    $student_query = "
        SELECT 
            s.*,
            (SELECT COUNT(*) FROM students s2 WHERE s2.grade > s.grade) + 1 as grade_rank,
            (SELECT COUNT(*) FROM students s3 WHERE s3.subject = s.subject) as subject_count,
            (SELECT COUNT(*) FROM students s4 WHERE s4.grade = s.grade AND s4.subject = s.subject) as same_grade_subject_count,
            CASE 
                WHEN s.grade IN ('A+', 'A') THEN 'Excellent'
                WHEN s.grade IN ('A-', 'B+') THEN 'Good'
                WHEN s.grade IN ('B', 'B-') THEN 'Average'
                ELSE 'Below Average'
            END as performance_category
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

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    if ($id > 0 && $student) {
        try {
            // Get analytics before deletion for comparison
            $pre_delete_analytics = "
                SELECT 
                    COUNT(*) as total_students,
                    COUNT(CASE WHEN grade IN ('A+', 'A', 'A-') THEN 1 END) as honor_students,
                    COUNT(CASE WHEN subject = :subject THEN 1 END) as subject_students,
                    COUNT(CASE WHEN grade = 'A+' THEN 1 END) as a_plus_students
                FROM students
            ";
            $analytics_stmt = $pdo->prepare($pre_delete_analytics);
            $analytics_stmt->execute(['subject' => $student['subject']]);
            $pre_analytics = $analytics_stmt->fetch(PDO::FETCH_ASSOC);
            
            // Delete the student
            $delete_query = "DELETE FROM students WHERE id = :id";
            $delete_stmt = $pdo->prepare($delete_query);
            $delete_stmt->execute(['id' => $id]);
            
            if ($delete_stmt->rowCount() > 0) {
                $message = 'Student deleted successfully!';
                
                // Get post-deletion analytics for comparison
                $post_delete_analytics = "
                    SELECT 
                        COUNT(*) as total_students,
                        COUNT(CASE WHEN grade IN ('A+', 'A', 'A-') THEN 1 END) as honor_students,
                        COUNT(CASE WHEN subject = :subject THEN 1 END) as subject_students,
                        COUNT(CASE WHEN grade = 'A+' THEN 1 END) as a_plus_students
                    FROM students
                ";
                $post_analytics_stmt = $pdo->prepare($post_delete_analytics);
                $post_analytics_stmt->execute(['subject' => $student['subject']]);
                $post_analytics = $post_analytics_stmt->fetch(PDO::FETCH_ASSOC);
                
                $student = null; // Clear student data after deletion
            } else {
                $error = 'Failed to delete student.';
            }
        } catch(PDOException $e) {
            $error = 'Error deleting student: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student - Student Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Delete Student</h1>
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
        <?php elseif ($message): ?>
            <section class="form-section">
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                
                <?php if (isset($pre_analytics) && isset($post_analytics)): ?>
                <div class="deletion-impact">
                    <h3>System Impact Analysis</h3>
                    <div class="impact-grid">
                        <div class="impact-item">
                            <strong>Total Students:</strong> 
                            <?php echo $pre_analytics['total_students']; ?> → <?php echo $post_analytics['total_students']; ?>
                        </div>
                        <div class="impact-item">
                            <strong>Honor Students:</strong> 
                            <?php echo $pre_analytics['honor_students']; ?> → <?php echo $post_analytics['honor_students']; ?>
                        </div>
                        <div class="impact-item">
                            <strong>A+ Students:</strong> 
                            <?php echo $pre_analytics['a_plus_students']; ?> → <?php echo $post_analytics['a_plus_students']; ?>
                        </div>
                        <div class="impact-item">
                            <strong><?php echo htmlspecialchars($student['subject']); ?> Students:</strong> 
                            <?php echo $pre_analytics['subject_students']; ?> → <?php echo $post_analytics['subject_students']; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="form-actions">
                    <a href="index.php" class="btn btn-primary">View Updated Dashboard</a>
                </div>
            </section>
        <?php elseif ($student): ?>
            <!-- Student Information for Deletion Confirmation -->
            <section class="student-overview">
                <h2>Student to be Deleted</h2>
                <div class="overview-grid">
                    <div class="overview-card">
                        <h3><?php echo htmlspecialchars($student['grade']); ?></h3>
                        <p>Grade</p>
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
                        <h3 class="performance <?php echo strtolower(str_replace(' ', '-', $student['performance_category'])); ?>">
                            <?php echo $student['performance_category']; ?>
                        </h3>
                        <p>Performance</p>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <div class="delete-warning">
                    <h3>⚠️ Warning: This action cannot be undone!</h3>
                    <p>You are about to permanently delete the following student:</p>
                </div>

                <div class="student-details">
                    <div class="detail-row">
                        <strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                    </div>
                    <div class="detail-row">
                        <strong>Grade:</strong> <?php echo htmlspecialchars($student['grade']); ?> (Rank: #<?php echo $student['grade_rank']; ?>)
                    </div>
                    <div class="detail-row">
                        <strong>Subject:</strong> <?php echo htmlspecialchars($student['subject']); ?> (<?php echo $student['subject_count']; ?> students)
                    </div>
                    <div class="detail-row">
                        <strong>Performance:</strong> <?php echo $student['performance_category']; ?>
                    </div>
                    <div class="detail-row">
                        <strong>Same Grade & Subject:</strong> <?php echo $student['same_grade_subject_count']; ?> students
                    </div>
                </div>

                <form method="POST" class="delete-form">
                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                    <div class="form-actions">
                        <button type="submit" name="confirm_delete" class="btn btn-delete">Confirm Delete</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        <?php endif; ?>
    </div>
</body>
</html>

