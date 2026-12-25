<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Kamus TKD</title>
  <?php include "includes/include_js_css.php"; ?>

</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'tkd'; ?>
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
          <h2 class="text-white text-xl font-bold"><?= isset($req) ? 'Update TKD' : 'Tambah TKD' ?></h2>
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
            <?php foreach ($view_type as $key): ?>
            <form method="POST" action="<?= base_url() ?>Tkd/update_type" class="space-y-5">
              <input type="hidden" name="tkdID" id="tkdID" value="<?= $req ?>" />

              <!-- Group Subtest -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Group Subtest</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="grup"
                  id="grup"
                  value="<?= $key->grup ?>"
                  placeholder="Masukkan Grup Subtes.." />
              </div>

              <!-- Standar Score -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Standar Score</label>
                <input type="number" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="ss"
                  id="ss"
                  value="<?= $key->ss ?>"
                  placeholder="Masukkan Standar Score.." />
              </div>

              <!-- Subtes Value -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Min Value</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="subtes_min"
                    id="subtes_min"
                    value="<?= $key->subtes_min ?>"
                    placeholder="Masukkan Min Value.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Max Value</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="subtes_max"
                    id="subtes_max"
                    value="<?= $key->subtes_max ?>"
                    placeholder="Masukkan Max Value.." />
                </div>
              </div>

              <!-- Taraf -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Taraf</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="taraf"
                  id="taraf"
                  value="<?= $key->taraf ?>"
                  placeholder="Masukkan Taraf.." />
              </div>

              <!-- Interpretasi -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Interpretasi</label>
                <textarea required class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="interpretasi" id="interpretasi" rows="4" placeholder="Masukkan interpretasi.."><?= $key->interpretasi ?></textarea>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Update TKD
                </button>
              </div>

            </form>
            <?php endforeach; ?>

          <?php else: ?>
            
            <form method="POST" action="<?= base_url() ?>Tkd/add_type" class="space-y-5">
              
              <!-- Group Subtest -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Group Subtest</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="grup"
                  id="grup"
                  placeholder="Masukkan Grup Subtes.." />
              </div>

              <!-- Standar Score -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Standar Score</label>
                <input type="number" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="ss"
                  id="ss"
                  placeholder="Masukkan Standar Score.." />
              </div>

              <!-- Subtes Value -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Min Value</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="subtes_min"
                    id="subtes_min"
                    placeholder="Masukkan Min Value.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Max Value</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="subtes_max"
                    id="subtes_max"
                    placeholder="Masukkan Max Value.." />
                </div>
              </div>

              <!-- Taraf -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Taraf</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="taraf"
                  id="taraf"
                  placeholder="Masukkan Taraf.." />
              </div>

              <!-- Interpretasi -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Interpretasi</label>
                <textarea required class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="interpretasi" id="interpretasi" rows="4" placeholder="Masukkan interpretasi.."></textarea>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Submit TKD
                </button>
              </div>

            </form>

          <?php endif; ?>

        </div>
      </div>

    </div>
  </main>

  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>
</body>
</html>
