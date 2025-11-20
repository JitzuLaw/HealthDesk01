<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

// Check if user is already logged in, redirect based on role
if (isset($_SESSION['user_id']) && isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: ../Pages/AdminPage.php');
    } else {
        header('Location: homepage.html');
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $sql = "SELECT * FROM users WHERE username = :username";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['username' => $username]);
            
            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                
                // Check password - works with both hashed and plain text
                $password_correct = false;
                
                if (password_verify($password, $user['password'])) {
                    $password_correct = true;
                } elseif ($password === $user['password']) {
                    $password_correct = true;
                }
                
                if ($password_correct) {
                    
                    // REMOVED: status checks (approved / pending / rejected)

                    session_regenerate_id(true);
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['student_id'] = isset($user['student_id']) ? $user['student_id'] : '';
                    $_SESSION['grade_level'] = isset($user['grade_level']) ? $user['grade_level'] : '';
                    $_SESSION['strand'] = isset($user['strand']) ? $user['strand'] : '';
                    $_SESSION['role'] = isset($user['role']) ? $user['role'] : 'student';
                    $_SESSION['logged_in'] = true;
                    
                    // Redirect based on role
                    if ($_SESSION['role'] === 'admin') {
                        header('Location: ../Pages/AdminPage.php');
                    } else {
                        header('Location: homepage.php');
                    }
                    exit;

                } else {
                    $error = 'Invalid username or password.';
                }

            } else {
                $error = 'Invalid username or password.';
            }
        } catch(PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $error = 'System error. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HealthDesk</title>
    <link rel="stylesheet" href="index.css?=v11">
</head>
<body>
    <div class="login-container">
        <form class="login-form" method="POST" action="">
            <h2>HealthDesk</h2>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="username">Fullname:</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-login">Login</button>
            
            <div class="register-link">
                <p>Don't have an account? <a href="registration.php">Register here</a></p>
            </div>
            <div class="register-link">
                <a href="admin_login.php">Admin Login</a></p>
            </div>
        </form>
    </div>
</body>
</html>