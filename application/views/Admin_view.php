<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- Favicon -->
  <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
  <?  // include "includes/include_js_css.php"; 
  ?>
  <title><?php echo APP_NAME; ?> | Administrator Log in</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="min-h-screen bg-white">

  <!-- Main Layout -->
  <div class="flex flex-col" style="
  /* background: linear-gradient(358.99deg, #00AEF0 -4.3%, rgba(255, 255, 255, 0.5) 47.19%);  */
  /* box-shadow: 0px 4px 5.5px rgba(0, 0, 0, 0.13); */
   min-height: 100vh;
  background-image: url('<?php echo base_url(); ?>dist/img/bg-login.png');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  ">

    <!-- Content Area -->
    <div class="flex-1 flex flex-col lg:flex-row">

      <!-- Left: Form Section -->
      <div class="w-full lg:w-5/12 relative px-6 sm:px-16 py-10 sm:py-12 flex flex-col justify-center lg:pl-[120px] sm:pl-16 lg:pt-[70px]">
  
        <!-- Logo -->
        <div class="mb-10">
          <img src="<?php echo base_url(); ?>dist/img/logo.png" alt="Logo" class="h-8 w-auto">
        </div>

        <!-- Title -->
        <h1 class="text-3xl sm:text-5xl font-bold text-black mb-2">Administation Login</h1>
        <p class="text-gray-400 text-sm leading-5 mb-10">
          Sign in to start your admin session. Don't have an account? <a href="<?php echo base_url(); ?>Admin/register" class="text-sky-500 hover:underline font-semibold">REGISTER</a>
        </p>

        <!-- Success Message -->
        <?php if ($this->session->flashdata('success')): ?>
          <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-lg text-sm">
            <?php echo $this->session->flashdata('success'); ?>
          </div>
        <?php endif; ?>

        <!-- Error Message -->
        <?php if ($this->session->flashdata('error')): ?>
          <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm">
            <?php echo $this->session->flashdata('error'); ?>
          </div>
        <?php elseif (isset($err) && $err): ?>
          <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm">
            <?php echo $err; ?>
          </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="<?php echo base_url(); ?>Admin/confirm" method="post" class="space-y-6">
          
          <!-- Username Input -->
          <div>
            <label class="block text-gray-400 text-xs uppercase font-bold mb-2 tracking-wider">Username</label>
            <div class="relative">
              <input type="text" 
                name="username" 
                placeholder="Username"
                required
                class="w-full h-12 px-4 rounded-[10px] bg-white text-black text-sm border border-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-400 placeholder-gray-300 transition-all">
              <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Password Input -->
          <div x-data="{ showPassword: false }">
            <label class="block text-gray-400 text-xs uppercase font-bold mb-2 tracking-wider">Password</label>
            <div class="relative">
              <input :type="showPassword ? 'text' : 'password'" 
                name="password" 
                placeholder="Password"
                required
                class="w-full h-12 px-4 pr-10 rounded-[10px] bg-white text-black text-sm border border-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-400 placeholder-gray-300 transition-all">
              <button type="button" 
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Login Button -->
          <button type="submit"
            style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);"
            class="w-full sm:w-56 h-12 text-white font-bold text-base rounded-[10px] hover:opacity-90 transition-all duration-200 shadow-md hover:shadow-lg">
            LOGIN
          </button>
        </form>

        <!-- Social Login -->
        <!-- <div class="mt-10">
          <p class="text-gray-400 text-xs mb-4">or login with</p>
          <div class="flex items-center gap-4">
            <button class="w-9 h-9 flex items-center justify-center rounded-full 
            
             hover:shadow transition-all">
              <svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_74_507)">
                  <path d="M12.1926 1.15111C8.69557 2.36427 5.67973 4.66688 3.58806 7.72073C1.49639 10.7746 0.439155 14.4187 0.571638 18.1178C0.704121 21.8169 2.01934 25.3761 4.32412 28.2725C6.62889 31.1689 9.80173 33.2498 13.3766 34.2097C16.2748 34.9576 19.3113 34.9904 22.225 34.3054C24.8646 33.7125 27.3049 32.4443 29.3071 30.6249C31.3909 28.6735 32.9034 26.1911 33.6821 23.4445C34.5284 20.4576 34.679 17.3166 34.1223 14.2624H17.8473V21.0136H27.2727C27.0843 22.0904 26.6806 23.1181 26.0858 24.0352C25.491 24.9523 24.7173 25.74 23.811 26.3511C22.66 27.1124 21.3626 27.6247 20.002 27.855C18.6374 28.1088 17.2377 28.1088 15.8731 27.855C14.49 27.5691 13.1816 26.9982 12.0313 26.1788C10.1833 24.8707 8.79564 23.0122 8.06644 20.8687C7.32492 18.685 7.32492 16.3176 8.06644 14.1339C8.5855 12.6033 9.44357 11.2096 10.5766 10.057C11.8732 8.7137 13.5148 7.75353 15.3212 7.28179C17.1276 6.81005 19.029 6.84499 20.8168 7.38275C22.2135 7.81148 23.4906 8.56055 24.5465 9.57025C25.6093 8.51296 26.6702 7.45294 27.7293 6.39018C28.2762 5.81869 28.8723 5.27455 29.411 4.68939C27.7992 3.18953 25.9074 2.02244 23.8438 1.25502C20.0859 -0.109461 15.9742 -0.14613 12.1926 1.15111Z" fill="white" />
                  <path d="M12.1925 1.15122C15.9738 -0.146904 20.0855 -0.1112 23.8437 1.25239C25.9076 2.02503 27.7987 3.19773 29.4082 4.70317C28.8613 5.28833 28.2843 5.83521 27.7265 6.40396C26.6656 7.46307 25.6055 8.51854 24.5464 9.57036C23.4905 8.56066 22.2134 7.81159 20.8167 7.38286C19.0295 6.84321 17.1281 6.80626 15.3213 7.27606C13.5144 7.74587 11.8718 8.70428 10.5738 10.0461C9.44075 11.1988 8.58268 12.5924 8.06362 14.1231L2.39526 9.73442C4.42419 5.71096 7.93716 2.63332 12.1925 1.15122Z" fill="#E33629" />
                  <path d="M0.891423 14.082C1.19609 12.5721 1.7019 11.1098 2.39533 9.73438L8.06369 14.134C7.32217 16.3177 7.32217 18.6851 8.06369 20.8688C6.17515 22.3271 4.28569 23.7927 2.39533 25.2656C0.659413 21.8102 0.129989 17.8732 0.891423 14.082Z" fill="#F8BD00" />
                  <path d="M17.8473 14.2598H34.1223C34.679 17.3139 34.5284 20.455 33.6821 23.4418C32.9034 26.1884 31.3909 28.6709 29.3071 30.6223C27.4778 29.1949 25.6403 27.7785 23.811 26.3512C24.7179 25.7394 25.492 24.9509 26.0868 24.0328C26.6816 23.1147 27.085 22.0859 27.2727 21.0082H17.8473C17.8446 18.7605 17.8473 16.5102 17.8473 14.2598Z" fill="#587DBD" />
                  <path d="M2.39258 25.2656C4.28294 23.8073 6.1724 22.3417 8.06094 20.8688C8.79158 23.0131 10.1812 24.8716 12.0312 26.1789C13.1852 26.9945 14.4964 27.5607 15.8813 27.8414C17.2459 28.0952 18.6455 28.0952 20.0102 27.8414C21.3708 27.6111 22.6682 27.0989 23.8191 26.3375C25.6484 27.7649 27.4859 29.1813 29.3152 30.6086C27.3134 32.429 24.873 33.6981 22.2332 34.2918C19.3195 34.9768 16.283 34.944 13.3848 34.1961C11.0925 33.5841 8.95146 32.5052 7.0957 31.027C5.1315 29.4675 3.52722 27.5023 2.39258 25.2656Z" fill="#319F43" />
                </g>
                <defs>
                  <clipPath id="clip0_74_507">
                    <rect width="35" height="35" fill="white" />
                  </clipPath>
                </defs>
              </svg>

            </button>
            <button class="w-9 h-9 flex items-center justify-center rounded-full
            
            
            
            hover:shadow transition-all">
              <svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_74_513)">
                  <path d="M31.7188 0.820317H3.28125C2.63602 0.81375 2.01454 1.06341 1.55318 1.51453C1.09181 1.96564 0.828245 2.58135 0.820312 3.22657V31.7789C0.82968 32.4232 1.09388 33.0375 1.55509 33.4874C2.01629 33.9374 2.63696 34.1863 3.28125 34.1797H31.7188C32.364 34.1848 32.9851 33.9343 33.4462 33.4829C33.9073 33.0315 34.171 32.4159 34.1797 31.7707V3.21836C34.1682 2.57504 33.9032 1.96227 33.4424 1.51322C32.9816 1.06418 32.3622 0.81517 31.7188 0.820317Z" fill="#0076B2" />
                  <path d="M5.75862 13.3246H10.7106V29.2578H5.75862V13.3246ZM8.23596 5.3949C8.80393 5.3949 9.35913 5.56335 9.83134 5.87895C10.3035 6.19456 10.6715 6.64312 10.8888 7.1679C11.106 7.69269 11.1627 8.27011 11.0517 8.82712C10.9407 9.38413 10.667 9.89571 10.2652 10.2971C9.86336 10.6985 9.35153 10.9718 8.79441 11.0823C8.23729 11.1927 7.65992 11.1355 7.13535 10.9177C6.61077 10.7 6.16256 10.3316 5.84741 9.8591C5.53226 9.38659 5.36433 8.83122 5.36487 8.26326C5.36559 7.50227 5.6684 6.7727 6.20676 6.23485C6.74512 5.69701 7.47498 5.3949 8.23596 5.3949ZM13.8168 13.3246H18.5637V15.5121H18.6293C19.291 14.2597 20.9043 12.939 23.3133 12.939C28.3282 12.9281 29.2578 16.2285 29.2578 20.5078V29.2578H24.3059V21.5058C24.3059 19.6601 24.2731 17.284 21.7328 17.284C19.1926 17.284 18.7606 19.2965 18.7606 21.3855V29.2578H13.8168V13.3246Z" fill="white" />
                </g>
                <defs>
                  <clipPath id="clip0_74_513">
                    <rect width="35" height="35" fill="white" />
                  </clipPath>
                </defs>
              </svg>

            </button>
          </div>
        </div> -->
      </div>

      <!-- Right: Illustration Section -->
      <div class="hidden lg:flex lg:w-7/12 items-center justify-center p-8">
        <img src="<?php echo base_url(); ?>dist/img/login_illustration.svg"
          alt="Login Illustration"
          class="w-full h-auto object-contain">
      </div>
    </div>

    <!-- Footer -->
    <div class="w-full bg-sky-500 py-5 px-8 sm:px-16">
      <p class="text-white text-xs font-bold">
        Copyright &copy; 2026 <a href="#" class="underline">PT ARA Indonesia</a>. All rights reserved.
      </p>
    </div>
  </div>

</body>

</html>