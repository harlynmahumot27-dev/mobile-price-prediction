<?php
// CALL CONNECTION FILE
include 'connection.php';
include 'profile_helpers.php';
session_start();

// REMOVE THIS if you don't want it to always show
// echo "Connected successfully";

// IF FORM IS SUBMITTED
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST['first_name']);
    $middle_initial = trim($_POST['middle_initial']);
    $last_name = trim($_POST['last_name']);
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];
    $email = strtolower(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $checkStmt = $conn->prepare("SELECT id FROM users WHERE LOWER(TRIM(email)) = ? LIMIT 1");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $existingUser = $checkStmt->get_result();

    if ($existingUser->num_rows > 0) {
        echo "<script>alert('This email is already registered. Please login instead.'); window.location='login.php';</script>";
        exit;
    }

    $checkStmt->close();

    // INSERT DATA
    $stmt = $conn->prepare("INSERT INTO users 
    (first_name, middle_initial, last_name, birthdate, gender, email, password) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssss", 
        $first_name, 
        $middle_initial, 
        $last_name, 
        $birthdate, 
        $gender, 
        $email, 
        $password
    );

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['user'] = trim($first_name . ' ' . $last_name);
        $_SESSION['user_email'] = $email;
        $_SESSION['profile_pic_path'] = '';
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('❌ Error: ".$stmt->error."');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - Mobile Price</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-wrapper">
    <div class="logo-container">
        <img src="image/1.png" alt="Logo">
    </div>

    <h1>Create Account</h1>

    <form method="POST">

        <div class="input-row">
            <div class="field-group">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="field-group">
                <label>M.I.</label>
                <input type="text" name="middle_initial">
            </div>
        </div>

        <div class="field-group">
            <label>Last Name</label>
            <input type="text" name="last_name" required>
        </div>

        <div class="input-row">
            <div class="field-group">
                <label>Date of Birth</label>
                <input type="date" name="birthdate" required>
            </div>
            <div class="field-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option disabled selected>Select</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>
        </div>

        <div class="field-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="field-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="signup-btn">Sign Up</button>
        <p class="footer-text">Already have an account? <a href="login.php">Login here</a></p>

    </form>
</div>

</body>
</html>
