<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Organisasi</title>
  <?php include "includes/include_js_css.php"; ?>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'contract'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url(); ?>dist/img/bg-banner-all.png"
               alt=""
               class="w-full h-full object-cover object-center"
               onerror="this.style.display='none'">
        </div>

        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">
            <?= isset($req) ? 'Update Organisasi' : 'Pendaftaran Organisasi' ?>
          </h2>
        </div>
      </div>

      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6">

          <?php if (isset($err)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
              <?= $err ?>
            </div>
          <?php endif; ?>

          <?php
            $is_edit = isset($req);
            $action = $is_edit
              ? base_url('Contract/update_type')
              : base_url('Contract/add_type');

            $data = $viewProduct;

            $contract_no = $data->contract_no ?? '';
            $startDt = !empty($data->startDt) ? date('Y-m-d\TH:i', strtotime($data->startDt)) : '';
            $endDt = !empty($data->endDt) ? date('Y-m-d\TH:i', strtotime($data->endDt)) : '';
            $nama_organisasi = $data->nama_organisasi ?? '';
            $job_desc = $data->job_desc ?? '';
            $classID = $data->classID ?? '';
            $active = $data->active ?? 0;
          ?>

          <form method="POST" action="<?= $action ?>" class="space-y-5">

            <?php if ($is_edit): ?>
              <input type="hidden" name="contractID" id="contractID" value="<?= $req ?>">
            <?php endif; ?>

            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">ID Organisasi</label>
              <input type="text"
                     name="contract_no"
                     id="contract_no"
                     value="<?= htmlspecialchars($contract_no) ?>"
                     placeholder="ID Organisasi..."
                     class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Tanggal Mulai</label>
                <input type="datetime-local"
                       name="startDt"
                       id="startDt"
                       value="<?= $startDt ?>"
                       class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
              </div>

              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Tanggal Selesai</label>
                <input type="datetime-local"
                       name="endDt"
                       id="endDt"
                       value="<?= $endDt ?>"
                       class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
              </div>
            </div>

            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Nama Organisasi</label>
              <input type="text"
                     name="nama_organisasi"
                     id="nama_organisasi"
                     value="<?= htmlspecialchars($nama_organisasi) ?>"
                     placeholder="Nama organisasi..."
                     class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
            </div>

            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Job Description</label>
              <textarea name="job_desc"
                        id="job_desc"
                        rows="5"
                        placeholder="Deskripsi pekerjaan..."
                        class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"><?= htmlspecialchars($job_desc) ?></textarea>
            </div>

            <!-- Redirect Assessment -->
            <div>
              <label class="block text-neutral-500 text-xs font-bold mb-2">Redirect Assessment</label>
              <select class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400" id="classID" name="classID">
                <option value="">- Tidak ada -</option>
                <?php foreach ($class as $c): ?>
                  <option value="<?= $c->classID ?>"
                    <?= (isset($req) && $c->classID == $classID) ? 'selected' : '' ?>>
                    <?= $c->classNm ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div>
              <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox"
                       name="active"
                       id="active"
                       value="1"
                       <?= $active == 1 ? 'checked' : '' ?>
                       class="w-5 h-5 accent-sky-500">
                <span class="text-xs font-bold text-zinc-600">Active ?</span>
              </label>
            </div>

            <div class="pt-4">
              <button type="submit"
                      name="sbmtBttn"
                      id="sbmtBttn"
                      class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                <?= $is_edit ? 'Update Kontrak' : 'Submit Kontrak' ?>
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </main>

  <?php include "includes/footer3.php" ?>
</body>
</html>
