<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Change Password Account</title>
  <!-- Favicon -->
  <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />

  <!-- Stylesheet -->
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap-2.css">
  
  <!-- jQuery 2.2.3 (required for Bootstrap 3.3.6) -->
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <!-- Bootstrap 3.3.6 JS (for modals, dropdowns, etc.) -->
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script>
  <?php include "includes/include_js_css.php"; ?>
</head>
<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8 ">

      <!-- Banner -->
      <div class="relative rounded-[20px] overflow-hidden mb-6
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]" style="box-shadow: 0px 4px 5.5px rgba(0, 0, 0, 0.13);border-radius: 20px;">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">Change Password</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6">
          
          <?php if (isset($err)) { ?>
              <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                  <?php echo $err; ?>
              </div>
          <?php } ?>
                    <form method="POST" action="<?php echo base_url();?>member/submitpass">
                      <input type="hidden" id="userID" name="userID" value="<?php echo $userID; ?>" />
                      <div class="ara-table-scroll-x">
                      <table id="userTable" class="table table-bordered table-hover">
                        <tr>
                          <td width="32%">New Password</td>
                          <td><input type="password" placeholder="New Password" class="form-control" name="newpass" id="newpass" /></td>
                        </tr>
                        <tr>
                          <td>Confirmation Password</td>
                          <td><input type="password" placeholder="Confirm Password" class="form-control" name="confirm" id="confirm" /></td>
                        </tr>
                      </table>
                      </div>
                      <input type="submit" class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity mt-4" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);" name="sbmtBttn" id="sbmtBttn" value="Change" />
                    </form>
        </div>
      </div>
    </div>
  </main>
</body>
</html>