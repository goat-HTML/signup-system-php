<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['usrname'];
    $pwd = $_POST['pwd'];
    $email = $_POST['email'];
    try {
        require_once 'dbh.inc.php';
        require_once 'signup_model.inc.php';
        require_once 'signup_contr.inc.php';

        //erro handlers 
        $errors = [];
        if (is_input_empty($username, $pwd, $email)) {
            $errors["empty_input"] = "empty input";
        }
        if (is_email_invalid($email)) {
            $errors["invalid_email"] = "invalid email";
        }
        if (is_username_taken($pdo,  $username)) {
            $errors["username_taken"] = "username taken";
        }
        if (is_email_registered($pdo, $email)) {
            $errors["email_registered"] = "email registered";
        }
        require_once 'config_session.inc.php';
        if ($errors) {
            $_SESSION["signup_errors"] = $errors;
            $signupData = [
                'username' => $username,
                'email' => $email,
            ];
            $_SESSION["signup_data"] = $signupData;
            header("location: ../index.php");
            die();
        }
        create_user($pdo, $username, $pwd, $email);
        header("location: ../index.php?signup=success");
        $pdo = null;
        $stmt = null;
        die();
    } catch (PDOException $e) {
        die("query failed: " . $e->getMessage());
    }
} else {
    header("location: ../index.php?error=invalidrequest");
    exit();
}
