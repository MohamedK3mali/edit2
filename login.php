<?php
session_start();
include "conn.php";
$login_error = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    $sql = "SELECT *
            FROM users_login
            JOIN students ON users_login.login_id = students.join_code
            WHERE users_login.login_id = '$id'
              AND users_login.password = '$password'
              AND students.role = '$role'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['user'] = mysqli_fetch_assoc($result);
        if ($role == 'student') {
            header("Location: Student.php");
        } elseif ($role == 'ta') {
            header("Location: ta.php");
        } elseif ($role == 'Administrator') {
            header("Location: index.php");
        } else {
            header("Location: prof.php");
        }
        exit;
    } else {
        $login_error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>EELU</title>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Welcome to EELU University</h2>
                <p>Sign in to your account</p>
            </div>
          <form id="loginForm" class="login-form" method="POST" action="">
                <!--  SELECT  -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <select id="role" name="role" required>
                            <option value="" disabled selected>Login As</option>
                            <option >Student</option>
                            <option >Administrator</option>
                            <option >prof</option>
                            <option >ta</option>
                        </select>
                        <label for="role"></label>
                        <span class="focus-border"></span>
                    </div>
                </div>
                <!-- ID -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="id" name="id" required placeholder="ID" pattern="[0-9]+"
                            title="Numbers only">
                        <label for="id">ID</label>
                        <span class="focus-border"></span>
                    </div>
                </div>
                <!-- password -->
                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="password" id="password" name="password" required placeholder="Password">
                        <label for="password">Password</label>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <span class="eye-icon"></span>
                        </button>
                        <span class="focus-border"></span>
                    </div>
                </div>
                <!-- remember me  -->
                <div class="form-options">
                    <label class="remember-wrapper">
                        <input type="checkbox" id="remember">
                        <span class="checkbox-label">
                            <span class="checkmark"></span>
                            Remember me
                        </span>
                    </label>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>
                <!-- Sign in  -->

                <button type="submit" class="login-btn btn">
                    <span class="btn-text">Sign In</span>
                    <span class="btn-loader"></span>
                </button>

            </form>
                  
        </div>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="script.js"></script>
                  <?php if ($login_error): ?>
                <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: 'Invalid ID, Password, or Role. Please try again.',
                    confirmButtonText: 'OK'
                });
                </script>
                <?php endif; ?>
</body>
</html>