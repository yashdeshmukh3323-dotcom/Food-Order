<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Prevent duplicate email
$check = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($check->num_rows > 0) {
    echo "<script>alert('Email already exists'); window.location='register.html';</script>";
    exit();
}

// Insert user
$sql = "INSERT INTO users (name, email, password) 
        VALUES ('$name', '$email', '$hashed')";

if ($conn->query($sql)) {
    echo "<script>alert('Registration successful'); window.location='login.html';</script>";
} else {
    echo "<script>alert('Error'); window.location='register.html';</script>";
}
?>