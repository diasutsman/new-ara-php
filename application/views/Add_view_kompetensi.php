<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Kompetensi Assessment</title>
  <?php include "includes/include_js_css.php"; ?>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'kompetensi'; ?>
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
        <div class="relative z-10 p-6 sm:p-8">
          <h2 class="text-white text-xl font-bold">Pendaftaran Kompetensi Assessment</h2>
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
            <form method="POST" action="<?= base_url() ?>Kompetensi/update_type" class="space-y-5">
              <input type="hidden" name="kompetensiID" id="kompetensiID" value="<?= $req ?>" />
              <input type="hidden" name="classID" id="classID" value="<?= $classID ?>" />

              <!-- Nama Kompetensi -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Nama Kompetensi</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="kompetensiNm"
                  id="kompetensiNm"
                  value="<?= $key->kompetensiNm ?>"
                  placeholder="Nama Kompetensi.." />
              </div>

              <!-- Deskripsi -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi</label>
                <textarea required class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="info" id="info" rows="3"><?= $key->info ?></textarea>
              </div>

              <!-- Standar -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Standar</label>
                <input type="number" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="standar"
                  id="standar"
                  value="<?= $key->standar ?>"
                  placeholder="Standar.." />
              </div>

              <!-- Urutan -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Urutan</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="kompetensiSeq"
                  id="kompetensiSeq"
                  value="<?= $key->kompetensiSeq ?>"
                  placeholder="Urutan.." />
              </div>

              <!-- Show Keterangan -->
              <div>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="checkbox"
                    name="showKet"
                    id="showKet"
                    value="1"
                    <?= $key->showKet == 1 ? 'checked' : '' ?>
                    class="w-5 h-5 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600">Show Keterangan?</span>
                </label>
              </div>

              <!-- Active -->
              <div>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="checkbox"
                    name="active"
                    id="active"
                    value="1"
                    <?= $key->active == 1 ? 'checked' : '' ?>
                    class="w-5 h-5 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600">Active ?</span>
                </label>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Update Kompetensi
                </button>
              </div>

            </form>
            <?php endforeach; ?>

          <?php else: ?>
            
            <form method="POST" action="<?= base_url() ?>Kompetensi/add_type" class="space-y-5">
              <input type="hidden" name="classID" id="classID" value="<?= $classID ?>" />

              <!-- Nama Kompetensi -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Nama Kompetensi</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="kompetensiNm"
                  id="kompetensiNm"
                  placeholder="Nama Kompetensi.." />
              </div>

              <!-- Deskripsi -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi</label>
                <textarea required class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="info" id="info" rows="3"></textarea>
              </div>

              <!-- Standar -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Standar</label>
                <input type="number" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="standar"
                  id="standar"
                  placeholder="Standar.." />
              </div>

              <!-- Urutan -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Urutan</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="kompetensiSeq"
                  id="kompetensiSeq"
                  placeholder="Urutan.." />
              </div>

              <!-- Show Keterangan -->
              <div>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="checkbox"
                    name="showKet"
                    id="showKet"
                    value="1"
                    class="w-5 h-5 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600">Show Keterangan?</span>
                </label>
              </div>

              <!-- Active -->
              <div>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="checkbox"
                    name="active"
                    id="active"
                    value="1"
                    class="w-5 h-5 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600">Active ?</span>
                </label>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Submit Kompetensi
                </button>
              </div>

            </form>

          <?php endif; ?>

        </div>
      </div>

    </div>
  </main>

  <?php include "includes/footer3.php" ?>
</body>
</html>
