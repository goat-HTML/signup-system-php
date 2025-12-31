<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['usrname'];
    $pwd = $_POST['pwd'];


    try {
        require_once 'dbh.inc.php';
        require_once 'login_model.inc.php';
        require_once 'login_contr.inc.php';
        //erro handlers 
        $errors = [];
        if (is_input_empty($username, $pwd)) {
            $errors["empty_input"] = "empty input";
        }

        $result = get_user($pdo, $username);

        if (is_username_wrong($result)) {
            $errors["login_incorrect"] = "incorrect login info!";
        }
        if (!is_username_wrong($result) && is_password_wrong($pwd, $result['pwd'])) {
            $errors["login_incorrect"] = "incorrect login info!";
        }

        require_once 'config_session.inc.php';
        if ($errors) {
            $_SESSION["signup_errors"] = $errors;

            header("location: ../index.php");
            die();
        }
        header("Location: ../frontend.php?login=success");
        exit();
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    exit();
}
