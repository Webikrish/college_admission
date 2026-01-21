<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logged Out</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Auto redirect after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=login.php">
</head>
<body style="
    margin:0;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    font-family:'Segoe UI',sans-serif;
">

    <div style="
        background:#ffffff;
        padding:40px 45px;
        border-radius:18px;
        text-align:center;
        max-width:420px;
        width:90%;
        box-shadow:0 20px 50px rgba(0,0,0,0.25);
        animation:fadeIn 0.6s ease;
    ">

        <!-- Icon -->
        <div style="
            width:80px;
            height:80px;
            margin:0 auto 20px;
            border-radius:50%;
            background:#eef2ff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:36px;
            color:#4f46e5;
        ">
            👋
        </div>

        <h2 style="
            margin:0 0 10px;
            font-weight:700;
            color:#1f2937;
        ">
            Logged Out Successfully
        </h2>

        <p style="
            margin:0 0 25px;
            color:#6b7280;
            font-size:15px;
        ">
            You have been securely logged out of the admin panel.
        </p>

        <!-- Loader -->
        <div style="
            width:100%;
            height:6px;
            background:#e5e7eb;
            border-radius:10px;
            overflow:hidden;
            margin-bottom:18px;
        ">
            <div style="
                height:100%;
                width:100%;
                background:linear-gradient(90deg,#4f46e5,#6366f1);
                animation:loading 3s linear forwards;
            "></div>
        </div>

        <small style="color:#9ca3af;">
            Redirecting to login page…
        </small>

        <br><br>

        <a href="login.php" style="
            display:inline-block;
            padding:10px 22px;
            background:#4f46e5;
            color:#fff;
            border-radius:999px;
            text-decoration:none;
            font-size:14px;
            font-weight:500;
            transition:0.3s;
        "
        onmouseover="this.style.background='#4338ca'"
        onmouseout="this.style.background='#4f46e5'">
            Go to Login Now
        </a>
    </div>

    <!-- Animations -->
    <style>
        @keyframes loading {
            from { width: 0%; }
            to { width: 100%; }
        }
        @keyframes fadeIn {
            from { opacity:0; transform:translateY(10px); }
            to { opacity:1; transform:translateY(0); }
        }
    </style>

</body>
</html>
