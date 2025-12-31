<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>League of Legends | Demo</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cinzel', serif;
            background: linear-gradient(120deg, #0a1428, #091428);
            color: #f0e6d2;
            overflow-x: hidden;
        }

        /* HERO */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            animation: fadeIn 2s ease-in-out;
        }

        .hero h1 {
            font-size: 4rem;
            animation: glow 2.5s infinite alternate;
        }

        /* BUTTON */
        .btn-gold {
            background: #c89b3c;
            border: none;
            color: #091428;
            padding: 12px 30px;
            font-size: 1.2rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-gold:hover {
            transform: scale(1.1);
            box-shadow: 0 0 25px #c89b3c;
        }

        /* CARD ANIMATION */
        .champ-card {
            background: #111827;
            border: 1px solid #c89b3c;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            animation: slideUp 1.5s ease forwards;
        }

        .champ-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 0 20px rgba(200, 155, 60, 0.6);
        }

        /* KEYFRAMES */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 5px #c89b3c;
            }

            to {
                text-shadow: 0 0 25px #c89b3c;
            }
        }
    </style>
</head>

<body>

    <!-- HERO SECTION -->
    <section class="hero">
        <div>
            <h1>League of Legends</h1>
            <p class="lead mt-3">Choose your champion. Enter the Rift.</p>
            <button class="btn btn-gold mt-4">Play Now</button>
        </div>
    </section>

    <!-- CHAMPIONS -->
    <section class="container py-5">
        <h2 class="text-center mb-5">Featured Champions</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card champ-card p-3 text-center">
                    <h4>Ahri</h4>
                    <p>The Nine-Tailed Fox</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card champ-card p-3 text-center">
                    <h4>Yasuo</h4>
                    <p>The Unforgiven</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card champ-card p-3 text-center">
                    <h4>Jinx</h4>
                    <p>The Loose Cannon</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center py-4" style="border-top:1px solid #c89b3c;">
        <small>Fan-made demo • Not affiliated with Riot Games</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>