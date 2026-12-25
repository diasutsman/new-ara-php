<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Laporan</title>
  <?php $this->load->view('includes/new_header'); ?>
  
  <link rel="stylesheet" href="<?= base_url() ?>bootstrap/css/bootstrap-2.css">
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script>

  <style>
    .table-bordered { border-radius: 12px; overflow: hidden; border-collapse: separate; border-spacing: 0; }
    .table-bordered th, .table-bordered td { border: 1px solid #e5e7eb; }
    .table-bordered th { background-color: #f8fafc; font-weight: 600; color: #475569; }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: false }">

  <?php $sidebar_active = 'report'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="lg:ml-[250px] pt-[110px] pb-20 min-h-screen">
    <div class="p-6 lg:p-8">

      <!-- Banner -->
      <div class="relative rounded-[20px] overflow-hidden mb-6
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-8">
          <h2 class="text-white text-xl font-bold">Laporan</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-6 mb-6">
        <div class="bg-white rounded-2xl p-6">
          <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Laporan</h3>
          <div class="overflow-x-auto">
            <table class="table table-bordered table-hover w-full mb-6">
              <thead>
                <tr>
                          <th width="30px">No. </th>
                          <th>Report Name</th>
                          <th>Files</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                          <td align="center">1.</td>
                          <td>Laporan Daftar Aktivasi</td>
                          <td><a class="repo" data-mod="exportAktivasi" href="#dialog-trans" data-toggle="modal"><span class="fa fa-download"></span> &nbsp;Download</a></td>
                      </tr>
                    </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </main>
  
  <?php include "includes/report/trans-dialog.php"; ?>
  <?php include "includes/report/simple-dialog.php"; ?>

  <script type="text/javascript" src="<?php echo base_url()?>dist/js/report.js"></script>

</body>
</html>
