<?php
// login.php
session_start();
require_once 'db.php'; // Database connection

$message = "";

if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role']; // Get selected role

    // Fetch user based on email and role
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND user_type=?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user'] = $user['id'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['user_name'] = $user['name'];

            // Redirect based on selected role
            if($role == 'admin') {
                header("Location: admin/admin_dashboard.php");
            } elseif($role == 'teacher') {
                header("Location: teacher/teacher_dashboard.php");
            } elseif($role == 'student') {
                header("Location: student/student_dashboard.php");
            }
            exit;
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "No account found with this email and role!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Online Exam System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body {
            background: linear-gradient(to right, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: rgba(255,255,255,0.95);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            width: 350px;
            text-align: center;
        }
        h1 { color: #333; margin-bottom: 25px; }
        form input, form select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        form button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            background: #4facfe;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        form button:hover { background: #00f2fe; }
        .message { margin: 10px 0; color: red; font-size: 14px; }
        .register-link { margin-top: 15px; font-size: 14px; color: #333; }
        .register-link a { color: #43e97b; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <?php if($message) echo "<div class='message'>$message</div>"; ?>
        <form method="POST" onsubmit="return validateForm()">
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <select name="role" id="role" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="login">Login</button>
        </form>
        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

    <script>
        function validateForm() {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const role = document.getElementById('role').value;

            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if(!email.match(emailPattern)) {
                alert("Enter a valid email!");
                return false;
            }
            if(password.length < 6) {
                alert("Password must be at least 6 characters!");
                return false;
            }
            if(role === "") {
                alert("Please select a role!");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
