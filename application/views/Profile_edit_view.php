<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Dashboard</title>
  <!-- Favicon -->
  <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />

  <!-- Stylesheet -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap-2.css">
  
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .table-bordered { border-radius: 12px; overflow: hidden; border-collapse: separate; border-spacing: 0; }
    .table-bordered th, .table-bordered td { border: 1px solid #e5e7eb; }
    .table-bordered th { background-color: #f8fafc; font-weight: 600; color: #475569; }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php include "includes/hidden.php"; ?>
  
  <?php $sidebar_active = 'dashboard'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8 ">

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
        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">Beranda</h2>
        </div>
      </div>

      <form action="<?php echo base_url() ?>home/save_profile" method="post" enctype="multipart/form-data">
        <!-- Main Card -->
        <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6">
          <div class="bg-white rounded-2xl p-4 sm:p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">My Profile Information</h3>
            <div class="overflow-x-auto">
              <table class="table table-bordered w-full mb-6">
                <tbody><tr>
                    <td width="50%">Nama Peserta : <input type="text" name="name" id="name" class="form-control" value="<?php echo $user->employee_name ?>" autocomplete="off"><span class="form-control-feedback"></span><span class="text-warning" style="font-size: 10px;"></span></td>
                    <td width="50%">Posisi : <input type="text" readonly name="nama_lembaga" id="penanggungjawab" class="form-control" value="<?php echo ucfirst($user->Position) ?>"></td>
                  </tr>
                  <tr>
                    <td>Username: <input type="text" readonly name="username" id="username" class="form-control" value="<?php echo $user->username ?>"></td>
                    <?php if ($user->Position == 'Peserta') : ?>
                      <td>Tgl Lahir: <input type="text" name="birthDt" id="birthDt" class="form-control date" value="<?php echo ($user->birthDt == null) ? "" : date('Y-m-d', strtotime($user->birthDt)) ?>"></td>
                    <?php endif; ?>
                  </tr>
                  <?php if ($user->Position == 'Peserta') : ?>
                    <tr>
                      <td>NIP/NIK: <input type="text" name="nip" id="nip" class="form-control" value="<?php echo $user->nip ?>"></td>
                      <td>Jenis Kelamin: 
                        <select class="form-control" id="gender" name="gender">
                          <option value="M" <?php echo ($user->gender == "M") ? "selected" : "" ?> >Pria</option>
                          <option value="F" <?php echo ($user->gender == "F") ? "selected" : "" ?> >Wanita</option>
                        </select>
                      </td>
                    </tr>
                    <tr>
                      <td>Jabatan yang Dilamar: <input type="text" name="jabatan" id="jabatan" class="form-control" value="<?php echo $user->jabatan ?>"></td>
                      <td>Unit Kerja yang Dilamar: <input type="text" name="unker" id="unker" class="form-control" value="<?php echo $user->unker ?>"></td>
                    </tr>
                  <?php endif; ?>
                  <tr>
                    <td></td>
                    <td align="right" class="space-x-2">
                      <a href="<?php echo base_url() ?>home/profile" class="inline-block bg-red-500 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:bg-red-600">
                        <span class="fa fa-arrow-left"></span> &nbsp;Back
                      </a>
                      <button type="submit" class="bg-gradient-to-r from-[#53D0FF] to-[#01A7E6] text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:opacity-90" id="btn-update"><span class="fa fa-floppy-o"></span> &nbsp;Update</button>
                  </td>
                  </tr>
                </tbody></table>
            </div>
          </div>
        </div>
      </form>
    </div>
  </main>
</body>
</html>