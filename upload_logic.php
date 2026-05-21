<?php
session_start();
include 'connection.php';
include 'profile_helpers.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['submit']) || !isset($_FILES['image'])) {
    header("Location: dashboard.php?error=missing");
    exit;
}

$fileName = $_FILES['image']['name'];
$fileTmpName = $_FILES['image']['tmp_name'];
$fileSize = $_FILES['image']['size'];
$fileError = $_FILES['image']['error'];
$fileActualExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowedExtensions = ['jpg', 'jpeg', 'png'];
$allowedMimeTypes = ['image/jpeg', 'image/png'];

if ($fileError !== UPLOAD_ERR_OK) {
    header("Location: dashboard.php?error=upload");
    exit;
}

if ($fileSize > 2000000) {
    header("Location: dashboard.php?error=size");
    exit;
}

if (!in_array($fileActualExt, $allowedExtensions, true)) {
    header("Location: dashboard.php?error=type");
    exit;
}

$fileInfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($fileInfo, $fileTmpName);
finfo_close($fileInfo);

if (!in_array($mimeType, $allowedMimeTypes, true)) {
    header("Location: dashboard.php?error=type");
    exit;
}

$uploadDir = __DIR__ . '/uploads/profile_pictures';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    header("Location: dashboard.php?error=folder");
    exit;
}

$userId = (int) $_SESSION['user_id'];
$fileNameNew = "profile_user_" . $userId . "_" . time() . "." . $fileActualExt;
$relativeDestination = 'uploads/profile_pictures/' . $fileNameNew;
$absoluteDestination = __DIR__ . '/' . $relativeDestination;

if (!move_uploaded_file($fileTmpName, $absoluteDestination)) {
    header("Location: dashboard.php?error=save");
    exit;
}

$_SESSION['profile_pic_path'] = $relativeDestination;

if (ensure_profile_pic_column($conn)) {
    $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
    $stmt->bind_param("si", $relativeDestination, $userId);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php?upload=success");
    exit;
}

header("Location: dashboard.php?error=database");
exit;
?>
