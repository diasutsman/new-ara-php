<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> | Download All Reports</title>
  <?php include "includes/include_js_css.php"; ?>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'download_reports'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url(); ?>dist/img/bg-banner-all.png" class="w-full h-full object-cover object-center">
        </div>
        <div class="relative z-10 p-6 sm:p-8">
          <h2 class="text-white text-xl font-bold">Download All Reports</h2>
        </div>
      </div>

      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6">

          <div class="mb-6">
            <label class="block text-neutral-500 text-xs font-bold mb-2">Assessment Room</label>
            <select id="classID"
              class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
              <option value="">-- Pilih Assessment Room --</option>
              <?php foreach ($classrooms as $c) { ?>
                <option value="<?= $c->classID ?>"><?= htmlspecialchars($c->classNm) ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <button type="button" id="btDownloadRegular"
              class="h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl text-white text-xs font-bold shadow hover:opacity-90">
              <span class="fa fa-file"></span> &nbsp; Download All Reports
            </button>

            <button type="button" id="btDownloadSpecial"
              class="h-14 bg-gradient-to-r from-emerald-300 to-emerald-500 rounded-2xl text-white text-xs font-bold shadow hover:opacity-90">
              <span class="fa fa-file-archive-o"></span> &nbsp; Download All Special Reports
            </button>
          </div>

          <div id="downloadProgress" class="hidden mb-4 rounded-xl border border-sky-200 bg-sky-50 p-4">
            <div class="text-sky-700 text-sm font-bold mb-2" id="progressText">Processing...</div>
            <div class="w-full bg-white rounded-full h-3 overflow-hidden">
              <div id="progressBar" class="h-3 bg-sky-500 rounded-full" style="width:0%"></div>
            </div>
          </div>

          <div class="bg-zinc-50 rounded-2xl p-4">
            <h4 class="text-zinc-600 text-sm font-bold mb-3">Daftar Proses</h4>
            <div id="logBox" class="text-xs text-zinc-600 space-y-1 max-h-[300px] overflow-y-auto">
              Belum ada proses.
            </div>
          </div>

        </div>
      </div>

    </div>
  </main>

  <?php include "includes/footer3.php"; ?>

  <script>
    var base_url = "<?= base_url() ?>";
  </script>
  <script src="<?= base_url() ?>dist/js/report_download.js?t=<?= time() ?>"></script>
</body>
</html>