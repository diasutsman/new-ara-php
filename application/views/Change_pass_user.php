<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title><?= APP_NAME ?> | Change Password</title>

  <!-- Favicon -->
  <link
    href="<?= base_url(); ?>dist/img/logo_icon.png"
    rel="shortcut icon"
  />

  <!-- Bootstrap 3.3.6 -->
  <link
    rel="stylesheet"
    href="<?= base_url(); ?>bootstrap/css/bootstrap-2.css"
  >

  <!-- jQuery 2.2.3 -->
  <script src="<?= base_url(); ?>plugins/jQuery/jquery-2.2.3.min.js"></script>

  <!-- Bootstrap 3.3.6 JS -->
  <script src="<?= base_url(); ?>bootstrap/js/bootstrap.min.js"></script>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .password-wrapper {
      position: relative;
      width: 100%;
    }

    .password-input {
      padding-right: 58px !important;
      color: #57534e !important;
    }

    .password-input::placeholder {
      color: #a8a29e;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 14px;
      transform: translateY(-50%);
      width: 40px;
      height: 40px;
      padding: 0;
      border: none;
      border-radius: 12px;
      background: transparent;
      color: #78716c;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color .2s ease, color .2s ease;
    }

    .toggle-password:hover {
      background-color: rgba(0, 0, 0, 0.05);
      color: #1c1917;
    }

    .toggle-password:focus-visible {
      outline: 2px solid #0284c7;
      outline-offset: 2px;
    }

    .toggle-password svg {
      width: 21px;
      height: 21px;
      pointer-events: none;
    }

    .eye-hidden {
      display: none;
    }
  </style>
</head>

<body
  class="bg-white antialiased"
  x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
>

  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'password'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">

    <div class="p-4 sm:p-6 lg:p-8">

      <!-- Change Password Banner -->
      <div
        class="relative rounded-[20px] overflow-hidden mb-6
          bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
          shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]"
        style="
          box-shadow: 0 4px 5.5px rgba(0, 0, 0, 0.13);
          border-radius: 20px;
        "
      >

        <div class="absolute inset-0 hidden lg:block">
          <img
            src="<?= base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'"
          >
        </div>

        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">
            Change Password
          </h2>
        </div>

      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">

        <div class="bg-white rounded-2xl p-4 sm:p-6">

          <?php if (isset($err)): ?>
            <div
              class="bg-red-100 border border-red-400 text-red-700
                px-4 py-3 rounded-xl mb-6"
            >
              <?= $err ?>
            </div>
          <?php endif; ?>

          <form
            method="POST"
            action="<?= base_url(); ?>user/submitpass"
            class="space-y-6"
            autocomplete="off"
          >

            <input
              type="hidden"
              id="userID"
              name="userID"
              value="<?= $userID ?>"
            >

            <!-- New Password -->
            <div>
              <label
                for="newpass"
                class="block text-neutral-500 text-xs font-bold mb-2"
              >
                New Password
              </label>

              <div class="password-wrapper">

                <input
                  type="password"
                  placeholder="New Password..."
                  class="password-input w-full h-14 bg-gray-200 rounded-2xl
                    px-6 text-xs font-bold outline-none
                    focus:ring-2 focus:ring-sky-400"
                  name="newpass"
                  id="newpass"
                  autocomplete="new-password"
                  required
                >

                <button
                  type="button"
                  class="toggle-password"
                  data-target="newpass"
                  aria-label="Tampilkan password baru"
                  aria-pressed="false"
                >
                  <!-- Eye open -->
                  <svg
                    class="icon-eye-open"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path>
                    <circle cx="12" cy="12" r="2.8"></circle>
                  </svg>

                  <!-- Eye slash -->
                  <svg
                    class="icon-eye-closed eye-hidden"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M3 3l18 18"></path>
                    <path d="M10.6 10.7a2 2 0 002.7 2.7"></path>
                    <path d="M9.9 5.2A10.8 10.8 0 0112 5c6 0 9.5 7 9.5 7a18 18 0 01-2.1 3.1"></path>
                    <path d="M6.3 6.3C3.9 8 2.5 12 2.5 12s3.5 7 9.5 7a9.7 9.7 0 004-.8"></path>
                  </svg>
                </button>

              </div>
            </div>

            <!-- Confirmation Password -->
            <div>
              <label
                for="confirm"
                class="block text-neutral-500 text-xs font-bold mb-2"
              >
                Confirmation Password
              </label>

              <div class="password-wrapper">

                <input
                  type="password"
                  placeholder="Confirmation Password..."
                  class="password-input w-full h-14 bg-gray-200 rounded-2xl
                    px-6 text-xs font-bold outline-none
                    focus:ring-2 focus:ring-sky-400"
                  name="confirm"
                  id="confirm"
                  autocomplete="new-password"
                  required
                >

                <button
                  type="button"
                  class="toggle-password"
                  data-target="confirm"
                  aria-label="Tampilkan konfirmasi password"
                  aria-pressed="false"
                >
                  <!-- Eye open -->
                  <svg
                    class="icon-eye-open"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path>
                    <circle cx="12" cy="12" r="2.8"></circle>
                  </svg>

                  <!-- Eye slash -->
                  <svg
                    class="icon-eye-closed eye-hidden"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M3 3l18 18"></path>
                    <path d="M10.6 10.7a2 2 0 002.7 2.7"></path>
                    <path d="M9.9 5.2A10.8 10.8 0 0112 5c6 0 9.5 7 9.5 7a18 18 0 01-2.1 3.1"></path>
                    <path d="M6.3 6.3C3.9 8 2.5 12 2.5 12s3.5 7 9.5 7a9.7 9.7 0 004-.8"></path>
                  </svg>
                </button>

              </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
              <button
                type="submit"
                name="sbmtBttn"
                id="sbmtBttn"
                class="w-full h-14 bg-gradient-to-r
                  from-cyan-300 to-sky-500 rounded-2xl
                  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]
                  text-white text-xs font-bold
                  hover:opacity-90 transition-opacity"
              >
                Change Password
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>

  </main>

  <!-- FOOTER -->
  <?php include "includes/footer3.php"; ?>

  <script>
    $(document).ready(function () {
      $('.toggle-password').on('click', function () {
        var button = $(this);
        var targetId = button.attr('data-target');
        var input = $('#' + targetId);

        if (!input.length) {
          return;
        }

        var isHidden = input.attr('type') === 'password';

        input.attr('type', isHidden ? 'text' : 'password');

        button
          .find('.icon-eye-open')
          .toggleClass('eye-hidden', isHidden);

        button
          .find('.icon-eye-closed')
          .toggleClass('eye-hidden', !isHidden);

        button.attr('aria-pressed', isHidden ? 'true' : 'false');

        button.attr(
          'aria-label',
          isHidden
            ? 'Sembunyikan password'
            : 'Tampilkan password'
        );
      });
    });
  </script>

</body>
</html>