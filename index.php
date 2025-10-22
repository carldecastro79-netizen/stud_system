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

// Get analytics data using subqueries
$analytics_query = "
    SELECT 
        (SELECT COUNT(*) FROM students) as total_students,
        (SELECT COUNT(*) FROM students WHERE grade IN ('A+', 'A', 'A-')) as honor_students,
        (SELECT COUNT(*) FROM students WHERE subject = 'Computer Science') as cs_students,
        (SELECT COUNT(DISTINCT subject) FROM students) as total_subjects,
        (SELECT COUNT(*) FROM students WHERE grade = 'A+') as a_plus_students
";

try {
    $analytics = $pdo->query($analytics_query)->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage() . "<br><a href='setup_database.php'>Click here to setup the database</a>");
}

// Get ranked students with subqueries for additional insights
$ranking_query = "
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
    ORDER BY 
        CASE s.grade 
            WHEN 'A+' THEN 1
            WHEN 'A' THEN 2
            WHEN 'A-' THEN 3
            WHEN 'B+' THEN 4
            WHEN 'B' THEN 5
            WHEN 'B-' THEN 6
            WHEN 'C+' THEN 7
            WHEN 'C' THEN 8
            WHEN 'C-' THEN 9
            WHEN 'D' THEN 10
            WHEN 'F' THEN 11
        END,
        s.last_name ASC
";

try {
    $students = $pdo->query($ranking_query)->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage() . "<br><a href='setup_database.php'>Click here to setup the database</a>");
}

// Get subject statistics using subqueries
$subject_stats_query = "
    SELECT 
        subject,
        COUNT(*) as student_count,
        COUNT(CASE WHEN grade IN ('A+', 'A', 'A-') THEN 1 END) as honor_count,
        COUNT(CASE WHEN grade = 'A+' THEN 1 END) as a_plus_count,
        COUNT(CASE WHEN grade IN ('A+', 'A') THEN 1 END) as excellent_count
    FROM students s1
    GROUP BY subject
    ORDER BY student_count DESC
";

try {
    $subject_stats = $pdo->query($subject_stats_query)->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage() . "<br><a href='setup_database.php'>Click here to setup the database</a>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Ranking System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Management Ranking System</h1>
            <div class="header-actions">
                <a href="add.php" class="btn btn-primary">Add New Student</a>
            </div>
        </header>

        <!-- Analytics Dashboard -->
        <section class="analytics">
            <h2>System Analytics</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $analytics['total_students']; ?></h3>
                    <p>Total Students</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $analytics['honor_students']; ?></h3>
                    <p>Honor Students (A+/A/A-)</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $analytics['a_plus_students']; ?></h3>
                    <p>A+ Students</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $analytics['total_subjects']; ?></h3>
                    <p>Total Subjects</p>
                </div>
            </div>
        </section>

        <!-- Subject Statistics -->
        <section class="major-stats">
            <h2>Subject Statistics</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Students</th>
                            <th>Honor Students</th>
                            <th>A+ Students</th>
                            <th>Excellent (A+/A)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($subject_stats as $stat): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($stat['subject']); ?></td>
                            <td><?php echo $stat['student_count']; ?></td>
                            <td><?php echo $stat['honor_count']; ?></td>
                            <td><?php echo $stat['a_plus_count']; ?></td>
                            <td><?php echo $stat['excellent_count']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Student Rankings -->
        <section class="student-rankings">
            <h2>Student Rankings</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Name</th>
                            <th>Grade</th>
                            <th>Subject</th>
                            <th>Performance</th>
                            <th>Subject Count</th>
                            <th>Same Grade & Subject</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $student): ?>
                        <tr>
                            <td class="rank">#<?php echo $student['grade_rank']; ?></td>
                            <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                            <td class="gpa"><?php echo htmlspecialchars($student['grade']); ?></td>
                            <td><?php echo htmlspecialchars($student['subject']); ?></td>
                            <td class="performance <?php echo strtolower(str_replace(' ', '-', $student['performance_category'])); ?>">
                                <?php echo $student['performance_category']; ?>
                            </td>
                            <td><?php echo $student['subject_count']; ?></td>
                            <td><?php echo $student['same_grade_subject_count']; ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                                <a href="delete.php?id=<?php echo $student['id']; ?>" class="btn btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>
