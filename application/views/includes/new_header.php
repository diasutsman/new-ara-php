<!-- Global Top Bar + Sidebar for new Tailwind pages -->
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />

<style>
  body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
  [x-cloak] { display:none!important; }

  .sidebar-link { transition:all .2s ease; }
  .sidebar-link:hover { color:#0ea5e9; }
  .sidebar-link.active {
    background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%);
    box-shadow:0 4px 4px rgba(0,0,0,.25);
    border-radius:15px;
    color:white;
  }
  .sidebar-link.active svg { color:white; }

  .global-search-wrap { position:relative; width:330px; }
  .global-search-wrap input {
    width:100%; height:38px; border:0; border-radius:13px;
    background:#f4f4f5; padding:0 42px 0 16px;
    font-size:12px; font-weight:700; color:#374151;
    outline:none; transition:all .2s ease;
  }
  .global-search-wrap input:focus {
    background:#fff;
    box-shadow:0 0 0 3px rgba(0,174,240,.16);
  }
  .global-search-icon {
    position:absolute; right:15px; top:11px; color:#64748b; z-index:2;
  }
  .global-search-dropdown {
    display:none; position:absolute; top:48px; left:0; width:430px;
    max-height:520px; overflow-y:auto;
    background:#fff; border:1px solid #e5e7eb; border-radius:18px;
    box-shadow:0 18px 45px rgba(15,23,42,.14);
    padding:12px; z-index:9999;
  }
  .global-search-title {
    color:#94a3b8; font-size:11px; font-weight:900;
    padding:10px 8px 8px; text-transform:uppercase;
  }
  .global-search-item {
    display:flex; align-items:center; gap:12px;
    padding:11px 10px; border-radius:14px;
    text-decoration:none!important; transition:all .16s ease;
  }
  .global-search-item:hover,
  .global-search-item.active {
    background:#f0f9ff;
    transform:translateX(2px);
  }
  .global-search-badge.organization{
    background:#4f46e5;
  }
  .global-search-item strong {
    display:block; color:#111827; font-size:12px; font-weight:900;
  }
  .global-search-item small {
    display:block; color:#64748b; font-size:11px; margin-top:2px;
  }
  .global-search-badge {
    width:36px; height:36px; border-radius:12px;
    display:inline-flex; align-items:center; justify-content:center;
    color:#fff; flex-shrink:0;
  }
  .global-search-badge.home { background:#0ea5e9; }
  .global-search-badge.user { background:#0ea5e9; }
  .global-search-badge.room { background:#10b981; }
  .global-search-badge.rule { background:#f59e0b; }
  .global-search-badge.timeline { background:#8b5cf6; }
  .global-search-badge.profile { background:#64748b; }
  .global-search-badge.master { background:#0891b2; }
  .global-search-badge.category { background:#8b5cf6; }
  .global-search-badge.question { background:#ef4444; }
  .global-search-badge.exam { background:#14b8a6; }
  .global-search-badge.assessor { background:#f97316; }
  .global-search-badge.result { background:#22c55e; }

  .global-search-empty {
    padding:22px 10px; text-align:center;
    color:#94a3b8; font-size:12px; font-weight:800;
  }

  .profile-link {
    display:flex; align-items:center; gap:12px;
    border-radius:18px; padding:8px 10px 8px 8px;
    text-decoration:none!important; transition:all .2s ease;
  }
  .profile-link:hover {
    background:#f0f9ff;
    transform:translateY(-1px);
  }
  .profile-link:active {
    transform:scale(.97);
    background:#e0f2fe;
  }
  .profile-link:hover .profile-name,
  .profile-link:hover .profile-hello {
    color:#0284c7!important;
  }
  .profile-link:hover .profile-avatar {
    box-shadow:0 0 0 4px rgba(14,165,233,.14);
  }
  .profile-avatar { transition:all .2s ease; }

  .global-search-dropdown::-webkit-scrollbar {
    width:8px;
  }
  .global-search-dropdown::-webkit-scrollbar-track {
    background:transparent;
  }
  .global-search-dropdown::-webkit-scrollbar-thumb {
    background:rgba(14,165,233,.45);
    border-radius:999px;
  }
  .global-search-badge.download{
    background:#0f766e;
  }

  .notif-item{
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding:12px 14px;
    border-bottom:1px solid #f1f5f9;
    cursor:pointer;
    transition:all .15s ease;
    text-decoration:none !important;
  }

  .notif-item:hover{
      background:#f8fafc;
  }

  .notif-item.unread{
      background:#f0f9ff;
  }

  .notif-icon{
      width:38px;
      height:38px;
      border-radius:12px;
      display:flex;
      align-items:center;
      justify-content:center;
      flex-shrink:0;
      font-size:14px;
  }

  .notif-title{
      font-size:12px;
      font-weight:700;
      color:#1e293b;
      line-height:1.35;
  }

  .notif-desc{
      font-size:11px;
      color:#64748b;
      margin-top:2px;
      line-height:1.4;
      word-break:break-word;
  }

  .notif-date{
      font-size:10px;
      color:#94a3b8;
      margin-top:4px;
  }

  #notificationList::-webkit-scrollbar {
    width: 6px;
  }
  #notificationList::-webkit-scrollbar-track {
    background: transparent;
  }
  #notificationList::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 9999px;
  }
  #notificationList::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }

  @media(max-width:768px) {
    .global-search-wrap { width:100%; }
    .global-search-dropdown { width:calc(100vw - 24px); left:0; right:auto; max-height:calc(100vh - 110px); }
  }
  html, body { max-width:100%; overflow-x:hidden; }
  main, main > div { min-width:0; max-width:100%; box-sizing:border-box; }
  @media (min-width: 1024px) {
    main.lg\:ml-\[250px\] { max-width:calc(100vw - 250px); }
  }
  @media (max-width: 1023px) {
    main { width:100%; max-width:100%; }
    .global-search-dropdown { position:fixed; top:72px; }
  }
  @media (max-width: 639px) {
    header { padding-left:12px !important; padding-right:12px !important; }
    header .profile-link { padding:4px !important; }
    header .profile-link .profile-name { max-width:100px; }
    main { padding-left:0 !important; padding-right:0 !important; }
    main > div, main .p-6, main .p-8 { padding-left:12px !important; padding-right:12px !important; }
    .dataTables_wrapper { max-width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; }
    input, select, textarea, button { max-width:100%; }
    .modal-dialog { width:calc(100% - 24px) !important; margin:12px auto !important; }
  }

  /* =======================================================================
     GLOBAL ARA RESPONSIVE TABLE HORIZONTAL SCROLL & FLOATING DROPDOWN SYSTEM
     IMPORTANT (DO NOT OVERWRITE - see .agents/skills/ara-responsive-tables/SKILL.md):
     Isolates horizontal scrolling to .ara-table-scroll-x / .ara-dt-table-scroll
     so wide tables NEVER spill outside their card/viewport while DataTables
     search toolbars and pagination footers stay pinned full-width.
     ======================================================================= */
  html body .dataTables_wrapper {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
  }

  html body .ara-table-scroll-x,
  html body .ara-dt-table-scroll,
  html body .table-responsive,
  html body .table-responsive-wrap {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    overflow-x: auto !important;
    overflow-y: visible;
    -webkit-overflow-scrolling: touch !important;
    box-sizing: border-box !important;
    padding-bottom: 4px;
  }

  html body .ara-table-scroll-x::-webkit-scrollbar,
  html body .ara-dt-table-scroll::-webkit-scrollbar,
  html body .table-responsive::-webkit-scrollbar,
  html body .table-responsive-wrap::-webkit-scrollbar {
    height: 8px;
  }

  html body .ara-table-scroll-x::-webkit-scrollbar-track,
  html body .ara-dt-table-scroll::-webkit-scrollbar-track,
  html body .table-responsive::-webkit-scrollbar-track,
  html body .table-responsive-wrap::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 9999px;
  }

  html body .ara-table-scroll-x::-webkit-scrollbar-thumb,
  html body .ara-dt-table-scroll::-webkit-scrollbar-thumb,
  html body .table-responsive::-webkit-scrollbar-thumb,
  html body .table-responsive-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);
    border-radius: 9999px;
  }

  html body .ara-table-scroll-x::-webkit-scrollbar-thumb:hover,
  html body .ara-dt-table-scroll::-webkit-scrollbar-thumb:hover,
  html body .table-responsive::-webkit-scrollbar-thumb:hover,
  html body .table-responsive-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(90deg, #0ea5e9 0%, #0284c7 100%);
  }

  /* Ensure Bootstrap DataTables grid wrappers never force horizontal overflow */
  html body div.dataTables_wrapper div.row {
    margin-left: 0 !important;
    margin-right: 0 !important;
    max-width: 100% !important;
  }
  html body div.dataTables_wrapper div.row > [class*="col-"] {
    padding-left: 0 !important;
    padding-right: 0 !important;
    min-width: 0 !important;
    max-width: 100% !important;
  }

  /* Floating row action menu portal (escapes overflow-x: auto cleanly) */
  html body .ara-floating-dropdown-menu {
    position: fixed !important;
    z-index: 999999 !important;
    margin: 0 !important;
    right: auto !important;
    bottom: auto !important;
    max-height: calc(100vh - 24px) !important;
    overflow-y: auto !important;
  }

  /* =======================================================================
     GLOBAL ARA DATATABLES PAGINATION & FOOTER DESIGN SYSTEM
     Applies consistently to all DataTables (Bootstrap UL/LI & Standard DOM)
     ======================================================================= */
  html body .ara-dt-footer {
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 16px !important;
    padding: 12px 18px !important;
    margin-top: 14px !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05) !important;
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
    width: 100% !important;
    box-sizing: border-box !important;
    position: sticky !important;
    left: 0 !important;
    clear: both !important;
  }

  html body .ara-dt-footer::before,
  html body .ara-dt-footer::after {
    display: none !important;
    content: none !important;
  }

  html body .ara-dt-footer > [class*="col-"] {
    width: auto !important;
    padding: 0 !important;
    margin: 0 !important;
    float: none !important;
    flex: 0 1 auto !important;
  }

  html body div.dataTables_wrapper div.dataTables_info {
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

  html body .ara-page-pill {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 4px 11px !important;
    border-radius: 9999px !important;
    background: #e0f2fe !important;
    color: #0369a1 !important;
    border: 1px solid #7dd3fc !important;
    font-size: 11.5px !important;
    font-weight: 800 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
  }

  html body div.dataTables_wrapper div.dataTables_paginate {
    float: none !important;
    margin: 0 !important;
    padding: 0 !important;
    text-align: right !important;
    white-space: normal !important;
    display: inline-flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 6px !important;
  }

  html body div.dataTables_wrapper div.dataTables_paginate > span {
    display: inline-flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: 6px !important;
  }

  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 6px !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button {
    display: inline-flex !important;
    padding: 0 !important;
    margin: 0 !important;
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
  }

  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button > a,
  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button > span,
  html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button {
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

  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button:not(.active):not(.disabled) > a:hover,
  html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button:not(.current):not(.disabled):hover {
    background: linear-gradient(90deg, #e0f2fe 0%, #bae6fd 100%) !important;
    color: #0369a1 !important;
    border-color: #38bdf8 !important;
    box-shadow: 0 4px 10px rgba(2, 132, 199, 0.18) !important;
    transform: translateY(-1px);
  }

  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button.active > a,
  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button.active > span,
  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button.active > a:hover,
  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button.active > a:focus,
  html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button.current,
  html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button.current:hover,
  html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button.current:focus {
    background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%) !important;
    color: #ffffff !important;
    border: 1.5px solid #0284c7 !important;
    box-shadow: 0 4px 14px rgba(1, 167, 230, 0.45), 0 0 0 3px rgba(14, 165, 233, 0.22) !important;
    font-weight: 800 !important;
    transform: translateY(-1px);
    outline: none !important;
    cursor: default !important;
  }

  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button.disabled > a,
  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button.disabled > span,
  html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button.disabled > a:hover,
  html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button.disabled,
  html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button.disabled:hover,
  html body div.dataTables_wrapper div.dataTables_paginate span.ellipsis {
    background: #f8fafc !important;
    color: #94a3b8 !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 11px !important;
    box-shadow: none !important;
    opacity: 0.65 !important;
    cursor: not-allowed !important;
    transform: none !important;
  }

  html body div.dataTables_wrapper div.dataTables_paginate span.ellipsis {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 34px !important;
    height: 38px !important;
    padding: 0 8px !important;
    font-size: 12.5px !important;
    font-weight: 800 !important;
  }

  @media (max-width: 640px) {
    html body .ara-dt-footer {
      flex-direction: column !important;
      align-items: center !important;
      text-align: center !important;
      padding: 12px !important;
    }
    html body div.dataTables_wrapper div.dataTables_info {
      justify-content: center !important;
      width: 100% !important;
    }
    html body div.dataTables_wrapper div.dataTables_paginate,
    html body div.dataTables_wrapper div.dataTables_paginate ul.pagination {
      width: 100% !important;
      justify-content: center !important;
    }
    html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button > a,
    html body div.dataTables_wrapper div.dataTables_paginate ul.pagination > li.paginate_button > span,
    html body div.dataTables_wrapper div.dataTables_paginate a.paginate_button {
      min-width: 38px !important;
      height: 40px !important;
    }
  }
</style>

<header class="fixed top-0 left-0 right-0 z-50 bg-white h-[72px] sm:h-[80px] flex items-center px-3 sm:px-6 lg:px-12 border-b border-gray-100">
  <div class="flex items-center justify-between w-full gap-2">
    <div class="flex items-center">
      <a href="<?php echo base_url(); ?>home" class="flex-shrink-0 hidden lg:block">
        <img src="<?php echo base_url(); ?>dist/img/logo.png" alt="ARA Indonesia" class="h-8 w-auto">
      </a>

      <div class="flex items-center gap-2 sm:gap-4 lg:ml-12">
        <button @click="sidebarOpen = !sidebarOpen" type="button" class="p-2 rounded-lg hover:bg-gray-100 transition-all active:scale-95 text-stone-500" title="Toggle Menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <div class="global-search-wrap hidden lg:block">
          <input type="text" id="globalSearch" autocomplete="off" placeholder="Search...">
          <svg class="w-4 h-4 global-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>

          <div id="globalSearchDropdown" class="global-search-dropdown">
            <div id="globalSearchList">

              <div class="global-search-title">Main Menu</div>

              <a href="<?php echo base_url(); ?>home" class="global-search-item">
                <span class="global-search-badge home"><i class="fa fa-home"></i></span>
                <div>
                  <strong>Dashboard</strong>
                  <small>Halaman utama sistem</small>
                </div>
              </a>

              <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
              <a href="<?php echo base_url(); ?>classroom" class="global-search-item">
                <span class="global-search-badge room"><i class="fa fa-bar-chart"></i></span>
                <div>
                  <strong>Assessment Room</strong>
                  <small>Kelola ruang dan jadwal assessment</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>Timeline" class="global-search-item">
                <span class="global-search-badge timeline" style="margin-bottom: 0px"><i class="fa fa-line-chart"></i></span>
                <div>
                  <strong>Assessment Timeline</strong>
                  <small>Lihat progress assessment room</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>Report_download" class="global-search-item">
                  <span class="global-search-badge download">
                      <i class="fa fa-download"></i>
                  </span>
                  <div>
                      <strong>Download Data</strong>
                      <small>Unduh laporan dan data assessment</small>
                  </div>
              </a>

              <a href="<?php echo base_url(); ?>Rule" class="global-search-item">
                <span class="global-search-badge rule"><i class="fa fa-map"></i></span>
                <div>
                  <strong>Rule Engine</strong>
                  <small>Atur rule dan formula assessment</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>Contract" class="global-search-item">
                  <span class="global-search-badge organization">
                      <i class="fa fa-building"></i>
                  </span>
                  <div>
                      <strong>Organisasi</strong>
                      <small>Kelola organisasi dan struktur peserta</small>
                  </div>
              </a>

              <div class="global-search-title">Master Data</div>

              <a href="<?php echo base_url(); ?>question_type" class="global-search-item">
                <span class="global-search-badge master"><i class="fa fa-list"></i></span>
                <div>
                  <strong>Jenis Pertanyaan</strong>
                  <small>Master tipe pertanyaan assessment</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>duration_type" class="global-search-item">
                <span class="global-search-badge exam"><i class="fa fa-clock-o"></i></span>
                <div>
                  <strong>Jenis Durasi</strong>
                  <small>Master durasi pengerjaan assessment</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>dictionary/dictionary_category" class="global-search-item">
                <span class="global-search-badge category"><i class="fa fa-folder-open"></i></span>
                <div>
                  <strong>Kategori Kamus</strong>
                  <small>Master kategori kamus</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>dictionary" class="global-search-item">
                <span class="global-search-badge master"><i class="fa fa-book"></i></span>
                <div>
                  <strong>Kamus</strong>
                  <small>Master kamus assessment</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>lsq" class="global-search-item">
                <span class="global-search-badge question"><i class="fa fa-bookmark"></i></span>
                <div>
                  <strong>Kamus LSQ</strong>
                  <small>Master kamus LSQ</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>mbti" class="global-search-item">
                <span class="global-search-badge question"><i class="fa fa-bookmark"></i></span>
                <div>
                  <strong>Kamus MBTI</strong>
                  <small>Master kamus MBTI</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>tls" class="global-search-item">
                <span class="global-search-badge question"><i class="fa fa-bookmark"></i></span>
                <div>
                  <strong>Kamus TLS</strong>
                  <small>Master kamus TLS</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>tkd" class="global-search-item">
                <span class="global-search-badge question"><i class="fa fa-bookmark"></i></span>
                <div>
                  <strong>Kamus TKD</strong>
                  <small>Master kamus TKD</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>spm" class="global-search-item">
                <span class="global-search-badge question"><i class="fa fa-bookmark"></i></span>
                <div>
                  <strong>Kamus SPM</strong>
                  <small>Master kamus SPM</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>epps" class="global-search-item">
                <span class="global-search-badge question"><i class="fa fa-bookmark"></i></span>
                <div>
                  <strong>Kamus EPPS</strong>
                  <small>Master kamus EPPS</small>
                </div>
              </a>

              <div class="global-search-title">User Management</div>

              <a href="<?php echo base_url(); ?>user" class="global-search-item">
                <span class="global-search-badge user"><i class="fa fa-user"></i></span>
                <div>
                  <strong>User Account</strong>
                  <small>Peserta dan assessor</small>
                </div>
              </a>

              <div class="global-search-title">Report</div>

              <a href="<?php echo base_url(); ?>Result" class="global-search-item">
                <span class="global-search-badge result"><i class="fa fa-pie-chart"></i></span>
                <div>
                  <strong>Assessment Result</strong>
                  <small>Hasil assessment peserta</small>
                </div>
              </a>
              <?php endif; ?>

              <a href="<?php echo base_url(); ?>Violation" class="global-search-item">
                <span class="global-search-badge question"><i class="fa fa-exclamation-triangle"></i></span>
                <div>
                  <strong>Log Pelanggaran</strong>
                  <small>Riwayat pelanggaran kamera & ujian peserta</small>
                </div>
              </a>

              <a href="<?php echo base_url(); ?>home/profile" class="global-search-item">
                <span class="global-search-badge profile"><i class="fa fa-id-card"></i></span>
                <div>
                  <strong>Profile</strong>
                  <small>Ubah profil dan password</small>
                </div>
              </a>

            </div>

            <div id="globalSearchEmpty" class="global-search-empty" style="display:none;">
              <i class="fa fa-search"></i>
              <span>Data tidak ditemukan</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="flex items-center gap-2 sm:gap-4">
      <!-- Notification Backdrop (Mobile) -->
      <div id="notificationBackdrop" class="hidden fixed inset-0 bg-slate-900/30 backdrop-blur-xs z-[99990] sm:hidden"></div>

      <div class="relative" id="notificationContainer">

        <button id="btnNotification"
          class="relative w-8 h-8 sm:w-9 sm:h-9 bg-[#D9D9D9] rounded-full flex items-center justify-center hover:bg-sky-100 hover:text-sky-600 transition-all cursor-pointer"
          title="Notifikasi">

          <i class="fa fa-bell text-white text-sm"></i>

          <span id="notifBadge"
            style="display:none"
            class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold rounded-full px-1.5 min-w-[18px] text-center shadow-sm">
          </span>
        </button>

        <!-- Notification Dropdown -->
        <div id="notificationDropdown"
          class="hidden fixed sm:absolute left-3 right-3 sm:left-auto sm:right-0 top-[74px] sm:top-full sm:mt-2.5 w-auto sm:w-[380px] md:w-[410px] bg-white rounded-2xl shadow-2xl border border-gray-100 z-[99999] overflow-hidden flex flex-col">

          <!-- Dropdown Header -->
          <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between bg-white flex-shrink-0">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-xl bg-sky-50 flex items-center justify-center text-sky-500 flex-shrink-0">
                <i class="fa fa-bell text-sm"></i>
              </div>
              <div class="flex items-center gap-1.5">
                <span class="text-sm font-bold text-gray-800">Notifikasi</span>
                <span id="notifUnreadBadge" class="hidden text-[10px] font-bold bg-sky-100 text-sky-600 px-1.5 py-0.5 rounded-full"></span>
              </div>
            </div>

            <div class="flex items-center gap-2">
              <button id="btnMarkAll" type="button"
                class="text-xs font-semibold text-sky-600 hover:text-sky-700 hover:underline px-2 py-1 rounded transition">
                Tandai dibaca
              </button>
              <button id="btnCloseNotif" type="button" class="sm:hidden p-1 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition" title="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Notification Items List -->
          <div id="notificationList"
            class="overflow-y-auto max-h-[calc(100vh-160px)] sm:max-h-[380px] divide-y divide-gray-50">
          </div>

          <!-- Dropdown Footer -->
          <div id="notifFooter" class="px-4 py-2 bg-slate-50/80 border-t border-gray-100 text-center text-[11px] text-gray-400 font-medium flex-shrink-0">
            ARA Online Assessment
          </div>

        </div>

      </div>

      <div class="flex items-center gap-2 sm:gap-4">

        <!-- Profile Link -->
        <a href="<?php echo base_url() ?>home/profile" class="profile-link flex items-center gap-2 sm:gap-3 p-1 sm:p-2">
            <div class="profile-avatar w-9 h-9 sm:w-11 sm:h-11 md:w-12 md:h-12 rounded-full overflow-hidden bg-zinc-300 flex-shrink-0">
                <?php if ($this->session->userdata("photo")): ?>
                    <img src="<?php echo base_url(); ?>uploads/<?php echo $this->session->userdata("photo"); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full bg-zinc-300 flex items-center justify-center text-white text-sm sm:text-lg font-bold">
                        <?php echo strtoupper(substr($this->session->userdata("name"), 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="hidden sm:block text-left">
                <div class="profile-hello text-zinc-500 text-[11px] leading-tight">Hello,</div>
                <div class="profile-name text-zinc-700 text-xs sm:text-sm font-semibold max-w-[110px] md:max-w-[180px] truncate leading-tight">
                    <?php echo $this->session->userdata("name"); ?>
                </div>
            </div>
        </a>

        <!-- Logout -->
        <a href="<?php echo base_url(); ?>home/logout"
           class="flex items-center gap-1.5 text-red-500 hover:text-red-600 p-1.5 sm:px-2.5 sm:py-1.5 rounded-lg hover:bg-red-50 transition" title="Logout">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
            </svg>
            <span class="text-xs sm:text-sm font-medium hidden md:inline">Logout</span>
        </a>

      </div>

    </div>
  </div>
</header>

<script>
if (window.jQuery) $(function () {
  var $input = $('#globalSearch');
  var $dropdown = $('#globalSearchDropdown');
  var $items = $('.global-search-item');
  var $empty = $('#globalSearchEmpty');

  $input.on('focus keyup', function () {
    var keyword = $.trim($(this).val()).toLowerCase();
    var found = 0;

    $items.removeClass('active');

    $items.each(function () {
      var text = $(this).text().toLowerCase();

      if (keyword === '' || text.indexOf(keyword) >= 0) {
        $(this).show();
        found++;
      } else {
        $(this).hide();
      }
    });

    $empty.toggle(found === 0);
    $dropdown.show();
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.global-search-wrap').length) {
      $dropdown.hide();
    }
  });

  $input.on('keydown', function (e) {
    var $visible = $('.global-search-item:visible');
    var $active = $('.global-search-item.active');

    if (e.keyCode === 40) {
      e.preventDefault();
      var idx = $visible.index($active);
      $active.removeClass('active');
      $visible.eq(idx + 1 >= $visible.length ? 0 : idx + 1).addClass('active');
    }

    if (e.keyCode === 38) {
      e.preventDefault();
      var idx = $visible.index($active);
      $active.removeClass('active');
      $visible.eq(idx <= 0 ? $visible.length - 1 : idx - 1).addClass('active');
    }

    if (e.keyCode === 13) {
      var href = $('.global-search-item.active:visible').attr('href');

      if (!href && $visible.length > 0) {
        href = $visible.eq(0).attr('href');
      }

      if (href) {
        window.location.href = href;
      }
    }
  });
});

// Global DataTables Pagination, Horizontal Scroll & Floating Dropdown Enhancer (applies to all table pages)
(function () {
  if (!window.jQuery) return;
  var $ = window.jQuery;

  // IMPORTANT (DO NOT OVERWRITE - see .agents/skills/ara-responsive-tables/SKILL.md):
  // Wraps only the <table> inside .ara-table-scroll-x so wide tables scroll horizontally
  // inside their card without pushing top filter controls or bottom pagination off-screen.
  function ensureAraTableScrollContainer($table) {
    if (!$table || !$table.length) return;
    if (
      $table.closest('.ara-table-scroll-x, .ara-dt-table-scroll, .dataTables_scroll, .dataTables_scrollBody, .table-responsive, .table-responsive-wrap').length
    ) {
      return;
    }
    var $parent = $table.parent();
    if ($parent.length && ($parent.hasClass('overflow-x-auto') || $parent.css('overflow-x') === 'auto')) {
      $parent.addClass('ara-table-scroll-x');
      return;
    }
    $table.wrap('<div class="ara-table-scroll-x"></div>');
  }

  function wrapStandaloneTables(root) {
    var $root = root ? $(root) : $('main, .modal-body');
    $root.find('table').each(function () {
      var $t = $(this);
      if (
        $t.hasClass('question-page') ||
        $t.hasClass('nav-question-table') ||
        $t.hasClass('no-border') ||
        $t.closest('.question-page, .ara-table-scroll-x, .ara-dt-table-scroll, .dataTables_wrapper, .table-responsive, .table-responsive-wrap').length
      ) {
        return;
      }
      var $p = $t.parent();
      if ($p.hasClass('overflow-x-auto')) {
        $p.addClass('ara-table-scroll-x');
        return;
      }
      $t.wrap('<div class="ara-table-scroll-x"></div>');
    });
  }

  function enhanceAraDataTablePagination(settings) {
    if (!settings || !settings.nTableWrapper || !$.fn.dataTable) return;
    var $wrapper = $(settings.nTableWrapper);
    if (!$wrapper.length) return;

    if (settings.nTable) {
      ensureAraTableScrollContainer($(settings.nTable));
    }

    var tableId = settings.sTableId || '';
    var $info = tableId ? $wrapper.find('#' + tableId + '_info') : $();
    if (!$info.length) {
      $info = $wrapper.find('div.dataTables_info').last();
    }
    var $paginate = tableId ? $wrapper.find('#' + tableId + '_paginate') : $();
    if (!$paginate.length) {
      $paginate = $wrapper.find('div.dataTables_paginate').last();
    }

    if ($paginate.length && !$paginate.closest('.ara-dt-footer').length) {
      if ($info.length && $info.parent()[0] === $paginate.parent()[0] && $paginate.parent()[0] === $wrapper[0]) {
        $info.add($paginate).wrapAll('<div class="ara-dt-footer"></div>');
      } else if ($info.length) {
        var $anc = $paginate.parent();
        while ($anc.length && $anc[0] !== $wrapper[0] && !$anc.has($info).length) {
          $anc = $anc.parent();
        }
        if ($anc.length && $anc[0] !== $wrapper[0]) {
          $anc.addClass('ara-dt-footer');
        } else {
          $paginate.parent().addClass('ara-dt-footer');
        }
      } else {
        if ($paginate.parent()[0] === $wrapper[0]) {
          $paginate.wrap('<div class="ara-dt-footer"></div>');
        } else {
          $paginate.parent().addClass('ara-dt-footer');
        }
      }
    }

    $paginate.find('li.previous > a, a.paginate_button.previous').each(function () {
      var txt = $.trim($(this).text());
      if (txt === 'Previous' || txt === '‹' || txt === '<' || txt === 'Prev') {
        $(this).html('&lsaquo; Sblm');
      }
    });
    $paginate.find('li.next > a, a.paginate_button.next').each(function () {
      var txt = $.trim($(this).text());
      if (txt === 'Next' || txt === '›' || txt === '>') {
        $(this).html('Lanjut &rsaquo;');
      }
    });

    if ($info.length) {
      try {
        var api = new $.fn.dataTable.Api(settings);
        var pageInfo = api.page.info();
        if (pageInfo && typeof pageInfo.pages === 'number') {
          var totalPages = Math.max(1, pageInfo.pages || 1);
          var curPage = (pageInfo.recordsDisplay > 0) ? (pageInfo.page + 1) : 1;
          $info.find('.ara-page-pill').remove();
          $info.append(' <span class="ara-page-pill"><i class="fa fa-bookmark-o"></i> Hal. ' + curPage + ' dari ' + totalPages + '</span>');
        }
      } catch (err) {}
    }
  }

  // Position any Bootstrap or custom row dropdown inside scrollable tables using fixed viewport coordinates
  window.araPositionFloatingMenu = function (triggerEl, menuEl) {
    if (!triggerEl || !menuEl) return;
    var $menu = $(menuEl);
    $menu.addClass('ara-floating-dropdown-menu');

    var wasHidden = !$menu.is(':visible');
    if (wasHidden) {
      $menu.css({ display: 'block', visibility: 'hidden', top: '0px', left: '0px' });
    }
    var menuWidth = $menu.outerWidth() || 195;
    var menuHeight = $menu.outerHeight() || 180;
    if (wasHidden) {
      $menu.css({ display: '', visibility: '' });
    }

    var rect = triggerEl.getBoundingClientRect();
    var vw = window.innerWidth || document.documentElement.clientWidth;
    var vh = window.innerHeight || document.documentElement.clientHeight;
    var margin = 10;
    var gap = 6;

    var left = rect.right - menuWidth;
    if (left < margin) left = margin;
    if (left + menuWidth > vw - margin) left = vw - menuWidth - margin;

    var spaceBelow = vh - rect.bottom - gap - margin;
    var spaceAbove = rect.top - gap - margin;
    var top = (spaceBelow >= menuHeight || spaceBelow >= spaceAbove)
      ? (rect.bottom + gap)
      : Math.max(margin, rect.top - menuHeight - gap);

    $menu.css({
      top: Math.round(top) + 'px',
      left: Math.round(left) + 'px'
    });
  };

  $(document).on('shown.bs.dropdown', 'table .dropdown, table .btn-group', function () {
    var $group = $(this);
    var btn = $group.find('[data-toggle="dropdown"], .dropdown-toggle').first()[0];
    var menu = $group.find('.dropdown-menu').first()[0];
    if (btn && menu) {
      window.araPositionFloatingMenu(btn, menu);
    }
  });

  $(window).on('resize.araTableDropdown', function () {
    $('table .dropdown.open, table .btn-group.open').removeClass('open');
  });

  $(document).on('scroll.araTableDropdown', '.ara-table-scroll-x, .ara-dt-table-scroll, .table-responsive, .table-responsive-wrap', function () {
    $('table .dropdown.open, table .btn-group.open').removeClass('open');
    window.dispatchEvent(new CustomEvent('ara-table-scroll'));
  });

  $(document).on('init.dt draw.dt', function (e, settings) {
    enhanceAraDataTablePagination(settings);
  });

  $(function () {
    wrapStandaloneTables();
    if ($.fn.dataTable && typeof $.fn.dataTable.tables === 'function') {
      var existingTables = $.fn.dataTable.tables(false);
      for (var i = 0; i < existingTables.length; i++) {
        try {
          var dtApi = $(existingTables[i]).DataTable();
          if (dtApi && dtApi.settings && dtApi.settings()[0]) {
            enhanceAraDataTablePagination(dtApi.settings()[0]);
          }
        } catch (err) {}
      }
    }
  });
})();
</script>
