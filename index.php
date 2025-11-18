<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تبریک تولد</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Tahoma, sans-serif;
            background: url('Screenshot 2025-11-18 213537.png') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            text-align: center;
        }

        .overlay {
            background: rgba(0,0,0,0.4);
            min-height: 100vh;
            padding: 20px;
        }

        h1 {
            font-size: 28px;
            margin-top: 30px;
            text-shadow: 2px 2px #000;
        }

        .card {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 16px;
            margin: 20px auto;
            max-width: 420px;
            backdrop-filter: blur(8px);
        }

        textarea {
            width: 100%;
            height: 120px;
            border-radius: 12px;
            border: none;
            padding: 10px;
            font-size: 16px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            background: #ff4081;
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 18px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #ff79a3;
        }

        /* Жүрек анимациясы */
        .heart {
            position: absolute;
            color: #ff2d55;
            font-size: 24px;
            animation: floatUp 3s linear infinite;
        }

        @keyframes floatUp {
            0% { transform: translateY(0) scale(1); opacity: 1; }
            100% { transform: translateY(-200px) scale(1.5); opacity: 0; }
        }
    </style>
</head>
<body>
<div class="overlay">
    <h1>🎉 تبریک تولد به عزیزترین خاله دنیا 🎉</h1>

    <div class="card">
        <p>پیام تبریک خود را بنویسید:</p>
        <form method="POST" action="save.php">
            <textarea name="message" placeholder="پیام خود را وارد کنید..." required></textarea>
            <button type="submit">ارسال پیام</button>
        </form>
    </div>
</div>

<script>
    // Жүрек анимациясы
    setInterval(() => {
        let heart = document.createElement('div');
        heart.className = 'heart';
        heart.style.left = Math.random() * window.innerWidth + 'px';
        heart.innerHTML = '❤️';
        document.body.appendChild(heart);
        setTimeout(()=>heart.remove(), 3000);
    }, 500);
</script>

</body>
</html>
