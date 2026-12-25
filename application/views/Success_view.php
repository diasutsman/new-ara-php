<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Berhasil</title>
    <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

<div class="bg-white p-6 sm:p-10 rounded-2xl shadow-lg text-center w-full max-w-lg">

    <div class="text-green-500 mb-4">
        <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
            </path>
        </svg>
    </div>

    <h1 class="text-2xl sm:text-3xl font-bold mb-4">
        Registrasi Berhasil
    </h1>

    <p class="text-gray-600 mb-6">
        Kami telah mengirimkan email konfirmasi ke email anda.
        <br/><br/>
        Silakan periksa Inbox atau Spam/Junk Mail Anda, kemudian klik tautan aktivasi pada email untuk mengaktifkan akun.
    </p>

    <a href="<?= base_url('login') ?>"
       style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);"
       class="inline-block px-8 py-3 text-white rounded-xl font-bold hover:opacity-90 shadow-md">
        Kembali ke Login
    </a>

</div>

</body>
</html>
