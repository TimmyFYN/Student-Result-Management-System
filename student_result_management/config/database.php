<?php
session_start();
date_default_timezone_set('Africa/Lagos');

// Base URL for links and redirects. Update this if the project folder name changes.
define('BASE_URL', '/student_result_management');
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_result_db');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Create a secure PDO connection to MySQL.
 * This function also creates the database if it does not exist.
 */
function getDbConnection()
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $pdo->exec('CREATE DATABASE IF NOT EXISTS ' . DB_NAME);
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return $pdo;
    } catch (PDOException $e) {
        die('Database connection failed: ' . $e->getMessage());
    }
}

/**
 * Create tables automatically on first run.
 */
function initializeDatabase()
{
    $pdo = getDbConnection();

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            matric_number VARCHAR(50) NOT NULL UNIQUE,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            gender VARCHAR(20) NOT NULL,
            department VARCHAR(100) NOT NULL,
            level VARCHAR(20) NOT NULL,
            date_of_birth DATE NOT NULL,
            phone_number VARCHAR(20) NOT NULL,
            email VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_department (department),
            INDEX idx_level (level)
        ) ENGINE=InnoDB"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            course_code VARCHAR(20) NOT NULL UNIQUE,
            course_title VARCHAR(150) NOT NULL,
            credit_unit INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_course_code (course_code)
        ) ENGINE=InnoDB"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS results (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            course_id INT NOT NULL,
            score INT NOT NULL,
            grade VARCHAR(2) NOT NULL,
            grade_point INT NOT NULL,
            quality_point INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
            INDEX idx_student (student_id),
            INDEX idx_course (course_id)
        ) ENGINE=InnoDB"
    );

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute(['admin']);
    if (!$stmt->fetch()) {
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $insertUser = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
        $insertUser->execute(['admin', $passwordHash]);
    }

    $studentCount = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    if ($studentCount == 0) {
        $students = [
            ['2024001', 'Amina', 'Ali', 'Female', 'Computer Science', '400', '2002-04-10', '08012345678', 'amina@example.com'],
            ['2024002', 'Blessing', 'Okafor', 'Female', 'Computer Science', '400', '2002-03-15', '08012345679', 'blessing@example.com'],
            ['2024003', 'Chinedu', 'Adebayo', 'Male', 'Computer Science', '400', '2001-06-21', '08012345680', 'chinedu@example.com'],
            ['2024004', 'Dami', 'Ife', 'Female', 'Information Technology', '300', '2003-01-12', '08012345681', 'dami@example.com'],
            ['2024005', 'Emeka', 'Nwosu', 'Male', 'Information Technology', '300', '2002-09-03', '08012345682', 'emeka@example.com'],
            ['2024006', 'Faith', 'Bello', 'Female', 'Software Engineering', '400', '2002-11-27', '08012345683', 'faith@example.com'],
            ['2024007', 'George', 'Musa', 'Male', 'Software Engineering', '400', '2001-08-16', '08012345684', 'george@example.com'],
            ['2024008', 'Hannah', 'Sule', 'Female', 'Cyber Security', '300', '2003-02-05', '08012345685', 'hannah@example.com'],
            ['2024009', 'Ibrahim', 'Yusuf', 'Male', 'Cyber Security', '300', '2002-05-20', '08012345686', 'ibrahim@example.com'],
            ['2024010', 'Joy', 'Okoli', 'Female', 'Computer Science', '200', '2004-07-18', '08012345687', 'joy@example.com'],
            ['2024011', 'Kelechi', 'Eze', 'Male', 'Computer Science', '200', '2004-10-02', '08012345688', 'kelechi@example.com'],
            ['2024012', 'Linda', 'Bassey', 'Female', 'Information Technology', '200', '2004-01-09', '08012345689', 'linda@example.com'],
            ['2024013', 'Musa', 'Garba', 'Male', 'Software Engineering', '300', '2003-04-14', '08012345690', 'musa@example.com'],
            ['2024014', 'Nneka', 'Oke', 'Female', 'Software Engineering', '300', '2002-12-28', '08012345691', 'nneka@example.com'],
            ['2024015', 'Olu', 'Akin', 'Male', 'Cyber Security', '400', '2001-11-11', '08012345692', 'olu@example.com'],
            ['2024016', 'Precious', 'Udo', 'Female', 'Computer Science', '100', '2005-03-19', '08012345693', 'precious@example.com'],
            ['2024017', 'Quincy', 'Akan', 'Male', 'Information Technology', '100', '2005-06-25', '08012345694', 'quincy@example.com'],
            ['2024018', 'Ruth', 'Fashola', 'Female', 'Software Engineering', '100', '2005-08-30', '08012345695', 'ruth@example.com'],
            ['2024019', 'Samuel', 'Tayo', 'Male', 'Cyber Security', '100', '2005-02-17', '08012345696', 'samuel@example.com'],
            ['2024020', 'Tina', 'Edo', 'Female', 'Computer Science', '200', '2004-09-24', '08012345697', 'tina@example.com'],
        ];

        $insertStudent = $pdo->prepare('INSERT INTO students (matric_number, first_name, last_name, gender, department, level, date_of_birth, phone_number, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($students as $student) {
            $insertStudent->execute($student);
        }
    }

    $courseCount = $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    if ($courseCount == 0) {
        $courses = [
            ['CSC101', 'Introduction to Computing', 3],
            ['CSC102', 'Programming Fundamentals', 3],
            ['CSC201', 'Data Structures', 3],
            ['CSC202', 'Database Systems', 3],
            ['CSC301', 'Operating Systems', 3],
            ['CSC302', 'Software Engineering', 3],
            ['CSC401', 'Computer Networks', 3],
            ['CSC402', 'Artificial Intelligence', 3],
            ['MAT201', 'Discrete Mathematics', 2],
            ['STA301', 'Statistics for Computing', 2],
        ];

        $insertCourse = $pdo->prepare('INSERT INTO courses (course_code, course_title, credit_unit) VALUES (?, ?, ?)');
        foreach ($courses as $course) {
            $insertCourse->execute($course);
        }
    }

    $resultCount = $pdo->query('SELECT COUNT(*) FROM results')->fetchColumn();
    if ($resultCount == 0) {
        $studentIds = $pdo->query('SELECT id FROM students ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
        $courseIds = $pdo->query('SELECT id FROM courses ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($studentIds) && !empty($courseIds)) {
            $insertResult = $pdo->prepare('INSERT INTO results (student_id, course_id, score, grade, grade_point, quality_point) VALUES (?, ?, ?, ?, ?, ?)');
            for ($i = 0; $i < 100; $i++) {
                $studentId = $studentIds[$i % count($studentIds)];
                $courseId = $courseIds[$i % count($courseIds)];
                $score = rand(40, 95);
                $creditUnit = $pdo->query('SELECT credit_unit FROM courses WHERE id = ' . (int)$courseId)->fetchColumn();
                $gradeData = calculateGradeData($score, (int)$creditUnit);
                $insertResult->execute([$studentId, $courseId, $score, $gradeData['grade'], $gradeData['grade_point'], $gradeData['quality_point']]);
            }
        }
    }
}

