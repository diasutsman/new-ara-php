<!DOCTYPE html>
<html>
<head>
    <title><?php echo $title; ?></title>
    <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            background: #f4f6f8;
            font-family: Arial, sans-serif;
        }

        .box {
            max-width: 520px;
            margin: 80px auto;
            background: #fff;
            border-radius: 16px;
            padding: 36px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,.08);
        }

        .icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 34px;
            font-weight: bold;
        }

        .success {
            background: #16a34a;
        }

        .error {
            background: #dc2626;
        }

        h2 {
            color: #111827;
            margin-bottom: 12px;
        }

        p {
            color: #4b5563;
            line-height: 1.6;
        }

        a {
            display: inline-block;
            margin-top: 10px;
            background: #0ea5e9;
            color: white !important;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-lg text-center w-full max-w-lg">
        <div class="icon <?php echo $status; ?>">
            <?php echo $status == "success" ? "✓" : "!"; ?>
        </div>

        <h1 class="text-2xl sm:text-3xl font-bold mb-4"><?php echo $title; ?></h1>
        <p class="text-gray-600 mb-6"><?php echo $message; ?></p>

        <a href="<?php echo $login_url; ?>" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
            Login Sekarang
        </a>
    </div>
</body>
</html>