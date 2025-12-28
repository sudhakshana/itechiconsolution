<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, "@gmail.com")) {
        echo "Invalid email. Use a valid @gmail.com address.";
        exit;
    }

    // Password validation
    if (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[a-z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[\W]/", $password)
    ) {
        echo "Password must contain uppercase, lowercase, number, and special character.";
        exit;
    }

    // Confirm password
    if ($password !== $confirm) {
        echo "Passwords do not match.";
        exit;
    }

    // Check if user already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "Email already registered.";
        exit;
    }

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $query = "INSERT INTO users (email, password) VALUES ('$email', '$hashed')";
    if (mysqli_query($conn, $query)) {
        echo "Registration successful";
    } else {
        echo "Registration failed";
    }
}
?>
