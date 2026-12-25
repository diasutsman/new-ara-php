<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Log Pelanggaran</title>
  <?php include "includes/include_js_css.php"; ?>
  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    }

    [x-cloak] {
      display: none !important;
    }

    .btn-ara-primary {
      background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);
      color: #ffffff !important;
      border-radius: 12px;
      font-weight: 700;
      border: none;
      box-shadow: 0 4px 14px rgba(1, 167, 230, 0.25);
      transition: all 0.2s ease;
      text-decoration: none !important;
    }

    .btn-ara-primary:hover {
      opacity: 0.95;
      transform: translateY(-1px);
      color: #ffffff !important;
      text-decoration: none !important;
    }

    .btn-ara-secondary {
      background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);
      color: #52525b !important;
      border-radius: 12px;
      font-weight: 700;
      border: 1px solid #d4d4d8;
      transition: all 0.2s ease;
      text-decoration: none !important;
    }

    .btn-ara-secondary:hover {
      background: linear-gradient(90deg, #f4f4f5 0%, #d4d4d8 100%);
      color: #3f3f46 !important;
      text-decoration: none !important;
    }

    table.violation-table {
      border-collapse: separate !important;
      border-spacing: 0 8px !important;
      width: 100% !important;
    }

    table.violation-table thead th {
      background: transparent !important;
      border: none !important;
      padding: 8px 14px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #64748b !important;
      white-space: nowrap;
    }

    table.violation-table tbody tr {
      background: #ffffff !important;
      transition: all 0.15s ease;
    }

    table.violation-table tbody tr:hover {
      background: #f0f9ff !important;
    }

    table.violation-table tbody td {
      border: none !important;
      padding: 13px 14px !important;
      font-size: 12px !important;
      font-weight: 600 !important;
      color: #334155 !important;
      vertical-align: middle !important;
    }

    table.violation-table tbody tr td:first-child {
      border-top-left-radius: 14px !important;
      border-bottom-left-radius: 14px !important;
    }

    table.violation-table tbody tr td:last-child {
      border-top-right-radius: 14px !important;
      border-bottom-right-radius: 14px !important;
    }

    .ara-dt-shell .dataTables_wrapper {
      overflow-x: visible !important;
      width: 100% !important;
    }

    .ara-dt-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 10px;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_length,
    .ara-dt-shell .dataTables_wrapper .dataTables_filter {
      float: none !important;
      margin: 0 !important;
      text-align: left !important;
      width: auto !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_length label,
    .ara-dt-shell .dataTables_wrapper .dataTables_filter label {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 12px;
      font-weight: 700;
      color: #475569;
      margin: 0;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_filter input {
      background: #ffffff;
      border: 1.5px solid #cbd5e1;
      border-radius: 12px;
      padding: 8px 14px;
      height: 40px;
      font-size: 12px;
      font-weight: 600;
      color: #334155;
      outline: none;
      min-width: 240px;
      margin-left: 0 !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #0ea5e9;
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.14);
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_length select {
      background: #ffffff;
      border: 1.5px solid #cbd5e1;
      border-radius: 10px;
      padding: 5px 10px;
      height: 38px;
      width: auto !important;
      font-size: 12px;
      font-weight: 700;
      color: #334155;
      outline: none;
    }

    .ara-dt-table-scroll {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      width: 100%;
    }

    .ara-dt-footer {
      background: #ffffff;
      border: 1.5px solid #e2e8f0;
      border-radius: 16px;
      padding: 12px 18px;
      margin-top: 14px;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_info {
      float: none !important;
      clear: none !important;
      padding: 0 !important;
      margin: 0 !important;
      font-size: 12.5px !important;
      font-weight: 700 !important;
      color: #334155 !important;
      display: inline-flex !important;
      align-items: center !important;
      flex-wrap: wrap !important;
      gap: 8px !important;
      white-space: normal !important;
    }

    .ara-page-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 11px;
      border-radius: 9999px;
      background: #e0f2fe;
      color: #0369a1;
      border: 1px solid #7dd3fc;
      font-size: 11.5px;
      font-weight: 800;
      line-height: 1.2;
      white-space: nowrap;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate {
      float: none !important;
      margin: 0 !important;
      padding: 0 !important;
      text-align: right !important;
      white-space: normal !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination {
      display: flex !important;
      flex-wrap: wrap !important;
      align-items: center !important;
      justify-content: flex-end !important;
      gap: 6px !important;
      list-style: none !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button {
      display: inline-flex !important;
      padding: 0 !important;
      margin: 0 !important;
      border: none !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button > a,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button > span,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      min-width: 38px !important;
      height: 38px !important;
      padding: 0 12px !important;
      margin: 0 !important;
      border-radius: 11px !important;
      font-size: 12.5px !important;
      font-weight: 800 !important;
      line-height: 1 !important;
      text-decoration: none !important;
      background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%) !important;
      color: #3f3f46 !important;
      border: 1.5px solid #cbd5e1 !important;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08) !important;
      transition: all 0.18s ease !important;
      cursor: pointer !important;
      user-select: none !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button {
      margin-left: 4px !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button:not(.active):not(.disabled) > a:hover,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button:not(.current):not(.disabled):hover {
      background: linear-gradient(90deg, #e0f2fe 0%, #bae6fd 100%) !important;
      color: #0369a1 !important;
      border-color: #38bdf8 !important;
      box-shadow: 0 4px 10px rgba(2, 132, 199, 0.18) !important;
      transform: translateY(-1px);
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button.active > a,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button.active > span,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button.active > a:hover,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button.active > a:focus,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button.current,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button.current:hover {
      background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%) !important;
      color: #ffffff !important;
      border: 1.5px solid #0284c7 !important;
      box-shadow: 0 4px 14px rgba(1, 167, 230, 0.45), 0 0 0 3px rgba(14, 165, 233, 0.22) !important;
      font-weight: 800 !important;
      transform: translateY(-1px);
      outline: none !important;
      cursor: default !important;
    }

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button.disabled > a,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button.disabled > span,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button.disabled > a:hover,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button.disabled,
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button.disabled:hover {
      background: #f8fafc !important;
      color: #94a3b8 !important;
      border: 1.5px solid #e2e8f0 !important;
      box-shadow: none !important;
      opacity: 0.65 !important;
      cursor: not-allowed !important;
      transform: none !important;
    }

    @media (max-width: 640px) {
      .ara-dt-toolbar {
        flex-direction: column;
        align-items: stretch;
      }
      .ara-dt-shell .dataTables_wrapper .dataTables_filter input {
        width: 100% !important;
        min-width: 0 !important;
      }
      .ara-dt-footer {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 12px;
      }
      .ara-dt-shell .dataTables_wrapper .dataTables_info {
        justify-content: center !important;
        width: 100% !important;
      }
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate,
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination {
        width: 100% !important;
        justify-content: center !important;
      }
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button > a,
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button > span,
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button {
        min-width: 38px !important;
        height: 40px !important;
      }
    }
  </style>
</head>

<?php
  $totalViolations = isset($violations) ? count($violations) : 0;
  $totalUsersViolated = isset($user_summaries) ? count($user_summaries) : 0;
  $cameraCount = 0;
  $appBrowserCount = 0;
  $photoAvailableCount = 0;
  if (!empty($violations)) {
    foreach ($violations as $v) {
      if (in_array($v->violation_type, array('face_missing', 'multiple_faces', 'camera_disconnected', 'camera_permission_denied'))) {
        $cameraCount++;
      } else {
        $appBrowserCount++;
      }
      if (!empty($v->snapshot_image)) {
        $photoAvailableCount++;
      }
    }
  }

  $selectedUserFilter = isset($filters['userID']) ? (string)$filters['userID'] : '';
  $curClass    = isset($filters['classID']) ? (string)$filters['classID'] : '';
  $curExam     = isset($filters['examID']) ? (string)$filters['examID'] : '';
  $curType     = isset($filters['violation_type']) ? (string)$filters['violation_type'] : '';
  $curSource   = isset($filters['source']) ? (string)$filters['source'] : '';
  $curHasPhoto = isset($filters['has_photo']) ? (string)$filters['has_photo'] : '';
  $curDateFrom = isset($filters['date_from']) ? (string)$filters['date_from'] : '';
  $curDateTo   = isset($filters['date_to']) ? (string)$filters['date_to'] : '';
  $curSearch   = isset($filters['search']) ? (string)$filters['search'] : '';

  $hasActiveFilter = (
    ($is_admin && $selectedUserFilter !== '') ||
    ($is_admin && $curClass !== '') ||
    $curExam !== '' ||
    $curType !== '' ||
    $curSource !== '' ||
    $curHasPhoto !== '' ||
    $curDateFrom !== '' ||
    $curDateTo !== '' ||
    $curSearch !== ''
  );

  $qsSuffix = !empty($export_query) ? ('?' . $export_query) : '';
  $csvSuffix = !empty($export_query) ? ('?format=csv&' . $export_query) : '?format=csv';

  $initialTab = 'AllLogs';
  if ($is_admin && isset($requested_tab) && $requested_tab === 'ByUser') {
    $initialTab = 'ByUser';
  }
?>

<body id="violationPageBody" class="bg-white antialiased" x-data="{
  sidebarOpen: (localStorage.getItem('ara_sidebar_open') !== null ? (localStorage.getItem('ara_sidebar_open') === 'true') : (window.innerWidth >= 1024)),
  activeTab: '<?php echo $initialTab; ?>',
  filterLoading: false,
  userModalOpen: false,
  modalUserName: '',
  modalUserUsername: '',
  modalUserID: '',
  modalLoading: false,
  modalLogs: [],
  photoModalOpen: false,
  modalPhotoUrl: '',
  modalDownloadUrl: '',
  modalPhotoTitle: '',
  modalPhotoMeta: '',
  switchTab(tab) {
    this.activeTab = tab;
    setTimeout(function() {
      if (window.jQuery && window.jQuery.fn.DataTable) {
        window.jQuery($.fn.dataTable.tables(true)).DataTable().columns.adjust().draw(false);
      }
    }, 60);
  },
  applyQuickUserFilter(uid) {
    var sel = document.getElementById('filterUserID');
    if (sel) {
      sel.value = uid || '';
    }
    this.userModalOpen = false;
    this.activeTab = 'AllLogs';
    if (typeof window.runViolationAjaxFilter === 'function') {
      window.runViolationAjaxFilter(false);
    }
  },
  openPhotoModal(url, title, meta, downloadUrl) {
    this.modalPhotoUrl = url;
    this.modalDownloadUrl = downloadUrl || url;
    this.modalPhotoTitle = title || 'Bukti Foto Pelanggaran';
    this.modalPhotoMeta = meta || '';
    this.photoModalOpen = true;
  },
  openUserModal(uid, name, uname) {
    var self = this;
    this.modalUserID = uid;
    this.modalUserName = name || uid;
    this.modalUserUsername = uname || '';
    this.userModalOpen = true;
    this.modalLoading = true;
    this.modalLogs = [];
    fetch('<?php echo base_url(); ?>Violation/user_json/' + encodeURIComponent(uid), { credentials: 'same-origin' })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        self.modalLogs = (res && res.data) ? res.data : [];
        self.modalLoading = false;
      })
      .catch(function() {
        self.modalLoading = false;
      });
  }
}" x-init="$watch('sidebarOpen', val => localStorage.setItem('ara_sidebar_open', val))">

  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'violation_log'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[95px] sm:pt-[105px] pb-28 min-h-screen transition-all duration-300" :class="sidebarOpen ? 'lg:ml-[260px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">

      <!-- Banner Header + Quick Export Actions -->
      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-sky-600 shadow-md">
        <div class="relative z-10 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <div>
            <div class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full mb-2">
              <i class="fa fa-shield"></i>
              <span><?php echo $is_admin ? 'Panel Pengawasan Admin' : 'Riwayat Pengawasan Peserta'; ?></span>
            </div>
            <h2 class="text-white text-xl sm:text-2xl font-extrabold leading-tight">
              <?php echo $is_admin ? 'Log Pelanggaran Peserta Assessment' : 'Log Pelanggaran Saya'; ?>
            </h2>
            <p class="text-white/90 text-xs sm:text-sm mt-1 max-w-2xl">
              <?php if ($is_admin): ?>
                Pantau, filter, dan unduh laporan catatan pelanggaran beserta bukti foto/screenshot pengawasan kamera, browser, maupun aplikasi ARA.
              <?php else: ?>
                Daftar catatan peringatan sistem pengawasan kamera dan aplikasi selama Anda mengerjakan sesi ujian assessment.
              <?php endif; ?>
            </p>
          </div>

          <!-- Download / Export Toolbar (Follows Active Filters Automatically) -->
          <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a id="btnDownloadZip"
               href="<?php echo base_url('Violation/download_zip' . $qsSuffix); ?>"
               class="h-11 px-4 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-xs font-extrabold inline-flex items-center gap-2 shadow-sm transition-all">
              <i class="fa fa-file-archive-o text-sm"></i>
              <span id="btnDownloadZipLabel">Unduh Bukti SS (.ZIP) (<?php echo (int)$photoAvailableCount; ?>)</span>
            </a>
            <a id="btnExportPdf"
               href="<?php echo base_url('Violation/export_pdf' . $qsSuffix); ?>"
               class="h-11 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold inline-flex items-center gap-2 shadow-sm transition-all">
              <i class="fa fa-file-pdf-o text-sm"></i>
              <span>Unduh PDF (+ Foto)</span>
            </a>
            <a id="btnExportExcel"
               href="<?php echo base_url('Violation/export_excel' . $qsSuffix); ?>"
               class="h-11 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold inline-flex items-center gap-2 shadow-sm transition-all">
              <i class="fa fa-file-excel-o text-sm"></i>
              <span>Unduh Excel (.XLS)</span>
            </a>
            <a id="btnExportCsv"
               href="<?php echo base_url('Violation/export_excel' . $csvSuffix); ?>"
               class="btn-ara-secondary h-11 px-3.5 text-xs inline-flex items-center gap-1.5">
              <i class="fa fa-download"></i>
              <span>CSV</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Summary Stat Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 <?php echo $is_admin ? 'lg:grid-cols-4' : 'lg:grid-cols-3'; ?> gap-4 mb-6">
        <div class="rounded-2xl p-4 sm:p-5 border border-rose-200 bg-gradient-to-r from-rose-50 to-red-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-exclamation-triangle"></i>
          </div>
          <div>
            <div id="statTotalViolations" class="text-2xl sm:text-3xl font-extrabold text-rose-600"><?php echo number_format($totalViolations); ?></div>
            <div class="text-xs font-bold text-slate-600">Total Log Pelanggaran</div>
          </div>
        </div>

        <?php if ($is_admin): ?>
        <div class="rounded-2xl p-4 sm:p-5 border border-sky-200 bg-gradient-to-r from-sky-50 to-cyan-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-sky-500 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-users"></i>
          </div>
          <div>
            <div id="statTotalUsers" class="text-2xl sm:text-3xl font-extrabold text-sky-600"><?php echo number_format($totalUsersViolated); ?></div>
            <div class="text-xs font-bold text-slate-600">Peserta Tercatat Melanggar</div>
          </div>
        </div>
        <?php endif; ?>

        <div class="rounded-2xl p-4 sm:p-5 border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-video-camera"></i>
          </div>
          <div>
            <div id="statCameraCount" class="text-2xl sm:text-3xl font-extrabold text-amber-600"><?php echo number_format($cameraCount); ?></div>
            <div class="text-xs font-bold text-slate-600">Keluar Kamera / Wajah</div>
          </div>
        </div>

        <div class="rounded-2xl p-4 sm:p-5 border border-purple-200 bg-gradient-to-r from-purple-50 to-indigo-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-camera"></i>
          </div>
          <div>
            <div id="statPhotoCount" class="text-2xl sm:text-3xl font-extrabold text-purple-600"><?php echo number_format($photoAvailableCount); ?></div>
            <div class="text-xs font-bold text-slate-600">Bukti Foto / SS Tersedia</div>
          </div>
        </div>
      </div>

      <!-- Filter Box -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6 border border-zinc-200/70">
        <form id="violationFilterForm" method="get" action="<?php echo base_url('Violation'); ?>" class="space-y-4">
          <input type="hidden" name="tab" :value="activeTab">

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <?php if ($is_admin): ?>
              <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Peserta (User)</label>
                <select id="filterUserID" name="userID" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                  <option value="">-- Semua Peserta Pelanggar --</option>
                  <?php if (!empty($peserta_list)): ?>
                    <?php foreach ($peserta_list as $p): ?>
                      <option value="<?php echo htmlspecialchars((string)$p->userID); ?>" <?php echo ($selectedUserFilter !== '' && $selectedUserFilter === (string)$p->userID) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(($p->employee_name ?: $p->userID) . ' (' . ($p->username ?: $p->userID) . ')'); ?>
                        <?php echo ' — [' . (int)$p->violation_count . ' log]'; ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Assessment Room</label>
                <select id="filterClassID" name="classID" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                  <option value="">-- Semua Assessment Room --</option>
                  <?php if (!empty($classrooms)): ?>
                    <?php foreach ($classrooms as $c): ?>
                      <option value="<?php echo (int)$c->classID; ?>" <?php echo ($curClass !== '' && $curClass === (string)$c->classID) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c->classNm); ?>
                        <?php echo (!empty($c->violation_count) && (int)$c->violation_count > 0) ? ' (' . (int)$c->violation_count . ' log)' : ''; ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>
            <?php endif; ?>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Tahap Ujian / Assessment</label>
              <select id="filterExamID" name="examID" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                <option value="">-- Semua Tahap Ujian --</option>
                <?php if (!empty($exams)): ?>
                  <?php foreach ($exams as $ex): ?>
                    <option value="<?php echo (int)$ex->examID; ?>" <?php echo ($curExam !== '' && $curExam === (string)$ex->examID) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($ex->examTitle . (!empty($ex->classNm) ? ' — ' . $ex->classNm : '')); ?>
                      <?php echo ' (' . (int)$ex->violation_count . ')'; ?>
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Jenis Pelanggaran</label>
              <select id="filterType" name="type" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                <option value="">-- Semua Jenis Pelanggaran --</option>
                <option value="face_missing" <?php echo $curType === 'face_missing' ? 'selected' : ''; ?>>Keluar Kamera / Wajah Tidak Terdeteksi</option>
                <option value="multiple_faces" <?php echo $curType === 'multiple_faces' ? 'selected' : ''; ?>>Terdeteksi Lebih Dari 1 Wajah</option>
                <option value="camera_disconnected" <?php echo $curType === 'camera_disconnected' ? 'selected' : ''; ?>>Kamera Terputus / Dimatikan</option>
                <option value="camera_permission_denied" <?php echo $curType === 'camera_permission_denied' ? 'selected' : ''; ?>>Izin Kamera Ditolak</option>
                <option value="app_exit" <?php echo $curType === 'app_exit' ? 'selected' : ''; ?>>Keluar / Minimize Aplikasi ARA</option>
                <option value="unauthorized_app" <?php echo $curType === 'unauthorized_app' ? 'selected' : ''; ?>>Membuka Aplikasi Terlarang (ARA Desktop)</option>
                <option value="tab_switch" <?php echo $curType === 'tab_switch' ? 'selected' : ''; ?>>Pindah Tab / Minimize Browser</option>
                <option value="multiple_tab" <?php echo $curType === 'multiple_tab' ? 'selected' : ''; ?>>Membuka Tab Ganda</option>
                <option value="split_screen" <?php echo $curType === 'split_screen' ? 'selected' : ''; ?>>Split-Screen / Multi-Window</option>
                <option value="screenshot" <?php echo $curType === 'screenshot' ? 'selected' : ''; ?>>Screenshot Layar</option>
                <option value="screen_capture" <?php echo $curType === 'screen_capture' ? 'selected' : ''; ?>>Perekaman Layar / Screen Mirroring</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Sumber Aplikasi</label>
              <select id="filterSource" name="source" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                <option value="">-- Semua Sumber --</option>
                <option value="web" <?php echo $curSource === 'web' ? 'selected' : ''; ?>>Web Browser (Kamera / Tab)</option>
                <option value="ara_desktop" <?php echo $curSource === 'ara_desktop' ? 'selected' : ''; ?>>ARA Desktop App</option>
                <option value="ara_mobile" <?php echo $curSource === 'ara_mobile' ? 'selected' : ''; ?>>ARA Mobile App</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Lampiran Bukti Foto / SS</label>
              <select id="filterHasPhoto" name="has_photo" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                <option value="">-- Semua Log --</option>
                <option value="1" <?php echo $curHasPhoto === '1' ? 'selected' : ''; ?>>Hanya yang Ada Bukti Foto / SS</option>
                <option value="0" <?php echo $curHasPhoto === '0' ? 'selected' : ''; ?>>Tanpa Bukti Foto</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Dari Tanggal</label>
              <input type="date" id="filterDateFrom" name="date_from" value="<?php echo htmlspecialchars($curDateFrom); ?>"
                class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500" />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Sampai Tanggal</label>
              <input type="date" id="filterDateTo" name="date_to" value="<?php echo htmlspecialchars($curDateTo); ?>"
                class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500" />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Kata Kunci (Nama / Ujian / Ket.)</label>
              <input type="text" id="filterSearch" name="q" value="<?php echo htmlspecialchars($curSearch); ?>"
                placeholder="Ketik nama, username, ket..."
                class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500" />
            </div>
          </div>

          <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
            <div>
              <span id="activeFilterBadge"
                style="<?php echo $hasActiveFilter ? '' : 'display:none;'; ?>"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-sky-100 text-sky-800 text-xs font-extrabold">
                <i class="fa fa-check-circle text-sky-600"></i>
                <span id="activeFilterBadgeText">Filter aktif diterapkan (Menampilkan <?php echo (int)$totalViolations; ?> log &bull; <?php echo (int)$photoAvailableCount; ?> foto bukti)</span>
              </span>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3">
              <a id="btnResetFilter" href="<?php echo base_url('Violation'); ?>" class="btn-ara-secondary h-11 px-5 inline-flex items-center justify-center gap-2 text-xs w-full sm:w-auto text-center cursor-pointer">
                <i class="fa fa-refresh"></i> Reset Filter
              </a>
              <button id="btnApplyFilter" type="submit" class="btn-ara-primary h-11 px-6 inline-flex items-center justify-center gap-2 text-xs w-full sm:w-auto cursor-pointer">
                <i id="btnApplyFilterIcon" class="fa fa-filter"></i>
                <span id="btnApplyFilterText">Terapkan Filter</span>
              </button>
            </div>
          </div>
        </form>
      </div>

      <?php if ($is_admin): ?>
      <!-- Admin Mode Tabs: Detail Log vs Rekap Per User -->
      <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" id="tabBtnAllLogs" @click="switchTab('AllLogs')"
            :class="activeTab === 'AllLogs' ? 'btn-ara-primary' : 'btn-ara-secondary'"
            class="h-11 px-5 text-xs inline-flex items-center gap-2 cursor-pointer">
            <i class="fa fa-list-alt"></i>
            <span id="tabBtnAllLogsText">Detail Log Kronologis (<?php echo count($violations); ?>)</span>
          </button>
          <button type="button" id="tabBtnByUser" @click="switchTab('ByUser')"
            :class="activeTab === 'ByUser' ? 'btn-ara-primary' : 'btn-ara-secondary'"
            class="h-11 px-5 text-xs inline-flex items-center gap-2 cursor-pointer">
            <i class="fa fa-user"></i>
            <span id="tabBtnByUserText">Rekap Berdasarkan User (<?php echo count($user_summaries); ?>)</span>
          </button>
        </div>

        <form id="clearUserForm"
          style="<?php echo (!empty($selectedUserFilter) && count($violations) > 0) ? '' : 'display:none;'; ?>"
          method="post"
          action="<?php echo base_url(); ?>Violation/clear_user"
          onsubmit="return confirm('Yakin ingin menghapus seluruh log pelanggaran untuk user ini?');">
          <input type="hidden" id="clearUserIDInput" name="userID" value="<?php echo htmlspecialchars($selectedUserFilter); ?>">
          <button type="submit" class="h-11 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
            <i class="fa fa-trash"></i> Bersihkan Log User Ini
          </button>
        </form>
      </div>

      <!-- TAB 1: Rekap Berdasarkan User -->
      <div id="userSummaryCard" x-show="activeTab === 'ByUser'" x-cloak class="relative bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6 transition-opacity duration-150">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sky-500 text-base sm:text-lg font-extrabold flex items-center gap-2">
            <i class="fa fa-users"></i> Ringkasan Pelanggaran Berdasarkan User Login
          </h3>
        </div>

        <div class="ara-dt-shell">
          <table id="userSummaryTable" class="violation-table">
            <thead>
              <tr>
                <th style="width:45px">No.</th>
                <th>Nama Peserta</th>
                <th>Username</th>
                <th>Assessment Room</th>
                <th class="text-center">Pelanggaran Kamera</th>
                <th class="text-center">Keluar App / Tab</th>
                <th class="text-center">Bukti Foto</th>
                <th class="text-center">Total Pelanggaran</th>
                <th>Terakhir Melanggar</th>
                <th class="text-center">Aksi &amp; Unduh</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($user_summaries)): ?>
                <?php $idx = 0; foreach ($user_summaries as $us): $idx++; ?>
                  <tr>
                    <td class="text-center"><?php echo $idx; ?></td>
                    <td>
                      <div class="font-extrabold text-slate-800"><?php echo htmlspecialchars($us->employee_name ?: $us->userID); ?></div>
                      <div class="text-[11px] text-slate-400">ID: <?php echo htmlspecialchars($us->userID); ?></div>
                    </td>
                    <td><span class="font-bold text-sky-600"><?php echo htmlspecialchars($us->username ?: '-'); ?></span></td>
                    <td><?php echo htmlspecialchars($us->classNm ?: '-'); ?></td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-700">
                        <i class="fa fa-video-camera mr-1"></i> <?php echo (int)$us->camera_violations; ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-700">
                        <i class="fa fa-window-restore mr-1"></i> <?php echo (int)$us->app_violations + (int)$us->browser_violations; ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-purple-100 text-purple-700">
                        <i class="fa fa-camera mr-1"></i> <?php echo isset($us->photo_count) ? (int)$us->photo_count : 0; ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-600 text-white">
                        <?php echo (int)$us->total_violations; ?>x
                      </span>
                    </td>
                    <td>
                      <span class="text-xs text-slate-600 font-bold">
                        <?php echo !empty($us->last_violation_at) ? date('d M Y H:i:s', strtotime($us->last_violation_at)) : '-'; ?>
                      </span>
                    </td>
                    <td class="text-center whitespace-nowrap">
                      <div class="inline-flex items-center gap-1.5">
                        <button type="button"
                          @click="openUserModal('<?php echo htmlspecialchars($us->userID, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($us->employee_name ?: $us->userID, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($us->username ?: '', ENT_QUOTES); ?>')"
                          class="btn-ara-primary h-9 px-3 text-xs inline-flex items-center gap-1.5 cursor-pointer"
                          title="Lihat detail pelanggaran user ini">
                          <i class="fa fa-eye"></i> Detail
                        </button>
                        <button type="button"
                          @click="applyQuickUserFilter('<?php echo htmlspecialchars($us->userID, ENT_QUOTES); ?>')"
                          class="btn-ara-secondary h-9 px-3 text-xs inline-flex items-center gap-1.5 cursor-pointer"
                          title="Filter tabel untuk user ini tanpa reload halaman">
                          <i class="fa fa-filter"></i> Filter
                        </button>
                        <a href="<?php echo base_url('Violation/download_zip?userID=' . urlencode($us->userID)); ?>"
                          class="h-9 px-2.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-700 text-xs font-extrabold inline-flex items-center gap-1"
                          title="Unduh semua bukti foto/SS user ini (.ZIP)">
                          <i class="fa fa-file-archive-o"></i> ZIP SS
                        </a>
                        <a href="<?php echo base_url('Violation/export_pdf?userID=' . urlencode($us->userID)); ?>"
                          class="h-9 px-2.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-extrabold inline-flex items-center gap-1"
                          title="Unduh laporan PDF pelanggaran user ini">
                          <i class="fa fa-file-pdf-o"></i> PDF
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <!-- TAB 2 (Default): Detail Log Kronologis -->
      <div id="detailLogCard" x-show="!<?php echo $is_admin ? 'true' : 'false'; ?> || activeTab === 'AllLogs'" class="relative bg-zinc-100 rounded-[20px] p-4 sm:p-6 transition-opacity duration-150">
        <!-- Subtle Table Loading Indicator (Shown only over the table card during AJAX filter) -->
        <div id="tableAjaxOverlay" style="display:none;" class="absolute inset-0 z-20 bg-white/60 backdrop-blur-[1px] rounded-[20px] flex items-center justify-center">
          <div class="bg-white px-4 py-2.5 rounded-xl shadow-md border border-sky-200 text-sky-700 text-xs font-extrabold inline-flex items-center gap-2">
            <i class="fa fa-spinner fa-spin text-sm"></i> Memperbarui tabel pelanggaran...
          </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
          <h3 class="text-sky-500 text-base sm:text-lg font-extrabold flex items-center gap-2">
            <i class="fa fa-history"></i>
            <?php echo $is_admin ? 'Daftar Detail Log Pelanggaran' : 'Riwayat Pelanggaran Saya'; ?>
          </h3>
          <?php if ($is_admin): ?>
            <span id="selectedUserPill"
              style="<?php echo !empty($selectedUserFilter) ? '' : 'display:none;'; ?>"
              class="inline-flex items-center gap-1.5 bg-sky-100 text-sky-800 text-xs font-extrabold px-3 py-1.5 rounded-full">
              <i class="fa fa-user"></i>
              <span id="selectedUserPillText">Menampilkan User ID: <?php echo htmlspecialchars($selectedUserFilter); ?></span>
            </span>
          <?php endif; ?>
        </div>

        <div class="ara-dt-shell">
          <table id="violationLogTable" class="violation-table">
            <thead>
              <tr>
                <th style="width:45px">No.</th>
                <th>Waktu Kejadian</th>
                <?php if ($is_admin): ?>
                  <th>Peserta (User)</th>
                <?php endif; ?>
                <th>Room &amp; Tahap Ujian</th>
                <th>Jenis Pelanggaran</th>
                <th class="text-center" style="width:125px">Bukti Foto / SS</th>
                <th>Sumber</th>
                <th>Detail Keterangan</th>
                <th class="text-center" style="width:115px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($violations)): ?>
                <?php $no = 0; foreach ($violations as $v): $no++; ?>
                  <?php
                    $vType = $v->violation_type;
                    $isCam = in_array($vType, array('face_missing', 'multiple_faces', 'camera_disconnected', 'camera_permission_denied'));
                    $isApp = in_array($vType, array('app_exit', 'unauthorized_app', 'split_screen', 'screenshot', 'screen_capture'));
                    $badgeClass = $isCam
                      ? 'bg-rose-100 text-rose-700 border border-rose-200'
                      : ($isApp ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-sky-100 text-sky-700 border border-sky-200');
                    $iconClass = $isCam ? 'fa-video-camera' : ($isApp ? 'fa-desktop' : 'fa-window-maximize');

                    if ($v->source === 'ara_desktop') {
                      $sourceBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-indigo-100 text-indigo-700"><i class="fa fa-laptop"></i> ARA Desktop</span>';
                    } elseif ($v->source === 'ara_mobile') {
                      $sourceBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-700"><i class="fa fa-mobile"></i> ARA Mobile</span>';
                    } else {
                      $sourceBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-100 text-slate-700"><i class="fa fa-globe"></i> Web Browser</span>';
                    }

                    $hasSnapshot = !empty($v->snapshot_image);
                    $inlineImgUrl = $hasSnapshot ? base_url('Violation/download_photo?id=' . (int)$v->violationID . '&inline=1') : '';
                    $downloadImgUrl = $hasSnapshot ? base_url('Violation/download_photo?id=' . (int)$v->violationID) : '';
                    $resolvedEmpName = !empty($v->resolved_name) ? $v->resolved_name : ($v->employee_name ?: $v->userID);
                    $resolvedUname = !empty($v->resolved_username) ? $v->resolved_username : ($v->username ?: $v->userID);
                  ?>
                  <tr>
                    <td class="text-center"><?php echo $no; ?></td>
                    <td class="whitespace-nowrap">
                      <div class="font-extrabold text-slate-800"><?php echo date('d M Y', strtotime($v->created_at)); ?></div>
                      <div class="text-xs text-sky-600 font-bold"><?php echo date('H:i:s', strtotime($v->created_at)); ?> WIB</div>
                    </td>
                    <?php if ($is_admin): ?>
                      <td>
                        <div class="font-extrabold text-slate-800">
                          <?php echo htmlspecialchars($resolvedEmpName); ?>
                        </div>
                        <div class="text-[11px] text-slate-500">
                          @<?php echo htmlspecialchars($resolvedUname); ?>
                        </div>
                      </td>
                    <?php endif; ?>
                    <td>
                      <div class="font-bold text-slate-800">
                        <?php echo htmlspecialchars(!empty($v->resolved_examTitle) ? $v->resolved_examTitle : ($v->examTitle ?: 'Sesi Assessment')); ?>
                      </div>
                      <div class="text-[11px] text-slate-500">
                        Room: <?php echo htmlspecialchars(!empty($v->resolved_classNm) ? $v->resolved_classNm : ($v->classNm ?: '-')); ?>
                      </div>
                    </td>
                    <td>
                      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold <?php echo $badgeClass; ?>">
                        <i class="fa <?php echo $iconClass; ?>"></i>
                        <?php echo htmlspecialchars($v->violation_label ?: $v->violation_type); ?>
                      </span>
                    </td>
                    <td class="text-center whitespace-nowrap">
                      <?php if ($hasSnapshot): ?>
                        <div class="inline-flex flex-col items-center gap-1">
                          <div class="relative group cursor-pointer inline-block"
                               @click="openPhotoModal('<?php echo $inlineImgUrl; ?>', '<?php echo htmlspecialchars($v->violation_label ?: $v->violation_type, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($resolvedEmpName . ' • ' . date('d M Y H:i:s', strtotime($v->created_at)), ENT_QUOTES); ?>', '<?php echo $downloadImgUrl; ?>')"
                               title="Klik untuk memperbesar bukti foto">
                            <img src="<?php echo $inlineImgUrl; ?>" class="w-16 h-11 rounded-lg object-cover border border-slate-300 shadow-xs transition-transform group-hover:scale-105 group-hover:border-sky-500" alt="Bukti Foto" />
                            <span class="absolute inset-0 bg-slate-900/35 opacity-0 group-hover:opacity-100 rounded-lg transition-opacity flex items-center justify-center text-white text-[11px] pointer-events-none">
                              <i class="fa fa-search-plus"></i>
                            </span>
                          </div>
                          <a href="<?php echo $downloadImgUrl; ?>"
                             class="row-download-photo text-[11px] text-sky-600 hover:text-sky-700 font-extrabold inline-flex items-center gap-1"
                             title="Unduh bukti foto/SS pelanggaran ini">
                            <i class="fa fa-download"></i> Unduh SS
                          </a>
                        </div>
                      <?php else: ?>
                        <span class="text-xs text-slate-400 font-bold">-</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo $sourceBadge; ?></td>
                    <td style="max-width:320px;white-space:normal;">
                      <div class="text-xs text-slate-700 leading-relaxed"><?php echo htmlspecialchars($v->description ?: '-'); ?></div>
                    </td>
                    <td class="text-center whitespace-nowrap">
                      <div class="inline-flex items-center gap-1">
                        <?php if ($hasSnapshot): ?>
                          <a href="<?php echo $downloadImgUrl; ?>"
                            class="h-8 px-2.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-bold inline-flex items-center"
                            title="Unduh file bukti foto / SS">
                            <i class="fa fa-download"></i>
                          </a>
                        <?php endif; ?>
                        <?php if ($is_admin): ?>
                          <button type="button"
                            @click="openUserModal('<?php echo htmlspecialchars($v->userID, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($resolvedEmpName, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($resolvedUname, ENT_QUOTES); ?>')"
                            class="h-8 px-2.5 rounded-lg bg-sky-100 hover:bg-sky-200 text-sky-700 text-xs font-bold cursor-pointer"
                            title="Lihat semua pelanggaran user ini">
                            <i class="fa fa-user"></i>
                          </button>
                          <a href="<?php echo base_url('Violation/delete?id=' . (int)$v->violationID); ?>"
                            onclick="return confirm('Hapus catatan pelanggaran ini?');"
                            class="h-8 px-2.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold inline-flex items-center"
                            title="Hapus log ini">
                            <i class="fa fa-trash"></i>
                          </a>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>

  <?php if ($is_admin): ?>
  <!-- Modal Detail Pelanggaran Per User (Alpine.js) -->
  <div x-show="userModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6" @keydown.escape.window="userModalOpen = false">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs" @click="userModalOpen = false"></div>
    <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-10 flex flex-col max-h-[88vh]">
      <div class="px-6 py-4 flex items-center justify-between" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
        <div class="text-white">
          <div class="text-[11px] font-bold uppercase tracking-wider opacity-90">Log Pelanggaran Peserta</div>
          <h4 class="text-base sm:text-lg font-extrabold" x-text="modalUserName + (modalUserUsername ? ' (@' + modalUserUsername + ')' : '')"></h4>
        </div>
        <button type="button" @click="userModalOpen = false" class="w-9 h-9 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center cursor-pointer">
          <i class="fa fa-times"></i>
        </button>
      </div>

      <div class="p-5 sm:p-6 overflow-y-auto flex-1 bg-slate-50 space-y-3">
        <template x-if="modalLoading">
          <div class="text-center py-10 text-slate-500 text-sm font-bold">
            <i class="fa fa-spinner fa-spin mr-2"></i> Memuat data pelanggaran peserta...
          </div>
        </template>

        <template x-if="!modalLoading && modalLogs.length === 0">
          <div class="text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300 text-emerald-600 text-sm font-bold">
            <i class="fa fa-check-circle mr-1"></i> Tidak ada catatan pelanggaran untuk peserta ini.
          </div>
        </template>

        <template x-for="(item, idx) in modalLogs" :key="item.violationID || idx">
          <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
              <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-700" x-text="item.violation_label || item.violation_type"></span>
              <span class="text-xs font-bold text-slate-500" x-text="(item.created_at || '') + ' • ' + (item.source === 'ara_desktop' ? 'ARA Desktop' : (item.source === 'ara_mobile' ? 'ARA Mobile' : 'Web Browser'))"></span>
            </div>
            <div class="text-xs text-slate-700 font-medium leading-relaxed" x-text="item.description || '-'"></div>

            <template x-if="item.snapshot_image">
              <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                  <div class="relative group cursor-pointer"
                       @click="openPhotoModal(item.preview_photo_url || ('<?php echo base_url(); ?>' + item.snapshot_image), item.violation_label || item.violation_type, (item.employee_name || modalUserName) + ' • ' + (item.created_at || ''), item.download_photo_url || ('<?php echo base_url(); ?>Violation/download_photo?id=' + item.violationID))">
                    <img :src="item.preview_photo_url || ('<?php echo base_url(); ?>' + item.snapshot_image)" class="w-16 h-12 rounded-xl object-cover border border-slate-300 shadow-xs group-hover:scale-105 group-hover:border-sky-500 transition-all" alt="Bukti Foto" />
                    <span class="absolute inset-0 bg-slate-900/35 opacity-0 group-hover:opacity-100 rounded-xl transition-opacity flex items-center justify-center text-white text-[11px] pointer-events-none">
                      <i class="fa fa-search-plus"></i>
                    </span>
                  </div>
                  <div class="text-[11px] text-slate-500 font-bold">
                    <span class="text-sky-600 block"><i class="fa fa-camera mr-1"></i> Bukti Snapshot Kamera</span>
                    <span>Klik gambar untuk memperbesar</span>
                  </div>
                </div>
                <a :href="item.download_photo_url || ('<?php echo base_url(); ?>Violation/download_photo?id=' + item.violationID)"
                   class="btn-ara-secondary h-8 px-3 text-xs inline-flex items-center gap-1.5 shrink-0">
                  <i class="fa fa-download"></i> Unduh SS
                </a>
              </div>
            </template>

            <div class="text-[11px] text-slate-400 font-bold mt-2" x-show="item.examTitle || item.classNm">
              <span x-text="item.classNm ? ('Room: ' + item.classNm) : ''"></span>
              <span x-show="item.classNm && item.examTitle"> &bull; </span>
              <span x-text="item.examTitle ? ('Tahap: ' + item.examTitle) : ''"></span>
            </div>
          </div>
        </template>
      </div>

      <div class="px-6 py-3.5 bg-white border-t border-slate-200 flex flex-wrap items-center justify-between gap-2">
        <span class="text-xs font-extrabold text-slate-600" x-text="'Total: ' + modalLogs.length + ' Pelanggaran'"></span>
        <div class="flex flex-wrap items-center gap-2">
          <a :href="modalUserID ? ('<?php echo base_url(); ?>Violation/download_zip?userID=' + encodeURIComponent(modalUserID)) : '#'"
             class="h-10 px-3.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-700 text-xs font-extrabold inline-flex items-center gap-1.5">
            <i class="fa fa-file-archive-o"></i> Unduh ZIP SS
          </a>
          <a :href="modalUserID ? ('<?php echo base_url(); ?>Violation/export_pdf?userID=' + encodeURIComponent(modalUserID)) : '#'"
             class="h-10 px-3.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-extrabold inline-flex items-center gap-1.5">
            <i class="fa fa-file-pdf-o"></i> Unduh PDF
          </a>
          <button type="button"
             @click="applyQuickUserFilter(modalUserID)"
             class="btn-ara-primary h-10 px-4 text-xs inline-flex items-center gap-1.5 cursor-pointer">
            <i class="fa fa-filter"></i> Filter User Ini
          </button>
          <button type="button" @click="userModalOpen = false" class="btn-ara-secondary h-10 px-4 text-xs cursor-pointer">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Modal Lightbox Bukti Foto Pelanggaran (Alpine.js) -->
  <div x-show="photoModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-3 sm:p-6" @keydown.escape.window="photoModalOpen = false">
    <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-xs" @click="photoModalOpen = false"></div>
    <div class="relative w-full max-w-3xl bg-slate-900 rounded-3xl shadow-2xl border border-slate-700/60 overflow-hidden z-10 flex flex-col max-h-[92vh]">
      <div class="px-5 py-3.5 bg-slate-800/90 border-b border-slate-700 flex items-center justify-between text-white">
        <div>
          <div class="text-xs font-extrabold text-sky-400 flex items-center gap-1.5">
            <i class="fa fa-camera"></i>
            <span x-text="modalPhotoTitle"></span>
          </div>
          <div class="text-[11px] text-slate-400 font-medium mt-0.5" x-text="modalPhotoMeta"></div>
        </div>
        <button type="button" @click="photoModalOpen = false" class="w-8 h-8 rounded-full bg-slate-700 hover:bg-slate-600 text-white flex items-center justify-center cursor-pointer transition-colors">
          <i class="fa fa-times"></i>
        </button>
      </div>
      <div class="p-4 sm:p-6 flex items-center justify-center overflow-auto bg-black/40 flex-1">
        <img :src="modalPhotoUrl" class="max-w-full max-h-[68vh] rounded-2xl object-contain shadow-2xl border border-slate-700/50" alt="Bukti Foto Lengkap" />
      </div>
      <div class="px-5 py-3 bg-slate-800/90 border-t border-slate-700 flex items-center justify-between">
        <a id="btnModalDownloadPhoto"
           :href="modalDownloadUrl || modalPhotoUrl || '#'"
           class="btn-ara-secondary h-9 px-3.5 text-xs inline-flex items-center gap-1.5 text-slate-700 font-bold">
          <i class="fa fa-download"></i> Unduh Bukti Foto / SS
        </a>
        <button type="button" @click="photoModalOpen = false" class="btn-ara-primary h-9 px-4 text-xs cursor-pointer">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <?php include "includes/footer3.php"; ?>

  <script>
    (function () {
      var IS_ADMIN = <?php echo $is_admin ? 'true' : 'false'; ?>;
      var BASE_URL = '<?php echo base_url(); ?>';
      var logDT = null;
      var userDT = null;
      var activeController = null;
      var searchDebounceTimer = null;

      function escHtml(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function getAlpineState() {
        var bodyEl = document.getElementById('violationPageBody');
        if (!bodyEl) return null;
        if (window.Alpine && typeof window.Alpine.$data === 'function') {
          try { return window.Alpine.$data(bodyEl); } catch (e) {}
        }
        if (bodyEl.__x && bodyEl.__x.$data) {
          return bodyEl.__x.$data;
        }
        return null;
      }

      window.triggerViolationPhotoModal = function (btnEl) {
        var st = getAlpineState();
        if (!st) return;
        st.openPhotoModal(
          btnEl.getAttribute('data-inline-url') || '',
          btnEl.getAttribute('data-title') || 'Bukti Foto Pelanggaran',
          btnEl.getAttribute('data-meta') || '',
          btnEl.getAttribute('data-download-url') || ''
        );
      };

      window.triggerViolationUserModal = function (btnEl) {
        var st = getAlpineState();
        if (!st) return;
        st.openUserModal(
          btnEl.getAttribute('data-uid') || '',
          btnEl.getAttribute('data-name') || '',
          btnEl.getAttribute('data-uname') || ''
        );
      };

      window.triggerQuickUserFilter = function (btnEl) {
        var st = getAlpineState();
        var uid = btnEl.getAttribute('data-uid') || '';
        if (st && typeof st.applyQuickUserFilter === 'function') {
          st.applyQuickUserFilter(uid);
        } else {
          var sel = document.getElementById('filterUserID');
          if (sel) sel.value = uid;
          window.runViolationAjaxFilter(false);
        }
      };

      function buildDetailRowCells(no, r) {
        var badgeClass = r.category === 'cam'
          ? 'bg-rose-100 text-rose-700 border border-rose-200'
          : (r.category === 'app' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-sky-100 text-sky-700 border border-sky-200');
        var iconClass = r.category === 'cam' ? 'fa-video-camera' : (r.category === 'app' ? 'fa-desktop' : 'fa-window-maximize');

        var sourceBadge = '';
        if (r.source === 'ara_desktop') {
          sourceBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-indigo-100 text-indigo-700"><i class="fa fa-laptop"></i> ARA Desktop</span>';
        } else if (r.source === 'ara_mobile') {
          sourceBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-700"><i class="fa fa-mobile"></i> ARA Mobile</span>';
        } else {
          sourceBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-100 text-slate-700"><i class="fa fa-globe"></i> Web Browser</span>';
        }

        var photoCell = '<span class="text-xs text-slate-400 font-bold">-</span>';
        if (r.has_snapshot) {
          var metaText = r.employee_name + ' • ' + r.datetime_fmt;
          photoCell =
            '<div class="inline-flex flex-col items-center gap-1">' +
              '<div class="relative group cursor-pointer inline-block" ' +
                'onclick="window.triggerViolationPhotoModal(this)" ' +
                'data-inline-url="' + escHtml(r.inline_url) + '" ' +
                'data-download-url="' + escHtml(r.download_url) + '" ' +
                'data-title="' + escHtml(r.violation_label) + '" ' +
                'data-meta="' + escHtml(metaText) + '" ' +
                'title="Klik untuk memperbesar bukti foto">' +
                '<img src="' + escHtml(r.inline_url) + '" class="w-16 h-11 rounded-lg object-cover border border-slate-300 shadow-xs transition-transform group-hover:scale-105 group-hover:border-sky-500" alt="Bukti Foto" />' +
                '<span class="absolute inset-0 bg-slate-900/35 opacity-0 group-hover:opacity-100 rounded-lg transition-opacity flex items-center justify-center text-white text-[11px] pointer-events-none"><i class="fa fa-search-plus"></i></span>' +
              '</div>' +
              '<a href="' + escHtml(r.download_url) + '" class="row-download-photo text-[11px] text-sky-600 hover:text-sky-700 font-extrabold inline-flex items-center gap-1" title="Unduh bukti foto/SS pelanggaran ini">' +
                '<i class="fa fa-download"></i> Unduh SS' +
              '</a>' +
            '</div>';
        }

        var actionHtml = '<div class="inline-flex items-center gap-1">';
        if (r.has_snapshot) {
          actionHtml += '<a href="' + escHtml(r.download_url) + '" class="h-8 px-2.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-bold inline-flex items-center" title="Unduh file bukti foto / SS"><i class="fa fa-download"></i></a>';
        }
        if (IS_ADMIN) {
          actionHtml +=
            '<button type="button" onclick="window.triggerViolationUserModal(this)" ' +
              'data-uid="' + escHtml(r.userID) + '" ' +
              'data-name="' + escHtml(r.employee_name) + '" ' +
              'data-uname="' + escHtml(r.username) + '" ' +
              'class="h-8 px-2.5 rounded-lg bg-sky-100 hover:bg-sky-200 text-sky-700 text-xs font-bold cursor-pointer" title="Lihat semua pelanggaran user ini">' +
              '<i class="fa fa-user"></i>' +
            '</button>' +
            '<a href="' + escHtml(r.delete_url) + '" onclick="return confirm(\'Hapus catatan pelanggaran ini?\');" ' +
              'class="h-8 px-2.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold inline-flex items-center" title="Hapus log ini">' +
              '<i class="fa fa-trash"></i>' +
            '</a>';
        }
        actionHtml += '</div>';

        var cells = [];
        cells.push('<div class="text-center">' + no + '</div>');
        cells.push('<div class="whitespace-nowrap"><div class="font-extrabold text-slate-800">' + escHtml(r.date_fmt) + '</div><div class="text-xs text-sky-600 font-bold">' + escHtml(r.time_fmt) + '</div></div>');
        if (IS_ADMIN) {
          cells.push('<div><div class="font-extrabold text-slate-800">' + escHtml(r.employee_name) + '</div><div class="text-[11px] text-slate-500">@' + escHtml(r.username) + '</div></div>');
        }
        cells.push('<div><div class="font-bold text-slate-800">' + escHtml(r.examTitle) + '</div><div class="text-[11px] text-slate-500">Room: ' + escHtml(r.classNm) + '</div></div>');
        cells.push('<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold ' + badgeClass + '"><i class="fa ' + iconClass + '"></i> ' + escHtml(r.violation_label) + '</span>');
        cells.push('<div class="text-center whitespace-nowrap">' + photoCell + '</div>');
        cells.push(sourceBadge);
        cells.push('<div style="max-width:320px;white-space:normal;" class="text-xs text-slate-700 leading-relaxed">' + escHtml(r.description) + '</div>');
        cells.push('<div class="text-center whitespace-nowrap">' + actionHtml + '</div>');
        return cells;
      }

      function buildUserSummaryRowCells(idx, us) {
        return [
          '<div class="text-center">' + idx + '</div>',
          '<div><div class="font-extrabold text-slate-800">' + escHtml(us.employee_name) + '</div><div class="text-[11px] text-slate-400">ID: ' + escHtml(us.userID) + '</div></div>',
          '<span class="font-bold text-sky-600">' + escHtml(us.username) + '</span>',
          escHtml(us.classNm),
          '<div class="text-center"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-700"><i class="fa fa-video-camera mr-1"></i> ' + Number(us.camera_violations || 0) + '</span></div>',
          '<div class="text-center"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-700"><i class="fa fa-window-restore mr-1"></i> ' + Number(us.other_violations || 0) + '</span></div>',
          '<div class="text-center"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-purple-100 text-purple-700"><i class="fa fa-camera mr-1"></i> ' + Number(us.photo_count || 0) + '</span></div>',
          '<div class="text-center"><span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-600 text-white">' + Number(us.total_violations || 0) + 'x</span></div>',
          '<span class="text-xs text-slate-600 font-bold">' + escHtml(us.last_violation_fmt) + '</span>',
          '<div class="text-center whitespace-nowrap"><div class="inline-flex items-center gap-1.5">' +
            '<button type="button" onclick="window.triggerViolationUserModal(this)" data-uid="' + escHtml(us.userID) + '" data-name="' + escHtml(us.employee_name) + '" data-uname="' + escHtml(us.username) + '" class="btn-ara-primary h-9 px-3 text-xs inline-flex items-center gap-1.5 cursor-pointer" title="Lihat detail pelanggaran user ini"><i class="fa fa-eye"></i> Detail</button>' +
            '<button type="button" onclick="window.triggerQuickUserFilter(this)" data-uid="' + escHtml(us.userID) + '" class="btn-ara-secondary h-9 px-3 text-xs inline-flex items-center gap-1.5 cursor-pointer" title="Filter tabel untuk user ini tanpa reload halaman"><i class="fa fa-filter"></i> Filter</button>' +
            '<a href="' + escHtml(us.zip_url) + '" class="h-9 px-2.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-700 text-xs font-extrabold inline-flex items-center gap-1" title="Unduh semua bukti foto/SS user ini (.ZIP)"><i class="fa fa-file-archive-o"></i> ZIP SS</a>' +
            '<a href="' + escHtml(us.pdf_url) + '" class="h-9 px-2.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-extrabold inline-flex items-center gap-1" title="Unduh laporan PDF pelanggaran user ini"><i class="fa fa-file-pdf-o"></i> PDF</a>' +
          '</div></div>'
        ];
      }

      function setFilterLoadingState(loading) {
        var overlay = document.getElementById('tableAjaxOverlay');
        var icon = document.getElementById('btnApplyFilterIcon');
        var btnText = document.getElementById('btnApplyFilterText');
        if (overlay) overlay.style.display = loading ? 'flex' : 'none';
        if (icon) icon.className = loading ? 'fa fa-spinner fa-spin' : 'fa fa-filter';
        if (btnText) btnText.textContent = loading ? 'Memfilter...' : 'Terapkan Filter';
      }

      window.runViolationAjaxFilter = function (resetAll) {
        var form = document.getElementById('violationFilterForm');
        if (!form) return;

        if (resetAll) {
          var selects = form.querySelectorAll('select');
          for (var i = 0; i < selects.length; i++) selects[i].value = '';
          var inputs = form.querySelectorAll('input[type="date"], input[type="text"]');
          for (var j = 0; j < inputs.length; j++) inputs[j].value = '';
          if (logDT) logDT.search('');
          if (userDT) userDT.search('');
        }

        var params = new URLSearchParams();
        var fd = new FormData(form);
        fd.forEach(function (val, key) {
          var v = String(val || '').trim();
          if (v !== '' && key !== 'tab') {
            params.set(key, v);
          }
        });

        var qs = params.toString();
        var nextBrowserUrl = BASE_URL + 'Violation' + (qs ? ('?' + qs) : '');
        if (window.history && typeof window.history.replaceState === 'function') {
          window.history.replaceState(null, '', nextBrowserUrl);
        }

        if (activeController && typeof activeController.abort === 'function') {
          activeController.abort();
        }
        activeController = (typeof AbortController !== 'undefined') ? new AbortController() : null;

        setFilterLoadingState(true);

        fetch(BASE_URL + 'Violation/filter_json' + (qs ? ('?' + qs) : ''), {
          method: 'GET',
          credentials: 'same-origin',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          signal: activeController ? activeController.signal : undefined
        })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (!res || res.status !== 'ok') return;

            var stats = res.stats || {};
            var elTotal = document.getElementById('statTotalViolations');
            var elUsers = document.getElementById('statTotalUsers');
            var elCam = document.getElementById('statCameraCount');
            var elPhoto = document.getElementById('statPhotoCount');
            if (elTotal) elTotal.textContent = Number(stats.total_violations || 0).toLocaleString('en-US');
            if (elUsers) elUsers.textContent = Number(stats.total_users || 0).toLocaleString('en-US');
            if (elCam) elCam.textContent = Number(stats.camera_count || 0).toLocaleString('en-US');
            if (elPhoto) elPhoto.textContent = Number(stats.photo_count || 0).toLocaleString('en-US');

            // Update Export Toolbar Links & ZIP Counter
            if (res.urls) {
              var btnZip = document.getElementById('btnDownloadZip');
              var btnZipLbl = document.getElementById('btnDownloadZipLabel');
              var btnPdf = document.getElementById('btnExportPdf');
              var btnXls = document.getElementById('btnExportExcel');
              var btnCsv = document.getElementById('btnExportCsv');
              if (btnZip && res.urls.zip) btnZip.setAttribute('href', res.urls.zip);
              if (btnZipLbl) btnZipLbl.textContent = 'Unduh Bukti SS (.ZIP) (' + Number(stats.photo_count || 0) + ')';
              if (btnPdf && res.urls.pdf) btnPdf.setAttribute('href', res.urls.pdf);
              if (btnXls && res.urls.excel) btnXls.setAttribute('href', res.urls.excel);
              if (btnCsv && res.urls.csv) btnCsv.setAttribute('href', res.urls.csv);
            }

            // Update Active Filter Badge
            var badgeEl = document.getElementById('activeFilterBadge');
            var badgeTxt = document.getElementById('activeFilterBadgeText');
            if (badgeEl) {
              if (res.has_active_filter) {
                badgeEl.style.display = 'inline-flex';
                if (badgeTxt) {
                  badgeTxt.innerHTML = 'Filter aktif diterapkan (Menampilkan ' + Number(stats.total_violations || 0) + ' log &bull; ' + Number(stats.photo_count || 0) + ' foto bukti)';
                }
              } else {
                badgeEl.style.display = 'none';
              }
            }

            // Update Tab Counters & Selected User Controls
            var tabAllTxt = document.getElementById('tabBtnAllLogsText');
            var tabUserTxt = document.getElementById('tabBtnByUserText');
            if (tabAllTxt) tabAllTxt.textContent = 'Detail Log Kronologis (' + Number(stats.total_violations || 0) + ')';
            if (tabUserTxt) tabUserTxt.textContent = 'Rekap Berdasarkan User (' + Number(stats.total_users || 0) + ')';

            var selUserPill = document.getElementById('selectedUserPill');
            var selUserPillTxt = document.getElementById('selectedUserPillText');
            var clearForm = document.getElementById('clearUserForm');
            var clearInput = document.getElementById('clearUserIDInput');
            if (selUserPill) {
              if (res.selected_user_id) {
                selUserPill.style.display = 'inline-flex';
                if (selUserPillTxt) selUserPillTxt.textContent = 'Menampilkan User ID: ' + res.selected_user_id;
              } else {
                selUserPill.style.display = 'none';
              }
            }
            if (clearForm) {
              if (res.selected_user_id && Number(stats.total_violations || 0) > 0) {
                clearForm.style.display = '';
                if (clearInput) clearInput.value = res.selected_user_id;
              } else {
                clearForm.style.display = 'none';
              }
            }

            // Rebuild Detail Log DataTable without page reload
            if (logDT) {
              var newLogRows = [];
              var logs = res.violations || [];
              for (var k = 0; k < logs.length; k++) {
                newLogRows.push(buildDetailRowCells(k + 1, logs[k]));
              }
              logDT.clear();
              if (newLogRows.length > 0) {
                logDT.rows.add(newLogRows);
              }
              logDT.draw();
            }

            // Rebuild User Summary DataTable without page reload
            if (IS_ADMIN && userDT) {
              var newUserRows = [];
              var ulist = res.user_summaries || [];
              for (var m = 0; m < ulist.length; m++) {
                newUserRows.push(buildUserSummaryRowCells(m + 1, ulist[m]));
              }
              userDT.clear();
              if (newUserRows.length > 0) {
                userDT.rows.add(newUserRows);
              }
              userDT.draw();
            }
          })
          .catch(function (err) {
            if (err && err.name === 'AbortError') return;
          })
          .finally(function () {
            setFilterLoadingState(false);
          });
      };

      function updateDtPageIndicator(api, wrapperSelector) {
        if (!api || typeof api.page !== 'function') return;
        var info = api.page.info();
        var totalPages = Math.max(1, info.pages || 1);
        var curPage = (info.recordsDisplay > 0) ? (info.page + 1) : 1;
        var $infoEl = $(wrapperSelector).find('.dataTables_info');
        if ($infoEl.length) {
          $infoEl.find('.ara-page-pill').remove();
          $infoEl.append(
            ' <span class="ara-page-pill"><i class="fa fa-bookmark-o"></i> Hal. ' + curPage + ' dari ' + totalPages + '</span>'
          );
        }
      }

      $(document).ready(function () {
        var araDtDom = '<"ara-dt-toolbar"<"ara-dt-len"l><"ara-dt-search"f>><"ara-dt-table-scroll"t><"ara-dt-footer"ip>';

        if ($('#violationLogTable').length && $.fn.DataTable && !$.fn.DataTable.isDataTable('#violationLogTable')) {
          logDT = $('#violationLogTable').DataTable({
            dom: araDtDom,
            pageLength: 15,
            lengthMenu: [[10, 15, 25, 50, 100], [10, 15, 25, 50, 100]],
            order: [],
            createdRow: function (row) {
              $('td:eq(0), td:eq(5), td:last', row).addClass('text-center');
              $('td:eq(1), td:eq(5), td:last', row).addClass('whitespace-nowrap');
            },
            drawCallback: function () {
              updateDtPageIndicator(this.api(), '#violationLogTable_wrapper');
            },
            language: {
              search: "",
              searchPlaceholder: "Cari cepat di tabel log...",
              lengthMenu: "Tampilkan _MENU_ log",
              zeroRecords: "Tidak ada catatan pelanggaran sesuai pencarian",
              emptyTable: "Belum ada catatan pelanggaran untuk filter ini",
              info: "Menampilkan _START_ - _END_ dari _TOTAL_ log",
              infoEmpty: "Menampilkan 0 log",
              paginate: { previous: "‹ Sblm", next: "Lanjut ›" }
            }
          });
        }

        if ($('#userSummaryTable').length && $.fn.DataTable && !$.fn.DataTable.isDataTable('#userSummaryTable')) {
          userDT = $('#userSummaryTable').DataTable({
            dom: araDtDom,
            pageLength: 10,
            order: [],
            drawCallback: function () {
              updateDtPageIndicator(this.api(), '#userSummaryTable_wrapper');
            },
            language: {
              search: "",
              searchPlaceholder: "Cari nama peserta / username...",
              lengthMenu: "Tampilkan _MENU_ peserta",
              zeroRecords: "Tidak ada peserta ditemukan",
              emptyTable: "Belum ada peserta yang tercatat melakukan pelanggaran",
              info: "Menampilkan _START_ - _END_ dari _TOTAL_ peserta",
              infoEmpty: "Menampilkan 0 peserta",
              paginate: { previous: "‹ Sblm", next: "Lanjut ›" }
            }
          });
        }

        // Intercept Filter Form Submit -> AJAX Table Refresh (NO Full Page Reload!)
        $('#violationFilterForm').on('submit', function (e) {
          e.preventDefault();
          window.runViolationAjaxFilter(false);
        });

        // Auto-apply filter immediately when changing any dropdown or date input!
        $('#violationFilterForm select, #violationFilterForm input[type="date"]').on('change', function () {
          window.runViolationAjaxFilter(false);
        });

        // Debounced live AJAX filter when typing keyword in #filterSearch
        $('#filterSearch').on('input', function () {
          clearTimeout(searchDebounceTimer);
          searchDebounceTimer = setTimeout(function () {
            window.runViolationAjaxFilter(false);
          }, 350);
        });

        // Intercept Reset Filter Button -> Instant Reset & AJAX Table Refresh (NO Full Page Reload!)
        $('#btnResetFilter').on('click', function (e) {
          e.preventDefault();
          window.runViolationAjaxFilter(true);
        });
      });
    })();
  </script>
</body>

</html>
