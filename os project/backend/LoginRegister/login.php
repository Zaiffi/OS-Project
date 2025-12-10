<?php
session_start();
include('../connection.php');

if (isset($_POST['submit_login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM register WHERE email='$email' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // ✅ Session set with user info including profile pic
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'profile_pic' => $user['profile_pic'] ?? '../../frontend/assets/img/default.png'
        ];

        header("Location: ../../frontend/index.php");
        exit();
    } else {
        echo "Invalid email or password!";
    }
}
