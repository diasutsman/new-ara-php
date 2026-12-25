<!DOCTYPE html>
<html>
<head>
  <title><?php echo APP_NAME; ?> | Assessment Selesai</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background: #ffffff;
    }

    [x-cloak] {
      display: none !important;
    }

    .success-page-wrap {
      background: #f4f4f5;
      border-radius: 24px;
      padding: 24px;
      min-height: calc(100vh - 220px);
    }

    .success-card {
      background: #ffffff;
      border-radius: 24px;
      min-height: 560px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 44px 24px;
      box-shadow: 0 14px 35px rgba(15, 23, 42, .06);
      position: relative;
      overflow: hidden;
    }

    .success-card:before {
      content: "";
      position: absolute;
      width: 360px;
      height: 360px;
      border-radius: 999px;
      background: rgba(14, 165, 233, .08);
      top: -130px;
      right: -110px;
    }

    .success-card:after {
      content: "";
      position: absolute;
      width: 280px;
      height: 280px;
      border-radius: 999px;
      background: rgba(16, 185, 129, .10);
      bottom: -110px;
      left: -90px;
    }

    .success-content {
      position: relative;
      z-index: 2;
      max-width: 640px;
      text-align: center;
    }

    .success-icon-wrap {
      width: 132px;
      height: 132px;
      border-radius: 999px;
      margin: 0 auto 28px;
      background: linear-gradient(135deg, #53D0FF 0%, #01A7E6 100%);
      box-shadow: 0 18px 40px rgba(1, 167, 230, .26);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .success-icon-wrap:before {
      content: "";
      position: absolute;
      inset: -12px;
      border-radius: 999px;
      background: rgba(14, 165, 233, .13);
    }

    .success-icon-wrap svg {
      position: relative;
      z-index: 2;
    }

    .success-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      height: 34px;
      padding: 0 14px;
      border-radius: 999px;
      background: #e0f2fe;
      color: #0284c7;
      font-size: 12px;
      font-weight: 900;
      margin-bottom: 16px;
    }

    .success-title {
      color: #111827;
      font-size: 32px;
      font-weight: 900;
      line-height: 1.25;
      margin: 0 0 14px;
    }

    .success-desc {
      color: #6b7280;
      font-size: 14px;
      font-weight: 600;
      line-height: 1.8;
      margin: 0 auto 34px;
      max-width: 560px;
    }

    .success-actions {
      display: flex;
      justify-content: center;
      gap: 14px;
      flex-wrap: wrap;
    }

    .btn-modern-primary,
    .btn-modern-muted {
      height: 54px;
      min-width: 220px;
      border: 0;
      border-radius: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-size: 13px;
      font-weight: 900;
      text-decoration: none !important;
      transition: all .22s ease;
    }

    .btn-modern-primary {
      color: #ffffff;
      background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);
      box-shadow: 0 12px 24px rgba(1, 167, 230, .24);
    }

    .btn-modern-muted {
      color: #52525b;
      background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);
      box-shadow: 0 8px 18px rgba(15, 23, 42, .10);
    }

    .btn-modern-primary:hover,
    .btn-modern-muted:hover {
      transform: translateY(-2px);
    }

    .btn-modern-primary:active,
    .btn-modern-muted:active {
      transform: scale(.98);
    }

    @media(max-width: 768px) {
      .success-page-wrap {
        padding: 16px;
        border-radius: 18px;
      }

      .success-card {
        min-height: 520px;
        border-radius: 20px;
        padding: 34px 18px;
      }

      .success-icon-wrap {
        width: 112px;
        height: 112px;
      }

      .success-title {
        font-size: 25px;
      }

      .success-desc {
        font-size: 13px;
      }

      .btn-modern-primary,
      .btn-modern-muted {
        width: 100%;
        min-width: 0;
      }
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: <?php echo $this->session->userdata("position") != 'Peserta'  ? '(window.innerWidth >= 1024)' : 'false' ?> }">
  <div>
    <?php include "includes/new_header.php" ?>
    <?php include "includes/hidden.php" ?>
    <?php 
    if ($this->session->userdata("position") != "Peserta") 
      include "includes/new_sidebar.php" ?>

    <main class="pt-[110px] px-4 sm:px-6 lg:px-10 pb-24 min-h-screen" <?php echo $this->session->userdata("position") != 'Peserta'  ? ':class="sidebarOpen ? \'lg:ml-[250px]\' : \'\'"' : '' ?>>

      <div class="w-full rounded-[22px] mb-6 px-5 py-6 sm:px-8 sm:py-8 shadow-md"
        style="background: linear-gradient(90deg, #00AEEF 0%, #A7E8FF 70%, #ffffff 100%);">
        <h1 class="text-white text-2xl font-extrabold mb-1">
          Assessment Selesai
        </h1>
        <p class="text-white text-sm font-bold opacity-95">
          Terima kasih telah menyelesaikan tahap assessment.
        </p>
      </div>

      <div class="success-page-wrap">
        <div class="success-card">
          <div class="success-content">

            <div class="success-icon-wrap">
              <svg width="72" height="72" fill="none" viewBox="0 0 24 24">
                <path d="M20 6L9 17L4 12" stroke="white" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>

            <div class="success-badge">
              <span class="fa fa-check-circle"></span>
              Completed
            </div>

            <h2 class="success-title">
              Assessment telah selesai!
            </h2>

            <p class="success-desc">
              Tahap assessment telah selesai. Persiapkan diri Anda untuk rangkaian test assessment berikutnya.
              Anda dapat keluar dari halaman assessment dengan menekan tombol di bawah ini.
            </p>

            <div class="success-actions">
              <a href="<?php echo base_url(); ?>Home/logout" class="btn-modern-primary">
                <span class="fa fa-sign-out"></span>
                <span>Keluar dari Assessment</span>
              </a>

              <a href="<?php echo base_url(); ?>Home" class="btn-modern-muted">
                <span class="fa fa-home"></span>
                <span>Kembali ke Beranda</span>
              </a>
            </div>

          </div>
        </div>
      </div>

    </main>

    <?php include "includes/footer3.php" ?>
  </div>
</body>
</html>