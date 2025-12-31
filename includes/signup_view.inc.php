<?php

declare(strict_types=1);

function signup_inputs()
{
    // USERNAME
    if (
        isset($_SESSION["signup_data"]["username"]) &&
        !isset($_SESSION["signup_errors"]["username_taken"])
    ) {
        echo '
        <div class="mb-3">
            <input
                type="text"
                name="usrname"
                class="form-control bg-dark text-light border-warning"
                placeholder="Username"
                value="' . htmlspecialchars($_SESSION["signup_data"]["username"]) . '">
        </div>';
    } else {
        echo '
        <div class="mb-3">
            <input
                type="text"
                name="usrname"
                class="form-control bg-dark text-light border-warning"
                placeholder="Username">
        </div>';
    }

    // PASSWORD
    echo '
    <div class="mb-3">
        <input
            type="password"
            name="pwd"
            class="form-control bg-dark text-light border-warning"
            placeholder="Password">
    </div>';

    // EMAIL
    if (
        isset($_SESSION["signup_data"]["email"]) &&
        !isset($_SESSION["signup_errors"]["email_registered"]) &&
        !isset($_SESSION["signup_errors"]["invalid_email"])
    ) {
        echo '
        <div class="mb-3">
            <input
                type="text"
                name="email"
                class="form-control bg-dark text-light border-warning"
                placeholder="E-mail"
                value="' . htmlspecialchars($_SESSION["signup_data"]["email"]) . '">
        </div>';
    } else {
        echo '
        <div class="mb-3">
            <input
                type="text"
                name="email"
                class="form-control bg-dark text-light border-warning"
                placeholder="E-mail">
        </div>';
    }
}

function cheack_signup_errors()
{
    if (isset($_SESSION["signup_errors"])) {
        $errors = $_SESSION['signup_errors'];
        echo '<br>';
        foreach ($errors as $error) {
            echo '<p style="color:red;">' . htmlspecialchars($error) . '</p>';
        }
        unset($_SESSION['signup_errors']);
    } else if (isset($_GET['signup']) && $_GET['signup'] === 'success') {
        echo '<br>';
        echo '<p style="color:green;">Signup successful!</p>';
    }
}
