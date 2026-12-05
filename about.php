<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Library Book Log</title>
    <link rel="stylesheet" href="assets/auth.css">
    <style>
        :root {
            --navy: #1b2a41;
            --gold: #c9a24a;
        }

        body {
            background: #1b2a41;
        }

        /* The section keeps the image's 16:9 shape, so the card in the picture lines up with the text */
        .about-stage {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            background: url('assets/about_bg.png') center / cover no-repeat;
        }

        /* Text area sits inside the cream card of the image */
        .about-content {
            position: absolute;
            left: 15%;
            right: 6%;
            top: 14%;
            bottom: 11%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .about-content h1 {
            font-family: Georgia, serif;
            color: var(--navy);
            font-size: clamp(20px, 3.6vw, 52px);
            margin: 0;
        }

        .rule {
            width: 60%;
            height: 1px;
            background: var(--gold);
            margin: 1.2vw 0 0;
        }

        .lead {
            color: var(--navy);
            font-size: clamp(11px, 1.45vw, 20px);
            line-height: 1.5;
            max-width: 82%;
            margin: 1.4vw 0 0;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.2vw;
            width: 100%;
            margin-top: 2.4vw;
        }

        .feature {
            border: 1px solid var(--gold);
            border-radius: 14px;
            padding: 1.6vw 1vw;
            background: rgba(255, 250, 240, 0.55);
        }

        .icon-box {
            width: 4.4vw;
            height: 4.4vw;
            min-width: 36px;
            min-height: 36px;
            margin: 0 auto;
            background: #b8862b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-box svg {
            width: 55%;
            height: 55%;
            fill: none;
            stroke: #fff8e8;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .feature h3 {
            font-family: Georgia, serif;
            color: var(--navy);
            font-size: clamp(11px, 1.45vw, 20px);
            margin: 1vw 0 0.4vw;
        }

        .feature p {
            color: #333;
            font-size: clamp(9px, 1.1vw, 15px);
            line-height: 1.4;
            margin: 0;
        }

        /* Phones and small tablets: stack the content normally instead of over the image */
        @media (max-width: 800px) {
            .about-stage {
                aspect-ratio: auto;
                min-height: 100vh;
                padding: 40px 16px;
                background-size: cover;
            }
            .about-content {
                position: static;
                padding: 0;
            }
            .about-content h1 { font-size: 28px; }
            .lead { font-size: 16px; max-width: 100%; }
            .features { grid-template-columns: 1fr 1fr; }
            .feature h3 { font-size: 16px; }
            .feature p { font-size: 13px; }
            .icon-box { width: 48px; height: 48px; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">
        <svg viewBox="0 0 64 40" width="40" height="26" fill="none" stroke="#c9a24a" stroke-width="3" stroke-linejoin="round">
            <path d="M32 8 C22 2 12 2 4 6 V36 C12 32 22 32 32 38 C42 32 52 32 60 36 V6 C52 2 42 2 32 8 Z"/>
            <line x1="32" y1="8" x2="32" y2="38"/>
        </svg>
        Library Book Log
    </div>
    <nav class="nav-links">
        <a href="home.php">Home</a>
        <a href="about.php" class="active">About</a>
        <a href="login.php" class="btn-outline">Log In</a>
        <a href="signup.php" class="btn-gold">Sign Up</a>
    </nav>
</header>

<main class="about-stage">
    <div class="about-content">
        <h1>About the System</h1>
        <div class="rule"></div>

        <p class="lead">The Library Book Log is a simple and efficient system for managing library books, students, and library transactions. It helps keep an organized record of books, borrowing activities, and returns in one place.</p>

        <div class="features">
            <div class="feature">
                <div class="icon-box">
                    <svg viewBox="0 0 24 24"><path d="M2 5h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H2z"/><path d="M22 5h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8z"/></svg>
                </div>
                <h3>Book Management</h3>
                <p>Add, update, and keep track of library books.</p>
            </div>

            <div class="feature">
                <div class="icon-box">
                    <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.3-5.5 6.5-5.5s5.7 2 6.5 5.5"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.5c2.6 0 4.5 1.6 5 4.5"/></svg>
                </div>
                <h3>Student Management</h3>
                <p>Maintain a list of registered students.</p>
            </div>

            <div class="feature">
                <div class="icon-box">
                    <svg viewBox="0 0 24 24"><rect x="4" y="14" width="16" height="6" rx="1"/><rect x="6" y="9" width="14" height="5" rx="1"/><rect x="8" y="4" width="12" height="5" rx="1"/><path d="M2 17h4"/></svg>
                </div>
                <h3>Borrowing Transactions</h3>
                <p>Record and monitor books borrowed by students.</p>
            </div>

            <div class="feature">
                <div class="icon-box">
                    <svg viewBox="0 0 24 24"><rect x="4" y="14" width="16" height="6" rx="1"/><rect x="6" y="9" width="14" height="5" rx="1"/><rect x="8" y="4" width="12" height="5" rx="1"/><path d="M20 17h-4"/></svg>
                </div>
                <h3>Return Transactions</h3>
                <p>Record and update the return of borrowed books.</p>
            </div>
        </div>
    </div>
</main>

</body>
</html>