/**
 * Redirect unauthenticated users to the login page.
 */
function requireLogin()
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

/**
 * Save a flash message for the next request.
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

/**
 * Show and clear stored flash messages.
 */
function showFlashMessages()
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($flash['type']) . ' alert-dismissible fade show" role="alert">' . e($flash['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
}

/**
 * Escape output for safe HTML rendering.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Convert a date string into a friendly format.
 */
function formatDate($date)
{
    return date('d M Y', strtotime($date));
}

/**
 * Calculate grade, grade point and quality point for a score.
 */
function calculateGradeData($score, $creditUnit)
{
    if ($score >= 70) {
        $grade = 'A';
        $gradePoint = 5;
    } elseif ($score >= 60) {
        $grade = 'B';
        $gradePoint = 4;
    } elseif ($score >= 50) {
        $grade = 'C';
        $gradePoint = 3;
    } elseif ($score >= 45) {
        $grade = 'D';
        $gradePoint = 2;
    } elseif ($score >= 40) {
        $grade = 'E';
        $gradePoint = 1;
    } else {
        $grade = 'F';
        $gradePoint = 0;
    }

    return [
        'grade' => $grade,
        'grade_point' => $gradePoint,
        'quality_point' => $gradePoint * $creditUnit,
    ];
}

initializeDatabase();
?>
