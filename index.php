<?php
require 'includes/config_session.inc.php';
require 'includes/signup_view.inc.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | League Style</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cinzel', serif;
            background: linear-gradient(120deg, #0a1428, #091428);
            color: #f0e6d2;
            min-height: 100vh;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: #111827;
            border: 1px solid #c89b3c;
            box-shadow: 0 0 20px rgba(200, 155, 60, 0.25);
            animation: fadeUp 1s ease;
        }

        .auth-title {
            text-align: center;
            margin-bottom: 1rem;
            text-shadow: 0 0 10px #c89b3c;
        }

        .form-control {
            background: #0a1428;
            border: 1px solid #c89b3c;
            color: #f0e6d2;
        }

        .form-control:focus {
            background: #0a1428;
            color: #f0e6d2;
            border-color: #f0e6d2;
            box-shadow: none;
        }

        .btn-gold {
            background: #c89b3c;
            color: #091428;
            font-weight: bold;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px #c89b3c;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">

                    <!-- LOGIN -->
                    <div class="card auth-card p-4 mb-4">
                        <h3 class="auth-title">Login</h3>
                        <form action="includes/login.inc.php" method="POST">
                            <div class="mb-3">
                                <input type="text" name="usrname" class="form-control" placeholder="Username">
                            </div>
                            <div class="mb-3">
                                <input type="password" name="pwd" class="form-control" placeholder="Password">
                            </div>
                            <div class="d-grid">
                                <button class="btn btn-gold">Login</button>
                            </div>
                        </form>
                    </div>

                    <!-- SIGNUP -->
                    <div class="card auth-card p-4">
                        <h3 class="auth-title">Sign Up</h3>
                        <form action="includes/signup.inc.php" method="POST">
                            <?php signup_inputs(); ?>
                            <div class="d-grid mt-3">
                                <button class="btn btn-gold">Create Account</button>
                            </div>
                        </form>

                        <div class="text-warning text-center mt-3">
                            <?php cheack_signup_errors(); ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>