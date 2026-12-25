<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Change Password</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .change-card {
      background: #fff;
      border-radius: 22px;
      padding: 32px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .change-form {
      max-width: 720px;
    }

    .form-group-custom {
      margin-bottom: 22px;
    }

    .form-group-custom label {
      display: block;
      margin-bottom: 9px;
      font-size: 13px;
      font-weight: 700;
      color: #374151;
    }

    .input-wrap {
      position: relative;
      width: 100%;
    }

    .input-icon {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #00aeea;
      font-size: 16px;
      z-index: 2;
      pointer-events: none;
    }

    .input-wrap input {
      width: 100%;
      height: 52px;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      padding: 0 55px 0 48px;
      font-size: 14px;
      color: #111827;
      background: #f9fafb;
      outline: none;
      transition: all 0.2s ease;
      box-sizing: border-box;
    }

    .input-wrap input::placeholder {
      color: #a1a1aa;
    }

    .input-wrap input:focus {
      background: #fff;
      border-color: #00aeea;
      box-shadow: 0 0 0 4px rgba(0, 174, 240, 0.12);
    }

    .toggle-password {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      width: 36px;
      height: 36px;
      border: none;
      border-radius: 10px;
      background: transparent;
      color: #9ca3af;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
      z-index: 2;
    }

    .toggle-password:hover {
      color: #374151;
      background: #f3f4f6;
    }

    .btn-change-pass {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      height: 52px;
      margin-top: 8px;
      border: none;
      border-radius: 17px;
      background: linear-gradient(90deg, #53d0ff 0%, #01a7e6 100%);
      color: #fff;
      font-size: 13px;
      font-weight: 700;
      box-shadow: 0 8px 16px rgba(1, 167, 230, 0.28);
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .btn-change-pass:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 20px rgba(1, 167, 230, 0.35);
    }

    .alert-custom {
      border-radius: 14px;
      padding: 14px 18px;
      margin-bottom: 22px;
      font-size: 13px;
      font-weight: 600;
    }

    .alert-error {
      background: #fee2e2;
      border: 1px solid #fecaca;
      color: #b91c1c;
    }

    @media (max-width: 768px) {
      .change-card {
        padding: 22px;
      }

      .change-form {
        max-width: 100%;
      }
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: (localStorage.getItem('ara_sidebar_open') !== null ? (localStorage.getItem('ara_sidebar_open') === 'true') : (window.innerWidth >= 1024)) }" x-init="$watch('sidebarOpen', val => localStorage.setItem('ara_sidebar_open', val))">
  <?php $this->load->view('includes/new_header'); ?>

  <!-- UNIFIED SIDEBAR -->
  <?php $sidebar_active = 'password'; include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main
    class="pt-[85px] sm:pt-[95px] lg:pt-[105px] pb-20 min-h-screen transition-all duration-300"
    :class="sidebarOpen ? 'lg:ml-[260px]' : ''"
  >
    <div class="p-3 sm:p-6 lg:p-8 max-w-4xl mx-auto">
      <div class="bg-zinc-100 rounded-2xl sm:rounded-[20px] p-3.5 sm:p-6" style="background:#f4f4f5;">
        <div class="change-card p-4 sm:p-8 rounded-xl sm:rounded-2xl">

          <?php if (isset($err)) { ?>
            <div class="alert-custom alert-error">
              <?php echo $err; ?>
            </div>
          <?php } ?>

          <form
            method="POST"
            action="<?php echo base_url(); ?>home/submitpass"
            class="change-form"
            autocomplete="off"
          >
            <!-- OLD PASSWORD -->
            <div class="form-group-custom">
              <label for="oldpass">Old Password</label>
              <div class="input-wrap">
                <span class="input-icon fa fa-lock"></span>
                <input
                  type="password"
                  name="oldpass"
                  id="oldpass"
                  placeholder="Masukkan password lama"
                  autocomplete="current-password"
                  required
                >
                <button
                  type="button"
                  class="toggle-password"
                  data-target="oldpass"
                  aria-label="Tampilkan password lama"
                  aria-pressed="false"
                >
                  <i class="fa fa-eye"></i>
                </button>
              </div>
            </div>

            <!-- NEW PASSWORD -->
            <div class="form-group-custom">
              <label for="newpass">New Password</label>
              <div class="input-wrap">
                <span class="input-icon fa fa-key"></span>
                <input
                  type="password"
                  name="newpass"
                  id="newpass"
                  placeholder="Masukkan password baru"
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
                  <i class="fa fa-eye"></i>
                </button>
              </div>
            </div>

            <!-- CONFIRMATION PASSWORD -->
            <div class="form-group-custom">
              <label for="confirm">Confirmation Password</label>
              <div class="input-wrap">
                <span class="input-icon fa fa-check-circle"></span>
                <input
                  type="password"
                  name="confirm"
                  id="confirm"
                  placeholder="Konfirmasi password baru"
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
                  <i class="fa fa-eye"></i>
                </button>
              </div>
            </div>

            <button
              type="submit"
              name="sbmtBttn"
              id="sbmtBttn"
              class="btn-change-pass"
            >
              Change Password
            </button>
          </form>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <?php include "includes/footer3.php"; ?>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const toggleButtons = document.querySelectorAll('.toggle-password');

      toggleButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          const targetId = this.getAttribute('data-target');
          const passwordInput = document.getElementById(targetId);
          const icon = this.querySelector('i');

          if (!passwordInput || !icon) {
            return;
          }

          const isPasswordHidden = passwordInput.type === 'password';

          passwordInput.type = isPasswordHidden ? 'text' : 'password';

          icon.classList.toggle('fa-eye', !isPasswordHidden);
          icon.classList.toggle('fa-eye-slash', isPasswordHidden);

          this.setAttribute(
            'aria-pressed',
            isPasswordHidden ? 'true' : 'false'
          );

          this.setAttribute(
            'aria-label',
            isPasswordHidden
              ? 'Sembunyikan password'
              : 'Tampilkan password'
          );
        });
      });
    });
  </script>
</body>
</html>
