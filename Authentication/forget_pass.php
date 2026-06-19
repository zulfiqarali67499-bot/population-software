<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - PopuTrack</title>

    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --primary: #38bdf8;
            --text: #f8fafc;
            --muted: #94a3b8;
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--bg);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            width: 360px;
            background: var(--card);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            animation: fadeUp 0.4s ease;
            border: 1px solid rgba(255,255,255,0.08);
        }

        h2 {
            text-align: center;
            color: var(--text);
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.1);
            background: #0b1220;
            color: var(--text);
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(56,189,248,0.2);
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            color: #001018;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
        }

        .msg {
            text-align: center;
            margin-top: 12px;
            font-size: 13px;
            color: var(--danger);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

<div class="box">

    <h2>Forgot Password</h2>
    <p>Enter your email to receive reset link</p>

    <form method="POST" action="send_reset.php">

        <input type="email" name="email" placeholder="Enter your email" required>

        <button type="submit">Send Reset Link</button>

    </form>

</div>

</body>
</html>