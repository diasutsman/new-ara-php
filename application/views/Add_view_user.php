<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | User Registration</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .radio-group label {
      cursor: pointer;
    }
    .radio-group input[type="radio"]:checked + span {
      background: linear-gradient(to right, #38bdf8, #0ea5e9);
      color: white;
    }
  </style>
</head>

<body class="bg-white antialiased"  x-data="{ sidebarOpen: window.innerWidth >= 1024, showPeserta: true, showAssessor: false, isPeserta: <?= isset($viewUser) && ($viewUser[0]->Position == 'Peserta') ? 'true' : 'false' ?> }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'user_account'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <!-- User Registration Banner -->
      <div class="relative rounded-[20px] overflow-hidden mb-6
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]" style="box-shadow: 0px 4px 5.5px rgba(0, 0, 0, 0.13);border-radius: 20px;">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-6 sm:p-8">
          <h2 class="text-white text-xl font-bold"><?= isset($req) ? 'Edit User' : 'User Registration' ?></h2>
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

          <form method="POST" action="<?= isset($req) ? base_url('User/update_user') : base_url('User/add_user') ?>" class="space-y-5">

            <?php if (isset($req)): ?>
              <?php foreach ($viewUser as $key): ?>
                <input type="hidden" name="userID" id="userID" value="<?= $key->userID ?>" />
              <?php endforeach; ?>
            <?php endif; ?>

            <!-- User Name -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">User Name</label>
              <input type="text"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                name="username"
                id="username"
                required
                value="<?= isset($req) ? $viewUser[0]->username : set_value('username') ?>" />
            </div>

            <?php if (!isset($req)): ?>
            <!-- Password (only for new user) -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Password</label>
              <input type="password"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                name="password"
                id="password"
                required />
            </div>
            <?php endif; ?>

            <!-- Name -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Name</label>
              <input type="text"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                name="nameUser"
                id="nameUser"
                required
                value="<?= isset($req) ? $viewUser[0]->employee_name : set_value('nameUser') ?>" />
            </div>

            <!-- Position -->
            <div style="margin-bottom: 30px">
              <label class="block text-neutral-500 text-xs font-bold mb-2">Position</label>
              <div class="flex flex-wrap gap-3">
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio"
                    name="position"
                    value="Admin"
                    <?= (isset($req) && $viewUser[0]->Position == 'Admin') || !isset($req) ? 'checked' : '' ?>
                    @change="isPeserta = $el.value === 'Peserta'; showAssessor = $el.value === 'Assessor'"
                    class="w-4 h-4 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600">Admin</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio"
                    name="position"
                    value="Assessor"
                    <?= isset($req) && $viewUser[0]->Position == 'Assessor' ? 'checked' : '' ?>
                    @change="isPeserta = $el.value === 'Peserta'; showAssessor = $el.value === 'Assessor'"
                    class="w-4 h-4 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600">Assessor</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio"
                    name="position"
                    value="Peserta"
                    <?= isset($req) && $viewUser[0]->Position == 'Peserta' ? 'checked' : '' ?>
                    @change="isPeserta = $el.value === 'Peserta'; showAssessor = $el.value === 'Assessor'"
                    class="w-4 h-4 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600">Peserta</span>
                </label>
              </div>
            </div>

            <!-- Peserta Fields -->
            <template x-if="isPeserta">
              <div class="space-y-5">
                <!-- Jenis Kelamin -->
                <div style="margin-bottom: 30px">
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Jenis Kelamin</label>
                  <div class="flex flex-wrap gap-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                      <input type="radio"
                        name="gender"
                        value="M"
                        <?= (isset($req) && $viewUser[0]->gender == 'M') || !isset($req) ? 'checked' : '' ?>
                        class="w-4 h-4 accent-sky-500" />
                      <span class="text-xs font-bold text-zinc-600">Pria</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                      <input type="radio"
                        name="gender"
                        value="F"
                        <?= isset($req) && $viewUser[0]->gender == 'F' ? 'checked' : '' ?>
                        class="w-4 h-4 accent-sky-500" />
                      <span class="text-xs font-bold text-zinc-600">Wanita</span>
                    </label>
                  </div>
                </div>

                <!-- Tgl Lahir -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Lahir</label>
                  <input type="text"
                    readonly
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 date"
                    name="birthDt"
                    id="birthDt"
                    value="<?= isset($req) && $viewUser[0]->birthDt ? $viewUser[0]->birthDt : '' ?>" />
                </div>

                <!-- NIP -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">NIP</label>
                  <input type="text"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="nip"
                    id="nip"
                    value="<?= isset($req) ? $viewUser[0]->nip : set_value('nip') ?>" />
                </div>

                <!-- Jabatan -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Jabatan</label>
                  <input type="text"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="jabatan"
                    id="jabatan"
                    value="<?= isset($req) ? $viewUser[0]->jabatan : set_value('jabatan') ?>" />
                </div>

                <!-- Unit Kerja -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Unit Kerja</label>
                  <input type="text"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="unker"
                    id="unker"
                    value="<?= isset($req) ? $viewUser[0]->unker : set_value('unker') ?>" />
                </div>

                <!-- Nama Organisasi -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Nama Organisasi</label>
                  <select class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400" id="kode_organisasi" name="kode_organisasi">
                    <option value="" data-class="">- Tidak ada -</option>
                    <?php foreach ($organisasi as $o): ?>
                      <option value="<?= $o->contract_no ?>" data-class="<?= $o->classID ?>" 
                        <?= (isset($req) && $o->contract_no == $viewUser[0]->kode_organisasi) ? 'selected' : '' ?>>
                        <?= $o->nama_organisasi." (".$o->contract_no.")" ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <!-- Redirect Assessment -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Redirect Assessment</label>
                  <select class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400" id="classID" name="classID">
                    <option value="">- Tidak ada -</option>
                    <?php foreach ($class as $c): ?>
                      <option value="<?= $c->classID ?>"
                        <?= (isset($req) && $c->classID == $viewUser[0]->classID) ? 'selected' : '' ?>>
                        <?= $c->classNm ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </template>

            <!-- Assessor Fields -->
            <template x-if="showAssessor">
              <div x-init="$nextTick(() => initChosenSupervise())">
                <label class="block text-neutral-500 text-xs font-bold mb-2">Supervised Assessment</label>
                <select class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 chosen" multiple id="superviseID" name="superviseID[]">
                  <?php
                    $spv = isset($req) ? explode(',', $viewUser[0]->superviseID) : [];
                    foreach ($class as $c):
                  ?>
                    <option value="<?= $c->classID ?>" <?= in_array($c->classID, $spv) ? 'selected' : '' ?>>
                      <?= $c->classNm ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </template>

            <!-- Email -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Email</label>
              <input type="email"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                name="email"
                id="email"
                value="<?= isset($req) ? $viewUser[0]->email : set_value('email') ?>" />
            </div>

            <!-- Phone -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Phone</label>
              <input type="text"
                class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                name="phone"
                id="phone"
                value="<?= isset($req) ? $viewUser[0]->phone : set_value('phone') ?>" />
            </div>

            <!-- Bypass Validasi -->
            <div>
              <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox"
                  name="bypass"
                  id="bypass"
                  value="1"
                  <?= (isset($req) && $viewUser[0]->bypass == 1) || !isset($req) ? 'checked' : '' ?>
                  class="w-5 h-5 accent-sky-500" />
                <span class="text-xs font-bold text-zinc-600">Bypass validasi</span>
              </label>
            </div>

            <!-- Aktif -->
            <div>
              <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox"
                  name="active"
                  id="active"
                  value="1"
                  <?= (isset($req) && $viewUser[0]->active == 1) || !isset($req) ? 'checked' : '' ?>
                  class="w-5 h-5 accent-sky-500" />
                <span class="text-xs font-bold text-zinc-600">Aktif</span>
              </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
              <button type="submit"
                name="sbmtBttn"
                id="sbmtBttn"
                class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                <?= isset($req) ? 'Update User' : 'Add User' ?>
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </main>
  <?php include "includes/footer3.php" ?>
  <!-- <link rel="stylesheet" href="<?= base_url() ?>plugins/chosen/chosen.min.css">
  <script src="<?= base_url() ?>plugins/chosen/chosen.jquery.min.js"></script>
  <script src="<?= base_url() ?>plugins/datatables.net/js/jquery.dataTables.min.js"></script> -->

  <script>
    function initChosenSupervise() {
      setTimeout(function () {
        var $el = $('#superviseID');

        if (!$el.length) return;

        if ($el.data('chosen')) {
          $el.trigger('chosen:updated');
          return;
        }

        $el.chosen({
          width: '100%',
          placeholder_text_multiple: 'Pilih assessment',
          search_contains: true
        });
      }, 50);
    }

    $(document).ready(function() {
      $('.chosen').chosen({
        width: '100%',
        placeholder_text_multiple: 'Select Assessments...'
      });

      $("body").change("#organisasi", function(e) {
        var val = $(this).find("option:selected").attr("data-class");
        if (val != "") {
          $("#classID").val(val);
          $("#classID").prop("disabled", true);
        } else {
          $("#classID").prop("disabled", false);
        }
      });

      // $('.date').datepicker({
      //   format: 'yyyy-mm-dd',
      //   autoclose: true
      // });
    });
  </script>

</body>
</html>

