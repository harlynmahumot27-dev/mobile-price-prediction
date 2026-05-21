<?php
include 'connection.php';
include 'profile_helpers.php';
session_start();

$message = '';

if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $message = 'Logged out successfully.';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE LOWER(TRIM(email)) = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user'] = trim($user['first_name'] . ' ' . $user['last_name']);
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['profile_pic_path'] = !empty($user['profile_pic']) ? $user['profile_pic'] : '';

            header("Location: dashboard.php");
            exit;
        }

        $message = 'Wrong password.';

    } else {

        $message = 'User not found.';
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mobile Price</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($message !== ''): ?>
    <script>
        alert('<?php echo htmlspecialchars($message, ENT_QUOTES); ?>');
    </script>
<?php endif; ?>

<div class="form-wrapper">

    <div class="logo-container">
        <img src="image/1.png" alt="Logo">
    </div>

    <h1>Login</h1>

    <form method="POST" autocomplete="off">

        <div class="field-group">
            <label>Email</label>

            <input 
                type="text"
                name="email"
                placeholder="Enter your email"
                autocomplete="off"
                required
            >
        </div>

        <div class="field-group password-wrapper">
            <label>Password</label>

            <input 
                type="password"
                name="password"
                placeholder="Enter your password"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="signup-btn">
            Login
        </button>

        <p class="footer-text">
            Don't have an account?
            <a href="register.php">Sign Up here</a>
        </p>

    </form>

</div>

</body>
</html>