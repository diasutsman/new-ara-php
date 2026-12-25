<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
  <title><?php echo APP_NAME; ?> | Log in</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    @media (max-width: 639px) {
      .login-form {
        max-width: calc(100vw - 4rem) !important;
      }
    }
  </style>
</head>

<body class="min-h-screen bg-white">
  <div class="flex flex-col" style="
   min-height: 100vh;
  background-image: url('<?php echo base_url(); ?>dist/img/bg-login.png');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  ">
    <div class="flex-1 flex flex-col lg:flex-row">
      <div class="w-full lg:w-5/12 relative px-6 sm:px-16 py-10 sm:py-12 flex flex-col justify-center lg:pl-[120px] sm:pl-16 lg:pt-[70px]">
        <div class="mb-10">
          <a href="<?php echo base_url() ?>">
            <img src="<?php echo base_url(); ?>dist/img/logo.png" alt="Logo" class="h-10 w-auto">
          </a>
        </div>

        <h1 class="text-4xl sm:text-5xl font-bold text-black mb-2">Login</h1>
        <p class="text-gray-400 text-sm leading-5 mb-10">
          Sign in to start your session. <span class="block sm:inline">Don't have an account? <a href="<?php echo base_url(); ?>login/register" class="text-sky-500 hover:underline font-semibold">REGISTER</a></span>
        </p>

        <!-- <?php if ($this->session->flashdata('success')): ?>
          <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-lg text-sm">
            <?php echo $this->session->flashdata('success'); ?>
          </div>
        <?php endif; ?> -->

        <?php if (isset($err) && $err): ?>
          <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm">
            <?php echo $err; ?>
          </div>
        <?php endif; ?>

        <form action="<?php echo base_url() ?>Login/confirm" method="post" x-data="{ showPassword: false }" class="login-form w-full max-w-sm">
          <div class="mb-6">
            <label class="block text-black text-base font-bold leading-5 mb-1">Username</label>
            <input type="text"
              name="username"
              id="username"
              placeholder="Enter your username"
              class="w-full bg-transparent border-b border-black pb-2 text-sm text-gray-600 placeholder-gray-400 outline-none focus:border-sky-500 transition-colors">
          </div>

          <div class="mb-8">
            <label class="block text-black text-base font-bold leading-5 mb-1">Password</label>
            <div class="relative">
              <input :type="showPassword ? 'text' : 'password'"
                name="password"
                id="password"
                placeholder="Enter your password"
                class="w-full bg-transparent border-b border-black pb-2 text-sm text-gray-600 placeholder-gray-400 outline-none focus:border-sky-500 transition-colors pr-10">
              <button type="button" @click="showPassword = !showPassword"
                class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600" aria-label="Toggle password visibility">
                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
              </button>
            </div>
          </div>

          <button type="submit"
            style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);"
            class="w-full sm:w-56 h-12 text-white font-bold text-base rounded-[10px] hover:opacity-90 transition-all duration-200 shadow-md hover:shadow-lg">
            LOGIN
          </button>
        </form>
      </div>

      <div class="hidden lg:flex lg:w-7/12 items-center justify-center p-8">
        <img src="<?php echo base_url(); ?>dist/img/login_illustration.svg"
          alt="Login Illustration"
          class="w-full h-auto object-contain">
      </div>
    </div>

    <?php include "includes/footer2.php" ?>
  </div>
</body>

</html>
