<?php 


session_start();
require './conection.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $errors = [];

    // email validation
    if (empty($email)) {
        $errors['email'] = "Please enter your email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email";
    }

    // password validation
    if (empty($password)) {
        $errors['password'] = "Please enter your password";
    }

    // If no validation errors
    if (empty($errors)) {

        // Fetch user by email
        $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $run   = mysqli_query($connection, $query);
        $user  = mysqli_fetch_assoc($run);

        if ($user) {
            // check password
            if (password_verify($password, $user['password'])) {

                // check role
                if ($user['role'] == "admin") {
                    header("Location: ./welcome.php");
                    exit;
                } else {
                    header("Location: ./Sign-in.php");
                    exit;
                }

            } else {
                $errors['password'] = "Incorrect password";
            }

        } else {
            $errors['email'] = "Email not found";
        }
    }

    // Store errors and redirect
    $_SESSION['errors'] = $errors;
    header("Location: ./Sign-in.php");
    exit;

} else {
    header("Location: ./Sign-in.php");
    exit;
}
?>













?>