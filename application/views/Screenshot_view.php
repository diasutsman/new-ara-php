<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Screenshot Ujian</title>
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
    }

    .btn-ara-primary:hover {
      opacity: 0.95;
      transform: translateY(-1px);
    }

    .btn-ara-secondary {
      background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);
      color: #71717a !important;
      border-radius: 12px;
      font-weight: 700;
      border: 1px solid #d4d4d8;
      transition: all 0.2s ease;
    }

    .btn-ara-secondary:hover {
      background: linear-gradient(90deg, #f4f4f5 0%, #d4d4d8 100%);
    }

    table.screenshot-table {
      border-collapse: separate !important;
      border-spacing: 0 8px !important;
      width: 100% !important;
    }

    table.screenshot-table thead th {
      background: transparent !important;
      border: none !important;
      padding: 8px 14px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #64748b !important;
      white-space: nowrap;
    }

    table.screenshot-table tbody tr {
      background: #ffffff !important;
      transition: all 0.15s ease;
    }

    table.screenshot-table tbody tr:hover {
      background: #f0f9ff !important;
    }

    table.screenshot-table tbody td {
      border: none !important;
      padding: 13px 14px !important;
      font-size: 12px !important;
      font-weight: 600 !important;
      color: #334155 !important;
      vertical-align: middle !important;
    }

    table.screenshot-table tbody tr td:first-child {
      border-top-left-radius: 14px !important;
      border-bottom-left-radius: 14px !important;
    }

    table.screenshot-table tbody tr td:last-child {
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

    .ara-dt-shell .dataTables_wrapper .dataTables_length select,
    .ara-perpage-select {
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

    .ara-dt-footer,
    .ara-pagination-bar {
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

    .ara-dt-shell .dataTables_wrapper .dataTables_info,
    .ara-pagination-info {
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

    .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination,
    .ara-page-nav {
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
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button,
    .ara-page-btn {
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
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button:not(.current):not(.disabled):hover,
    .ara-page-btn:not(.is-active):not(:disabled):hover {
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
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button.current:hover,
    .ara-page-btn.is-active {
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
    .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button.disabled:hover,
    .ara-page-btn:disabled {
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
      .ara-dt-footer,
      .ara-pagination-bar {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 12px;
      }
      .ara-dt-shell .dataTables_wrapper .dataTables_info,
      .ara-pagination-info {
        justify-content: center !important;
        width: 100% !important;
      }
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate,
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination,
      .ara-page-nav {
        width: 100% !important;
        justify-content: center !important;
      }
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button > a,
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate ul.pagination > li.paginate_button > span,
      .ara-dt-shell .dataTables_wrapper .dataTables_paginate a.paginate_button,
      .ara-page-btn {
        min-width: 38px !important;
        height: 40px !important;
      }
    }
  </style>
</head>

<?php
  $totalScreenshots = isset($screenshots) ? count($screenshots) : 0;
  $totalSessions = isset($session_groups) ? count($session_groups) : 0;
  $totalRooms = isset($room_groups) ? count($room_groups) : 0;
  $awalCount = 0;
  $tengahCount = 0;
  if (!empty($screenshots)) {
    foreach ($screenshots as $s) {
      if ($s->stage === 'awal') {
        $awalCount++;
      } elseif ($s->stage === 'tengah') {
        $tengahCount++;
      }
    }
  }
  $selectedUserFilter = isset($filters['userID']) ? (string)$filters['userID'] : '';
  $curClass = isset($filters['classID']) ? (string)$filters['classID'] : '';
  $curExam = isset($filters['examID']) ? (string)$filters['examID'] : '';
  $curStage = isset($filters['stage']) ? (string)$filters['stage'] : '';
  $selectedClassName = isset($selected_class_name) ? (string)$selected_class_name : '';
  $qsSuffix = !empty($export_query) ? ('?' . $export_query) : '';
  $hasActiveFilter = ($selectedUserFilter !== '' || $curClass !== '' || $curExam !== '' || $curStage !== '');
  $initialViewMode = (isset($requested_view) && in_array($requested_view, array('gallery', 'rooms', 'table'), true))
    ? $requested_view
    : 'gallery';

  if ($curClass !== '' && $selectedUserFilter === '') {
    $zipBtnLabel = 'Download ZIP Room Ini (Per Folder User) (' . (int)$totalScreenshots . ' File)';
    $zipBtnTitle = 'Unduh semua screenshot di Assessment Room ini dalam 1 ZIP, dikelompokkan otomatis ke folder per peserta';
  } elseif ($selectedUserFilter !== '') {
    $zipBtnLabel = 'Download ZIP Peserta Ini (' . (int)$totalScreenshots . ' File)';
    $zipBtnTitle = 'Unduh semua screenshot peserta sesuai filter aktif dalam format ZIP';
  } else {
    $zipBtnLabel = 'Download ZIP Semua Room (Per Folder User) (' . (int)$totalScreenshots . ' File)';
    $zipBtnTitle = 'Unduh seluruh screenshot sesuai filter dalam 1 ZIP, dikelompokkan per Room dan folder per peserta';
  }

  // Build non-user/non-room filter suffix for per-room ZIP links
  $roomExtraParams = array();
  if ($curExam !== '') $roomExtraParams['examID'] = $curExam;
  if ($curStage !== '') $roomExtraParams['stage'] = $curStage;
?>

<body class="bg-white antialiased" x-data="{
  sidebarOpen: (localStorage.getItem('ara_sidebar_open') !== null ? (localStorage.getItem('ara_sidebar_open') === 'true') : (window.innerWidth >= 1024)),
  viewMode: '<?php echo $initialViewMode; ?>',
  galleryTotal: <?php echo (int)$totalSessions; ?>,
  galleryPage: 1,
  galleryPerPage: 6,
  get galleryTotalPages() {
    var per = Number(this.galleryPerPage) || 6;
    return Math.max(1, Math.ceil(this.galleryTotal / per));
  },
  get galleryStartItem() {
    if (this.galleryTotal === 0) return 0;
    return ((this.galleryPage - 1) * Number(this.galleryPerPage)) + 1;
  },
  get galleryEndItem() {
    if (this.galleryTotal === 0) return 0;
    return Math.min(this.galleryTotal, this.galleryPage * Number(this.galleryPerPage));
  },
  get galleryPageItems() {
    var total = this.galleryTotalPages;
    var cur = this.galleryPage;
    if (total <= 7) {
      var all = [];
      for (var i = 1; i <= total; i++) all.push(i);
      return all;
    }
    var pages = [1];
    if (cur > 4) pages.push('...');
    var start = Math.max(2, cur - 1);
    var end = Math.min(total - 1, cur + 1);
    if (cur <= 4) { start = 2; end = 5; }
    if (cur >= total - 3) { start = total - 4; end = total - 1; }
    for (var p = start; p <= end; p++) {
      if (p > 1 && p < total) pages.push(p);
    }
    if (cur < total - 3) pages.push('...');
    pages.push(total);
    return pages;
  },
  isGalleryVisible(idx) {
    var per = Number(this.galleryPerPage) || 6;
    var start = (this.galleryPage - 1) * per;
    return idx >= start && idx < (start + per);
  },
  goToGalleryPage(p) {
    var target = Math.max(1, Math.min(this.galleryTotalPages, Number(p) || 1));
    if (target === this.galleryPage) return;
    this.galleryPage = target;
    var anchor = document.getElementById('gallerySectionTop');
    if (anchor && typeof anchor.scrollIntoView === 'function') {
      anchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  },
  onGalleryPerPageChange() {
    this.galleryPage = 1;
  },
  switchViewMode(mode) {
    this.viewMode = mode;
    if (mode === 'table' || mode === 'rooms') {
      setTimeout(function() {
        if (window.jQuery && window.jQuery.fn.DataTable) {
          var targetSel = (mode === 'rooms') ? '#screenshotRoomTable' : '#screenshotTable';
          if (window.jQuery.fn.DataTable.isDataTable(targetSel)) {
            window.jQuery(targetSel).DataTable().columns.adjust().draw(false);
          }
        }
      }, 60);
    }
  },
  photoModalOpen: false,
  modalPhotoUrl: '',
  modalPhotoTitle: '',
  modalPhotoMeta: '',
  openPhotoModal(url, title, meta) {
    this.modalPhotoUrl = url;
    this.modalPhotoTitle = title || 'Screenshot Ujian';
    this.modalPhotoMeta = meta || '';
    this.photoModalOpen = true;
  }
}" x-init="$watch('sidebarOpen', val => localStorage.setItem('ara_sidebar_open', val))">

  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'exam_screenshots'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[95px] sm:pt-[105px] pb-28 min-h-screen transition-all duration-300" :class="sidebarOpen ? 'lg:ml-[260px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">

      <!-- Banner Header + Bulk Per-Room / Filtered ZIP Export -->
      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-sky-600 shadow-md">
        <div class="relative z-10 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <div>
            <div class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full mb-2">
              <i class="fa fa-camera"></i>
              <span><?php echo $is_admin ? 'Dokumentasi Proctoring Admin' : 'Dokumentasi Sesi Ujian Peserta'; ?></span>
            </div>
            <h2 class="text-white text-xl sm:text-2xl font-extrabold leading-tight">
              <?php echo $is_admin ? 'Galeri & Riwayat Screenshot Ujian Peserta' : 'Hasil Screenshot Ujian Saya'; ?>
            </h2>
            <p class="text-white/90 text-xs sm:text-sm mt-1 max-w-2xl">
              <?php if ($is_admin): ?>
                Daftar tangkapan layar otomatis (2x setiap sesi: awal &amp; pertengahan ujian) beserta kamera peserta. Filter berdasarkan Assessment Room untuk mengunduh ZIP langsung per room yang dikelompokkan folder per peserta.
              <?php else: ?>
                Daftar hasil tangkapan layar otomatis (2x setiap sesi: awal masuk ujian dan pertengahan ujian) selama Anda mengerjakan assessment.
              <?php endif; ?>
            </p>
            <?php if ($curClass !== '' && $selectedClassName !== ''): ?>
              <div class="mt-2 inline-flex items-center gap-1.5 bg-white/20 text-white text-xs font-extrabold px-3 py-1 rounded-full">
                <i class="fa fa-building-o"></i>
                <span>Room Aktif: <?php echo htmlspecialchars($selectedClassName, ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
            <?php endif; ?>
          </div>

          <?php if ($is_admin): ?>
          <!-- Download ZIP Toolbar (Follows Active Room/User/Exam/Stage Filters Automatically) -->
          <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a id="btnDownloadScreenshotZip"
               href="<?php echo base_url('Screenshot/download_zip' . $qsSuffix); ?>"
               title="<?php echo htmlspecialchars($zipBtnTitle, ENT_QUOTES, 'UTF-8'); ?>"
               class="h-11 px-4 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-xs font-extrabold inline-flex items-center gap-2 shadow-sm transition-all">
              <i class="fa fa-file-archive-o text-sm"></i>
              <span id="btnDownloadScreenshotZipLabel"><?php echo htmlspecialchars($zipBtnLabel, ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Summary Stat Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-2xl p-4 sm:p-5 border border-sky-200 bg-gradient-to-r from-sky-50 to-cyan-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-sky-500 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-camera"></i>
          </div>
          <div>
            <div class="text-2xl sm:text-3xl font-extrabold text-sky-600"><?php echo number_format($totalScreenshots); ?></div>
            <div class="text-xs font-bold text-slate-600">Total Screenshot Tersimpan</div>
          </div>
        </div>

        <div class="rounded-2xl p-4 sm:p-5 border border-indigo-200 bg-gradient-to-r from-indigo-50 to-blue-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-indigo-500 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-desktop"></i>
          </div>
          <div>
            <div class="text-2xl sm:text-3xl font-extrabold text-indigo-600"><?php echo number_format($totalSessions); ?></div>
            <div class="text-xs font-bold text-slate-600">Total Sesi Assessment</div>
          </div>
        </div>

        <div class="rounded-2xl p-4 sm:p-5 border border-emerald-200 bg-gradient-to-r from-emerald-50 to-teal-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-play-circle"></i>
          </div>
          <div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600"><?php echo number_format($awalCount); ?></div>
            <div class="text-xs font-bold text-slate-600">Screenshot Awal (1/2)</div>
          </div>
        </div>

        <div class="rounded-2xl p-4 sm:p-5 border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
            <i class="fa fa-clock-o"></i>
          </div>
          <div>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-600"><?php echo number_format($tengahCount); ?></div>
            <div class="text-xs font-bold text-slate-600">Screenshot Pertengahan (2/2)</div>
          </div>
        </div>
      </div>

      <!-- Filter Box -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6 border border-zinc-200/70">
        <form id="screenshotFilterForm" method="get" action="<?php echo base_url(); ?>Screenshot" class="space-y-4">
          <input type="hidden" name="view" :value="viewMode">
          <div class="grid grid-cols-1 sm:grid-cols-2 <?php echo $is_admin ? 'lg:grid-cols-4' : 'lg:grid-cols-3'; ?> gap-3">
            <?php if ($is_admin): ?>
              <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Filter Peserta</label>
                <select id="ssFilterUserID" name="userID" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                  <option value="">-- Semua Peserta --</option>
                  <?php if (!empty($peserta_list)): ?>
                    <?php foreach ($peserta_list as $p): ?>
                      <option value="<?php echo htmlspecialchars($p->userID, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ((string)$selectedUserFilter === (string)$p->userID) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p->employee_name . ' (' . $p->username . ')', ENT_QUOTES, 'UTF-8'); ?>
                        <?php echo isset($p->screenshot_count) ? (' — [' . (int)$p->screenshot_count . ' file]') : ''; ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>
            <?php endif; ?>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Assessment Room</label>
              <select id="ssFilterClassID" name="classID" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                <option value="">-- Semua Room --</option>
                <?php if (!empty($classrooms)): ?>
                  <?php foreach ($classrooms as $c): ?>
                    <option value="<?php echo htmlspecialchars($c->classID, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($curClass !== '' && $curClass === (string)$c->classID) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($c->classNm, ENT_QUOTES, 'UTF-8'); ?>
                      <?php echo isset($c->screenshot_count) ? (' (' . (int)$c->screenshot_count . ' file • ' . (int)($c->user_count ?? 0) . ' peserta)') : ''; ?>
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Assessment / Exam</label>
              <select id="ssFilterExamID" name="examID" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                <option value="">-- Semua Exam --</option>
                <?php if (!empty($exams)): ?>
                  <?php foreach ($exams as $ex): ?>
                    <option value="<?php echo htmlspecialchars($ex->examID, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($curExam !== '' && $curExam === (string)$ex->examID) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($ex->examTitle . (!empty($ex->classNm) ? ' — ' . $ex->classNm : ''), ENT_QUOTES, 'UTF-8'); ?>
                      <?php echo isset($ex->screenshot_count) ? (' (' . (int)$ex->screenshot_count . ')') : ''; ?>
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">Tahap Screenshot</label>
              <select id="ssFilterStage" name="stage" class="w-full h-11 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-sky-500">
                <option value="">-- Semua Tahap (Awal &amp; Pertengahan) --</option>
                <option value="awal" <?php echo $curStage === 'awal' ? 'selected' : ''; ?>>Screenshot Awal (1/2)</option>
                <option value="tengah" <?php echo $curStage === 'tengah' ? 'selected' : ''; ?>>Screenshot Pertengahan (2/2)</option>
              </select>
            </div>
          </div>

          <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
            <div>
              <?php if ($hasActiveFilter): ?>
                <span id="ssActiveFilterBadge" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-sky-100 text-sky-800 text-xs font-extrabold">
                  <i class="fa fa-check-circle text-sky-600"></i>
                  <span>Filter aktif diterapkan (Menampilkan <?php echo (int)$totalScreenshots; ?> file dari <?php echo (int)$totalSessions; ?> sesi)</span>
                </span>
              <?php endif; ?>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3">
              <a href="<?php echo base_url(); ?>Screenshot" class="btn-ara-secondary h-11 px-5 inline-flex items-center justify-center gap-2 text-xs w-full sm:w-auto text-center">
                <i class="fa fa-refresh"></i> Reset
              </a>
              <?php if ($is_admin && $curClass !== ''): ?>
                <?php
                  $curRoomZipParams = $roomExtraParams;
                  $curRoomZipParams['classID'] = $curClass;
                  $curRoomZipUrl = base_url('Screenshot/download_zip?' . http_build_query($curRoomZipParams));
                ?>
                <a id="btnFilterDownloadRoomZip"
                   href="<?php echo $curRoomZipUrl; ?>"
                   class="h-11 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold inline-flex items-center justify-center gap-2 w-full sm:w-auto shadow-sm transition-all">
                  <i class="fa fa-folder-open"></i> Download ZIP Room Ini (Per Folder User)
                </a>
              <?php endif; ?>
              <button type="submit" class="btn-ara-primary h-11 px-6 inline-flex items-center justify-center gap-2 text-xs w-full sm:w-auto cursor-pointer">
                <i class="fa fa-filter"></i> Terapkan Filter
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- Mode Switcher: Galeri Sesi (2x Screenshot) vs Rekap Per Room vs Tabel Daftar -->
      <div id="gallerySectionTop" class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" id="tabBtnScreenshotGallery" @click="switchViewMode('gallery')"
            :class="viewMode === 'gallery' ? 'btn-ara-primary' : 'btn-ara-secondary'"
            class="h-11 px-5 text-xs inline-flex items-center gap-2 cursor-pointer">
            <i class="fa fa-th-large"></i> Galeri Sesi Ujian (<?php echo count($session_groups); ?> Sesi)
          </button>
          <button type="button" id="tabBtnScreenshotRooms" @click="switchViewMode('rooms')"
            :class="viewMode === 'rooms' ? 'btn-ara-primary' : 'btn-ara-secondary'"
            class="h-11 px-5 text-xs inline-flex items-center gap-2 cursor-pointer">
            <i class="fa fa-folder-open"></i> Rekap Per Room (<?php echo (int)$totalRooms; ?> Room)
          </button>
          <button type="button" id="tabBtnScreenshotTable" @click="switchViewMode('table')"
            :class="viewMode === 'table' ? 'btn-ara-primary' : 'btn-ara-secondary'"
            class="h-11 px-5 text-xs inline-flex items-center gap-2 cursor-pointer">
            <i class="fa fa-list"></i> Tabel Daftar Screenshot (<?php echo count($screenshots); ?> File)
          </button>
        </div>

        <?php if (!empty($session_groups)): ?>
        <div x-show="viewMode === 'gallery'" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600">
          <span>Tampilkan</span>
          <select x-model.number="galleryPerPage" @change="onGalleryPerPageChange()" class="ara-perpage-select">
            <option value="6">6 sesi</option>
            <option value="12">12 sesi</option>
            <option value="24">24 sesi</option>
            <option value="50">50 sesi</option>
          </select>
          <span>per halaman</span>
        </div>
        <?php endif; ?>
      </div>

      <!-- VIEW 1: Galeri Sesi Ujian (Menampilkan pasangan Screenshot Awal & Pertengahan per sesi) -->
      <div x-show="viewMode === 'gallery'" class="space-y-6">
        <?php if (!empty($session_groups)): ?>
          <?php $gIdx = -1; foreach ($session_groups as $sg): $gIdx++; ?>
            <div x-show="isGalleryVisible(<?php echo $gIdx; ?>)" class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 border border-slate-200/80 shadow-xs">
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 mb-4 border-b border-slate-200">
                <div>
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-700">
                      <i class="fa fa-file-text-o mr-1"></i> <?php echo htmlspecialchars($sg->examTitle); ?>
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-slate-600 border border-slate-200">
                      Room: <?php echo htmlspecialchars($sg->classNm); ?>
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-700">
                      Sesi #<?php echo (int)$sg->responseID; ?>
                    </span>
                  </div>
                  <div class="mt-2 text-xs sm:text-sm font-extrabold text-slate-800">
                    Peserta: <span class="text-sky-600"><?php echo htmlspecialchars($sg->employee_name); ?></span>
                    <span class="text-slate-400 font-semibold">(@<?php echo htmlspecialchars($sg->username); ?>)</span>
                  </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                  <?php if ($is_admin && !empty($sg->classID)): ?>
                    <?php
                      $cardRoomParams = $roomExtraParams;
                      $cardRoomParams['classID'] = (string)$sg->classID;
                    ?>
                    <a href="<?php echo base_url('Screenshot/download_zip?' . http_build_query($cardRoomParams)); ?>"
                       class="h-10 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold inline-flex items-center gap-2 shadow-xs transition-all"
                       title="Unduh semua screenshot di Room <?php echo htmlspecialchars($sg->classNm, ENT_QUOTES, 'UTF-8'); ?> (dikelompokkan folder per peserta)">
                      <i class="fa fa-folder-open"></i> ZIP Room Ini
                    </a>
                  <?php endif; ?>
                  <a href="<?php echo base_url('Screenshot/download_zip?responseID=' . (int)$sg->responseID); ?>"
                     class="btn-ara-primary h-10 px-4 text-xs inline-flex items-center gap-2"
                     title="Unduh screenshot khusus sesi peserta ini saja">
                    <i class="fa fa-download"></i> Download ZIP Sesi Ini
                  </a>
                  <?php if ($is_admin): ?>
                    <a href="<?php echo base_url('Exam/Result?d=' . urlencode($sg->examID) . '&u=' . urlencode($sg->userID) . '&r=' . (int)$sg->responseID); ?>"
                       target="_blank"
                       class="btn-ara-secondary h-10 px-4 text-xs inline-flex items-center gap-2">
                      <i class="fa fa-external-link"></i> Buka Hasil Ujian
                    </a>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Grid 2 Kolom: Screenshot Awal (1/2) & Screenshot Pertengahan (2/2) -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php
                  $stagesToRender = array(
                    'awal'   => array('title' => 'Screenshot Awal (1/2)', 'subtitle' => 'Saat Pertama Masuk Ujian', 'item' => $sg->awal, 'badge' => 'bg-emerald-500'),
                    'tengah' => array('title' => 'Screenshot Pertengahan (2/2)', 'subtitle' => 'Saat Pertengahan Waktu Ujian', 'item' => $sg->tengah, 'badge' => 'bg-amber-500'),
                  );
                  foreach ($stagesToRender as $stKey => $stInfo):
                    $ssItem = $stInfo['item'];
                ?>
                  <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-xs flex flex-col">
                    <div class="px-4 py-3 bg-slate-900 text-white flex items-center justify-between gap-2">
                      <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full <?php echo $stInfo['badge']; ?>"></span>
                        <div>
                          <div class="text-xs font-extrabold"><?php echo htmlspecialchars($stInfo['title']); ?></div>
                          <div class="text-[10px] text-slate-400"><?php echo htmlspecialchars($stInfo['subtitle']); ?></div>
                        </div>
                      </div>
                      <?php if ($ssItem): ?>
                        <span class="text-[11px] font-bold text-sky-400">
                          <i class="fa fa-clock-o mr-1"></i><?php echo date('d M Y H:i:s', $ssItem->timestamp); ?>
                        </span>
                      <?php endif; ?>
                    </div>

                    <?php if ($ssItem): ?>
                      <div class="relative group cursor-pointer bg-slate-950 aspect-video overflow-hidden"
                           @click="openPhotoModal('<?php echo $ssItem->file_url; ?>', '<?php echo htmlspecialchars($stInfo['title'] . ' — ' . $sg->examTitle, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($sg->employee_name . ' (@' . $sg->username . ') • ' . date('d M Y H:i:s', $ssItem->timestamp), ENT_QUOTES); ?>')">
                        <img :src="isGalleryVisible(<?php echo $gIdx; ?>) ? '<?php echo htmlspecialchars($ssItem->file_url, ENT_QUOTES); ?>' : ''"
                             loading="lazy"
                             alt="<?php echo htmlspecialchars($stInfo['title']); ?>"
                             class="w-full h-full object-contain group-hover:scale-[1.02] transition-transform duration-200" />
                        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                          <span class="px-4 py-2 rounded-xl bg-white/95 text-slate-900 text-xs font-extrabold shadow-lg inline-flex items-center gap-2">
                            <i class="fa fa-search-plus text-sky-600"></i> Klik untuk Perbesar
                          </span>
                        </div>
                      </div>
                      <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-semibold truncate max-w-[220px]" title="<?php echo htmlspecialchars($ssItem->file_name); ?>">
                          <?php echo htmlspecialchars($ssItem->file_name); ?>
                        </span>
                        <div class="flex items-center gap-2">
                          <a href="<?php echo $ssItem->download_url; ?>" class="text-sky-600 hover:text-sky-700 font-extrabold inline-flex items-center gap-1">
                            <i class="fa fa-download"></i> Unduh PNG
                          </a>
                        </div>
                      </div>
                    <?php else: ?>
                      <div class="p-8 text-center text-slate-400 flex-1 flex flex-col items-center justify-center min-h-[200px] bg-slate-50">
                        <i class="fa fa-camera text-2xl mb-2 opacity-40"></i>
                        <div class="text-xs font-bold">Belum ada tangkapan layar pada tahap ini</div>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>

          <!-- Pagination Footer Bar untuk Galeri Sesi Ujian -->
          <div class="ara-pagination-bar">
            <div class="ara-pagination-info">
              <span>
                Menampilkan <strong class="text-slate-900" x-text="galleryStartItem"></strong> - <strong class="text-slate-900" x-text="galleryEndItem"></strong> dari <strong class="text-slate-900"><?php echo number_format($totalSessions); ?></strong> sesi ujian
              </span>
              <span class="ara-page-pill">
                <i class="fa fa-bookmark-o"></i>
                <span>Hal. <span x-text="galleryPage"></span> dari <span x-text="galleryTotalPages"></span></span>
              </span>
            </div>

            <div class="ara-page-nav">
              <button type="button"
                class="ara-page-btn"
                :disabled="galleryPage <= 1"
                @click="goToGalleryPage(galleryPage - 1)">
                &lsaquo; Sblm
              </button>

              <template x-for="(p, pIdx) in galleryPageItems" :key="'gpage-' + pIdx + '-' + p">
                <button type="button"
                  class="ara-page-btn"
                  :class="p === galleryPage ? 'is-active' : ''"
                  :disabled="p === '...'"
                  @click="p !== '...' && goToGalleryPage(p)"
                  x-text="p === '...' ? '…' : p">
                </button>
              </template>

              <button type="button"
                class="ara-page-btn"
                :disabled="galleryPage >= galleryTotalPages"
                @click="goToGalleryPage(galleryPage + 1)">
                Lanjut &rsaquo;
              </button>
            </div>
          </div>
        <?php else: ?>
          <div class="bg-zinc-100 rounded-[20px] p-10 text-center">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 mx-auto flex items-center justify-center text-2xl mb-3">
              <i class="fa fa-camera"></i>
            </div>
            <h3 class="text-base font-extrabold text-slate-800">Belum Ada Data Screenshot Ujian</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
              Screenshot akan tersimpan secara otomatis sebanyak 2 kali (di awal mulai ujian dan di pertengahan waktu ujian) saat sesi ujian berlangsung.
            </p>
          </div>
        <?php endif; ?>
      </div>

      <!-- VIEW 2: Rekap Per Assessment Room (Download ZIP Langsung Per Room, Folder Per Peserta) -->
      <div id="screenshotRoomCard" x-show="viewMode === 'rooms'" x-cloak class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 min-w-0 max-w-full">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
          <div>
            <h3 class="text-sky-500 text-base sm:text-lg font-extrabold flex items-center gap-2">
              <i class="fa fa-folder-open"></i> Rekap &amp; Download ZIP Screenshot Per Assessment Room
            </h3>
            <p class="text-xs text-slate-500 font-semibold mt-0.5">
              Setiap file ZIP per Room otomatis berisi folder terpisah untuk masing-masing peserta beserta file manifest <code>Rekap_Screenshot.csv</code>.
            </p>
          </div>
        </div>

        <div class="ara-dt-shell">
          <table id="screenshotRoomTable" class="screenshot-table">
            <thead>
              <tr>
                <th style="width:45px">No.</th>
                <th>Assessment Room</th>
                <th class="text-center">Jumlah Peserta</th>
                <th class="text-center">Jumlah Sesi</th>
                <th class="text-center">SS Awal (1/2)</th>
                <th class="text-center">SS Tengah (2/2)</th>
                <th class="text-center">Total File</th>
                <th>Terakhir Diambil</th>
                <th class="text-center">Aksi &amp; Unduh</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($room_groups)): ?>
                <?php $rIdx = 0; foreach ($room_groups as $rg): $rIdx++; ?>
                  <?php
                    $rgZipParams = $roomExtraParams;
                    if (!empty($rg->classID)) {
                      $rgZipParams['classID'] = (string)$rg->classID;
                    }
                    $rgZipUrl = base_url('Screenshot/download_zip' . (!empty($rgZipParams) ? ('?' . http_build_query($rgZipParams)) : ''));
                    $rgFilterUrl = base_url('Screenshot' . (!empty($rg->classID) ? ('?classID=' . urlencode((string)$rg->classID)) : ''));
                  ?>
                  <tr>
                    <td class="text-center"><?php echo $rIdx; ?></td>
                    <td>
                      <div class="font-extrabold text-slate-800"><?php echo htmlspecialchars($rg->classNm, ENT_QUOTES, 'UTF-8'); ?></div>
                      <?php if (!empty($rg->classID)): ?>
                        <div class="text-[11px] text-slate-400">Room ID: <?php echo htmlspecialchars((string)$rg->classID, ENT_QUOTES, 'UTF-8'); ?></div>
                      <?php endif; ?>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-700">
                        <i class="fa fa-users mr-1"></i> <?php echo (int)$rg->total_users; ?> peserta
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-indigo-100 text-indigo-700">
                        <?php echo (int)$rg->total_sessions; ?> sesi
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-700">
                        <?php echo (int)$rg->awal_count; ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">
                        <?php echo (int)$rg->tengah_count; ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-sky-600 text-white">
                        <?php echo (int)$rg->total_screenshots; ?> file
                      </span>
                    </td>
                    <td class="whitespace-nowrap">
                      <span class="text-xs text-slate-600 font-bold">
                        <?php echo !empty($rg->last_timestamp) ? date('d M Y H:i:s', (int)$rg->last_timestamp) : '-'; ?>
                      </span>
                    </td>
                    <td class="text-center whitespace-nowrap">
                      <div class="inline-flex items-center gap-1.5">
                        <a href="<?php echo $rgZipUrl; ?>"
                           class="btn-ara-primary h-9 px-3 text-xs inline-flex items-center gap-1.5"
                           title="Unduh semua screenshot di room ini dalam 1 ZIP dengan folder per user">
                          <i class="fa fa-file-archive-o"></i> Download ZIP Room (Per User)
                        </a>
                        <?php if (!empty($rg->classID)): ?>
                          <a href="<?php echo $rgFilterUrl; ?>"
                             class="btn-ara-secondary h-9 px-3 text-xs inline-flex items-center gap-1.5"
                             title="Tampilkan galeri khusus room ini">
                            <i class="fa fa-filter"></i> Lihat Galeri Room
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

      <!-- VIEW 3: Tabel Daftar Screenshot -->
      <div x-show="viewMode === 'table'" x-cloak class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 min-w-0 max-w-full">
        <div class="ara-dt-shell">
          <table id="screenshotTable" class="screenshot-table">
            <thead>
              <tr>
                <th style="width:45px">No.</th>
                <th>Waktu Pengambilan</th>
                <?php if ($is_admin): ?>
                  <th>Peserta (User)</th>
                <?php endif; ?>
                <th>Assessment Room &amp; Exam</th>
                <th>Tahap Screenshot</th>
                <th class="text-center">Pratinjau Gambar</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($screenshots)): ?>
                <?php $no = 0; foreach ($screenshots as $s): $no++; ?>
                  <tr>
                    <td class="text-center"><?php echo $no; ?></td>
                    <td class="whitespace-nowrap">
                      <div class="font-extrabold text-slate-800"><?php echo date('d M Y', $s->timestamp); ?></div>
                      <div class="text-xs text-sky-600 font-bold"><?php echo date('H:i:s', $s->timestamp); ?> WIB</div>
                    </td>
                    <?php if ($is_admin): ?>
                      <td>
                        <div class="font-extrabold text-slate-800"><?php echo htmlspecialchars($s->employee_name); ?></div>
                        <div class="text-[11px] text-slate-500">@<?php echo htmlspecialchars($s->username); ?></div>
                      </td>
                    <?php endif; ?>
                    <td>
                      <div class="font-bold text-slate-800"><?php echo htmlspecialchars($s->examTitle); ?></div>
                      <div class="text-[11px] text-slate-500">Room: <?php echo htmlspecialchars($s->classNm); ?> (Sesi #<?php echo (int)$s->responseID; ?>)</div>
                    </td>
                    <td>
                      <?php if ($s->stage === 'awal'): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200">
                          <i class="fa fa-play-circle"></i> Screenshot Awal (1/2)
                        </span>
                      <?php elseif ($s->stage === 'tengah'): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                          <i class="fa fa-clock-o"></i> Screenshot Pertengahan (2/2)
                        </span>
                      <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-700">
                          <i class="fa fa-camera"></i> <?php echo htmlspecialchars($s->stage_label); ?>
                        </span>
                      <?php endif; ?>
                    </td>
                    <td class="text-center">
                      <div class="relative group cursor-pointer inline-block"
                           @click="openPhotoModal('<?php echo $s->file_url; ?>', '<?php echo htmlspecialchars($s->stage_label . ' — ' . $s->examTitle, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($s->employee_name . ' • ' . date('d M Y H:i:s', $s->timestamp), ENT_QUOTES); ?>')">
                        <img src="<?php echo $s->file_url; ?>" class="w-20 h-12 rounded-lg object-cover border border-slate-300 shadow-xs group-hover:scale-105 group-hover:border-sky-500 transition-all" alt="Preview Screenshot" />
                      </div>
                    </td>
                    <td class="text-center whitespace-nowrap">
                      <div class="inline-flex items-center gap-1.5">
                        <button type="button"
                          @click="openPhotoModal('<?php echo $s->file_url; ?>', '<?php echo htmlspecialchars($s->stage_label . ' — ' . $s->examTitle, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($s->employee_name . ' • ' . date('d M Y H:i:s', $s->timestamp), ENT_QUOTES); ?>')"
                          class="btn-ara-primary h-9 px-3 text-xs inline-flex items-center gap-1 cursor-pointer">
                          <i class="fa fa-search-plus"></i> Lihat
                        </button>
                        <a href="<?php echo $s->download_url; ?>" class="btn-ara-secondary h-9 px-3 text-xs inline-flex items-center gap-1">
                          <i class="fa fa-download"></i> Unduh
                        </a>
                        <?php if ($is_admin): ?>
                          <a href="<?php echo base_url('Screenshot/delete?file=' . urlencode($s->file_name)); ?>"
                             onclick="return confirm('Hapus file screenshot ini?');"
                             class="h-9 px-2.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold inline-flex items-center"
                             title="Hapus Screenshot">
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

  <!-- Modal Lightbox Pratinjau Screenshot (Alpine.js) -->
  <div x-show="photoModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-3 sm:p-6" @keydown.escape.window="photoModalOpen = false">
    <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-xs" @click="photoModalOpen = false"></div>
    <div class="relative w-full max-w-5xl bg-slate-900 rounded-3xl shadow-2xl border border-slate-700/60 overflow-hidden z-10 flex flex-col max-h-[92vh]">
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
      <div class="p-4 sm:p-6 flex items-center justify-center overflow-auto bg-black/50 flex-1">
        <img :src="modalPhotoUrl" class="max-w-full max-h-[72vh] rounded-2xl object-contain shadow-2xl border border-slate-700/50" alt="Screenshot Ujian Penuh" />
      </div>
      <div class="px-5 py-3 bg-slate-800/90 border-t border-slate-700 flex items-center justify-between">
        <a :href="modalPhotoUrl ? (modalPhotoUrl + '&dl=1') : '#'" target="_blank" class="btn-ara-secondary h-9 px-3.5 text-xs inline-flex items-center gap-1.5 font-bold">
          <i class="fa fa-download"></i> Unduh Gambar PNG
        </a>
        <button type="button" @click="photoModalOpen = false" class="btn-ara-primary h-9 px-4 text-xs cursor-pointer">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <?php include "includes/footer3.php"; ?>

  <script>
    $(document).ready(function () {
      function updateScreenshotPageIndicator(api, wrapperSelector) {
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

      if ($('#screenshotRoomTable').length && $.fn.DataTable && !$.fn.DataTable.isDataTable('#screenshotRoomTable')) {
        $('#screenshotRoomTable').DataTable({
          dom: '<"ara-dt-toolbar"<"ara-dt-len"l><"ara-dt-search"f>><"ara-dt-table-scroll"t><"ara-dt-footer"ip>',
          pageLength: 10,
          lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
          order: [],
          drawCallback: function () {
            updateScreenshotPageIndicator(this.api(), '#screenshotRoomTable_wrapper');
          },
          language: {
            search: "",
            searchPlaceholder: "Cari nama Assessment Room...",
            lengthMenu: "Tampilkan _MENU_ room",
            zeroRecords: "Tidak ada Assessment Room ditemukan",
            emptyTable: "Belum ada data screenshot per room",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ room",
            infoEmpty: "Menampilkan 0 room",
            paginate: { previous: "‹ Sblm", next: "Lanjut ›" }
          }
        });
      }

      if ($('#screenshotTable').length && $.fn.DataTable && !$.fn.DataTable.isDataTable('#screenshotTable')) {
        $('#screenshotTable').DataTable({
          dom: '<"ara-dt-toolbar"<"ara-dt-len"l><"ara-dt-search"f>><"ara-dt-table-scroll"t><"ara-dt-footer"ip>',
          pageLength: 15,
          lengthMenu: [[10, 15, 25, 50, 100], [10, 15, 25, 50, 100]],
          order: [],
          drawCallback: function () {
            updateScreenshotPageIndicator(this.api(), '#screenshotTable_wrapper');
          },
          language: {
            search: "",
            searchPlaceholder: "Cari peserta / exam / tahap...",
            lengthMenu: "Tampilkan _MENU_ screenshot",
            zeroRecords: "Tidak ada data screenshot ditemukan",
            emptyTable: "Belum ada data screenshot ujian",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ screenshot",
            infoEmpty: "Menampilkan 0 screenshot",
            paginate: { previous: "‹ Sblm", next: "Lanjut ›" }
          }
        });
      }
    });
  </script>
</body>

</html>

