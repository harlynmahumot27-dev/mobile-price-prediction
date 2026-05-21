<?php
function default_profile_picture($name) {
    return "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=FFC107&color=111";
}

function user_table_has_profile_pic_column($conn) {
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_pic'");
    return $result && $result->num_rows > 0;
}

function ensure_profile_pic_column($conn) {
    if (user_table_has_profile_pic_column($conn)) {
        return true;
    }

    return $conn->query("ALTER TABLE users ADD profile_pic VARCHAR(255) NULL") === true;
}

function get_user_profile_picture($conn, $user_id, $fallback_name) {
    if (!$user_id || !user_table_has_profile_pic_column($conn)) {
        return default_profile_picture($fallback_name);
    }

    $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!empty($user['profile_pic']) && file_exists(__DIR__ . '/' . $user['profile_pic'])) {
        $_SESSION['profile_pic_path'] = $user['profile_pic'];
        return $user['profile_pic'];
    }

    return default_profile_picture($fallback_name);
}
?>
