<?php
session_start();

if (empty($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit;
}

$orderId = (int)$_SESSION['last_order_id'];
unset($_SESSION['last_order_id']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Berhasil | Veloura Skin</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(
                135deg,
                #fff0f6,
                #ffe4ef,
                #fff7fa,
                #fce8f2
            );
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            overflow-x: hidden;
        }

        .success-container {
            position: relative;
            max-width: 520px;
            width: 100%;
            padding: 45px 30px;
            text-align: center;
            background: rgba(255,255,255,.94);
            border-radius: 30px;
            box-shadow: 0 15px 50px rgba(190,110,150,.17);
            border: 1px solid #fff;
            overflow: hidden;
            animation: appear .8s ease;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .top-decoration {
            color: #e8a2c2;
            font-size: 23px;
            letter-spacing: 12px;
            margin-bottom: 18px;
        }

        .success-icon {
            width: 115px;
            height: 115px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffe0ed, #fff0f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 58px;
            box-shadow: 0 8px 25px rgba(220,140,175,.18);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-9px);
            }
        }

        .success-container h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #c66f99;
            margin: 10px 0 12px;
        }

        .subtitle {
            color: #a77b91;
            font-size: 14px;
            letter-spacing: 2px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .success-container p {
            color: #806d79;
            line-height: 1.9;
            font-size: 14px;
        }

        .order-card {
            margin: 27px 0 20px;
            padding: 22px;
            border-radius: 20px;
            background: linear-gradient(135deg, #fff0f6, #fff8fb);
            border: 1px dashed #e9a5c3;
        }

        .order-label {
            color: #a77b91;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .order-number {
            display: block;
            margin-top: 8px;
            color: #bd6590;
            font-size: 25px;
            font-weight: 900;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 9px 20px;
            border-radius: 30px;
            background: #fff0d9;
            color: #c18a42;
            font-size: 12px;
            font-weight: 800;
        }

        .thank-you {
            margin-top: 23px;
            color: #c8759b;
            font-weight: 800;
            font-size: 15px;
        }

        .main-button {
            display: inline-block;
            margin-top: 22px;
            padding: 14px 28px;
            border-radius: 30px;
            background: linear-gradient(135deg, #e9a0bf, #cc79a0);
            color: white !important;
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 7px 18px rgba(205,120,160,.25);
            transition: .3s;
        }

        .main-button:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(205,120,160,.35);
        }

        .bottom-decoration {
            margin-top: 27px;
            color: #dda0bb;
            font-size: 19px;
            letter-spacing: 8px;
        }

        .sparkle {
            position: absolute;
            color: #e8a3c1;
            animation: twinkle 2s infinite alternate;
            pointer-events: none;
        }

        .sparkle.one {
            top: 35px;
            left: 30px;
            font-size: 24px;
        }

        .sparkle.two {
            top: 100px;
            right: 30px;
            font-size: 20px;
            animation-delay: .5s;
        }

        .sparkle.three {
            bottom: 100px;
            left: 25px;
            font-size: 19px;
            animation-delay: 1s;
        }

        .sparkle.four {
            bottom: 35px;
            right: 35px;
            font-size: 25px;
            animation-delay: .7s;
        }

        @keyframes twinkle {
            from {
                opacity: .3;
                transform: scale(.8) rotate(0deg);
            }
            to {
                opacity: 1;
                transform: scale(1.2) rotate(20deg);
            }
        }

        @media(max-width: 480px) {
            .success-container {
                padding: 38px 22px;
            }

            .success-container h1 {
                font-size: 27px;
            }

            .success-icon {
                width: 100px;
                height: 100px;
                font-size: 50px;
            }
        }
    </style>
</head>

<body>

<div class="success-container">

    <span class="sparkle one">✦</span>
    <span class="sparkle two">✧</span>
    <span class="sparkle three">✦</span>
    <span class="sparkle four">✧</span>

    <div class="top-decoration">♡ ✧ ♡</div>

    <div class="success-icon">
        🎀
    </div>

    <div class="subtitle">
        THANK YOU FOR SHOPPING
    </div>

    <h1>Pesanan Berhasil! ♡</h1>

    <p>
        Yeay! Pesananmu berhasil kami terima.
        Terima kasih telah memilih
        <strong>Veloura Skin</strong>
        sebagai teman kecantikanmu.
    </p>

    <div class="order-card">

        <div class="order-label">
            ✨ DETAIL PESANAN ✨
        </div>

        <span class="order-number">
            #<?php echo $orderId; ?>
        </span>

        <div class="status">
            ● Menunggu Konfirmasi
        </div>

    </div>

    <p>
        Pesananmu akan segera kami proses.
        Jangan lupa pantau status pesananmu, ya!
    </p>

    <div class="thank-you">
        Stay Pretty, Stay Confident! ♡
    </div>

    <a href="index.php" class="main-button">
        ✧ Kembali ke Homepage ✧
    </a>

    <div class="bottom-decoration">
        ✦ ♡ ✧ ♡ ✦
    </div>

</div>
<?php include __DIR__ . "/includes/luvie-widget.php"; ?>

</body>
</html>