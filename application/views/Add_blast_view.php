<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Blast Message</title>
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

  <!-- Chosen CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>plugins/chosen/chosen.min.css">
  <?php include "includes/include_js_css.php"; ?>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'blast'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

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
          <h2 class="text-white text-xl font-bold">Form Blast Message</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6">
          
          <?php if (isset($err)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
              <?= $err ?>
            </div>
          <?php endif; ?>

          <?php if (isset($req)): ?>
            <?php foreach ($viewProduct as $key): ?>
            <form method="POST" action="<?= base_url() ?>Blast/add_blast" class="space-y-5">
              <input type="hidden" name="blastID" id="blastID" value="<?= $req ?>" />

              <!-- Subject -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Subject</label>
                <input type="text"
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="title"
                  id="title"
                  value="<?= $key->title ?>"
                  placeholder="Masukkan Subject.." />
              </div>

              <!-- Choose Destination -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Choose Destination</label>
                <select class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 chosen" multiple name="userID" id="userID">
                  <?php foreach ($view_users as $user): ?>
                    <option <?= in_array($user->userID, explode(",", $key->destination)) ? "selected" : "" ?> value="<?= $user->userID ?>">
                      <?= $user->employee_name ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <input type="hidden" id="destination" name="destination" value="<?= $key->destination ?>" />
                <input type="hidden" id="destination_text" name="destination_text" value="<?= $key->destination_text ?>" />
              </div>

              <!-- Messages -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Messages</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="messages" id="messages" rows="6"><?= $key->messages ?></textarea>
              </div>

              <!-- SMS Messages -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">SMS Messages</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="sms" id="sms" rows="6"><?= $key->sms ?></textarea>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Update Blast Message
                </button>
              </div>

            </form>
            <?php endforeach; ?>

          <?php else: ?>
            
            <form method="POST" action="<?= base_url() ?>Blast/add_blast" class="space-y-5">
              
              <!-- Subject -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Subject</label>
                <input type="text"
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="title"
                  id="title"
                  placeholder="Masukkan Subject.." />
              </div>

              <!-- Choose Destination -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Choose Destination</label>
                <select class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 chosen" multiple name="userID" id="userID">
                  <?php foreach ($view_users as $user): ?>
                    <option value="<?= $user->userID ?>"><?= $user->employee_name ?></option>
                  <?php endforeach; ?>
                </select>
                <input type="hidden" id="destination" name="destination" />
                <input type="hidden" id="destination_text" name="destination_text" />
              </div>

              <!-- Messages -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Messages</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="messages" id="messages" rows="6"></textarea>
              </div>

              <!-- SMS Messages -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">SMS Messages</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="sms" id="sms" rows="6"></textarea>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Submit Blast Message
                </button>
              </div>

            </form>

          <?php endif; ?>

        </div>
      </div>

    </div>
  </main>

  <script src="<?= base_url() ?>plugins/chosen/chosen.jquery.min.js"></script>
  <script type="text/javascript" src="<?= base_url() ?>dist/js/add_blast.js"></script>
  <script>
    $(document).ready(function() {
      $('.chosen').chosen({
        width: '100%',
        placeholder_text_multiple: 'Select Users...'
      });
    });
  </script>
</body>
</html>