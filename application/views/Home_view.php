<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Dashboard</title>
  <?php include "includes/include_js_css.php"; ?>
  <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables/jquery.dataTables.min.css"> -->
  <style>
    .scrollbar-hide::-webkit-scrollbar {
      display: none;
    }

    .scrollbar-hide {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    /* DataTables overrides */
    .dataTables_wrapper {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    @media (max-width: 768px) {
      .dataTables_wrapper .dataTables_filter {
        text-align: left !important;
        margin-top: 6px !important;
      }
      .dataTables_wrapper .dataTables_filter input {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
      }
      .dataTables_wrapper .dataTables_paginate {
        display: flex !important;
        justify-content: center !important;
        flex-wrap: wrap !important;
        gap: 4px !important;
      }
    }

    table.assessment-table {
      border-collapse: separate !important;
      border-spacing: 0 8px !important;
      width: 100% !important;
      min-width: 620px;
    }

    table.assessment-table thead th {
      background: transparent !important;
      border: none !important;
      border-bottom: none !important;
      padding: 8px 16px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
    }

    table.assessment-table thead th.sorting::after,
    table.assessment-table thead th.sorting_asc::after,
    table.assessment-table thead th.sorting_desc::after {
      opacity: 0.35 !important;
    }

    table.assessment-table thead th.sorting_asc::after {
      content: '▲' !important;
      opacity: 0.6 !important;
    }

    table.assessment-table thead th.sorting_desc::after {
      content: '▼' !important;
      opacity: 0.6 !important;
    }

    table.assessment-table tbody tr {
      background: white !important;
    }

    table.assessment-table tbody tr.odd {
      background: white !important;
    }

    table.assessment-table tbody tr.even {
      background: white !important;
    }

    table.assessment-table tbody tr:hover {
      background: #f0f9ff !important;
    }

    table.assessment-table tbody td {
      border: none !important;
      padding: 14px 16px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
      vertical-align: middle !important;
    }

    table.assessment-table tbody tr td:first-child {
      border-top-left-radius: 16px !important;
      border-bottom-left-radius: 16px !important;
    }

    table.assessment-table tbody tr td:last-child {
      border-top-right-radius: 16px !important;
      border-bottom-right-radius: 16px !important;
    }

    table.assessment-table.no-footer {
      border-bottom: none !important;
    }

    .dataTables_wrapper .dataTables_filter {
      float: none;
      text-align: right;
      margin-bottom: 12px;
    }

    .dataTables_wrapper .dataTables_filter label {
      font-size: 0;
    }

    .dataTables_wrapper .dataTables_filter input {
      background: #f4f4f5;
      border: 1px solid #e4e4e7;
      border-radius: 12px;
      padding: 8px 16px;
      font-size: 12px;
      outline: none;
      width: 220px;
      margin-left: 0;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #0ea5e9;
    }

    .dataTables_wrapper .dataTables_info {
      font-size: 12px;
      color: #737373;
      padding-top: 12px;
    }

    .dataTables_wrapper .dataTables_paginate {
      padding-top: 8px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border: none !important;
      background: transparent !important;
      color: #737373 !important;
      border-radius: 8px !important;
      padding: 4px 10px !important;
      margin: 0 2px !important;
      font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: #0ea5e9 !important;
      color: white !important;
      border: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
      background: #0284c7 !important;
      color: white !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #f4f4f5 !important;
      color: #0ea5e9 !important;
      border: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
      color: #d4d4d8 !important;
    }

    .dataTables_wrapper .dataTables_length {
      font-size: 12px;
      color: #737373;
    }

    .dataTables_wrapper .dataTables_length select {
      border: 1px solid #e4e4e7;
      border-radius: 8px;
      padding: 4px 8px;
      font-size: 12px;
      outline: none;
    }

    /* Mobile-only elements hidden on desktop */
    .mobile-only {
      display: none !important;
    }

    @media (max-width: 768px) {
      .mobile-only {
        display: inline-flex !important;
      }

      table.assessment-table {
        min-width: 0 !important;
        width: 100% !important;
        display: block !important;
        border: 0 !important;
      }

      table.assessment-table thead {
        display: none !important;
      }

      table.assessment-table tbody {
        display: block !important;
        width: 100% !important;
      }

      table.assessment-table tbody tr.assessment-row {
        display: block !important;
        width: 100% !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05) !important;
        margin-bottom: 12px !important;
        overflow: hidden !important;
        transition: all 0.22s ease !important;
        box-sizing: border-box !important;
      }

      table.assessment-table tbody tr.assessment-row.is-expanded {
        border-color: #38bdf8 !important;
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.12) !important;
      }

      /* On mobile, collapse all td by default */
      table.assessment-table tbody tr.assessment-row td {
        display: none !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
      }

      /* Card Header (col-name) */
      table.assessment-table tbody tr.assessment-row td.col-name {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        white-space: normal !important;
        padding: 14px 16px !important;
        background: #ffffff !important;
        border: 0 !important;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
      }

      table.assessment-table tbody tr.assessment-row td.col-name:active {
        background: #f8fafc !important;
      }

      .mobile-row-head {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 10px;
        width: 100% !important;
      }

      .mobile-num-badge {
        background: #e0f2fe;
        color: #0284c7;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 8px;
        border-radius: 8px;
        flex-shrink: 0;
      }

      .mobile-row-head .class-name {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.4;
        flex: 1 1 auto;
        min-width: 0;
        word-break: break-word;
        white-space: normal !important;
      }

      .mobile-toggle-btn {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #f0f9ff;
        color: #0284c7;
        border: 1px solid #bae6fd;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        pointer-events: none; /* Passes click to parent td.col-name to avoid double-toggle */
        transition: transform 0.25s ease, background-color 0.2s ease, color 0.2s ease;
      }

      table.assessment-table tbody tr.assessment-row.is-expanded .mobile-toggle-btn {
        transform: rotate(180deg);
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
      }

      table.assessment-table tbody tr td.dataTables_empty {
        display: block !important;
        text-align: center !important;
        padding: 24px 14px !important;
        background: #ffffff !important;
        border-radius: 16px !important;
        border: 1px dashed #cbd5e1 !important;
        color: #94a3b8 !important;
      }

      /* Expanded details */
      table.assessment-table tbody tr.assessment-row.is-expanded td.col-desc,
      table.assessment-table tbody tr.assessment-row.is-expanded td.col-date,
      table.assessment-table tbody tr.assessment-row.is-expanded td.col-masuk,
      table.assessment-table tbody tr.assessment-row.is-expanded td.col-selesai {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 16px !important;
        background: #f8fafc !important;
        border: 0 !important;
        border-top: 1px dashed #e2e8f0 !important;
        white-space: normal !important;
        font-size: 13px !important;
      }

      table.assessment-table tbody tr.assessment-row.is-expanded td p {
        margin: 0 !important;
      }

      .mobile-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
      }

      table.assessment-table tbody tr.assessment-row.is-expanded td.col-action {
        display: block !important;
        padding: 12px 16px !important;
        background: #ffffff !important;
        border: 0 !important;
        border-top: 1px solid #e2e8f0 !important;
      }

      table.assessment-table tbody tr.assessment-row.is-expanded td.col-action .btn-dashboard-mobile {
        width: 100% !important;
        min-height: 44px !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px;
        border-radius: 12px !important;
        color: #ffffff !important;
        background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%) !important;
        box-shadow: 0 4px 12px rgba(1, 167, 230, 0.25) !important;
      }
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: (localStorage.getItem('ara_sidebar_open') !== null ? (localStorage.getItem('ara_sidebar_open') === 'true') : (window.innerWidth >= 1024)) }" x-init="$watch('sidebarOpen', val => localStorage.setItem('ara_sidebar_open', val))">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'dashboard'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="flex flex-col lg:flex-row p-4 sm:p-6 lg:p-8 gap-x-[20px] gap-y-6">
      <div class="flex-1 min-w-0">

        <!-- Welcome Banner -->
        <div class="relative rounded-[20px] overflow-hidden min-h-[180px] sm:min-h-[200px] mb-6 
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]" style="box-shadow: 0px 4px 5.5px rgba(0, 0, 0, 0.13);border-radius: 20px;">
          <div class="absolute inset-0 hidden lg:block">
            <img src="<?php echo base_url(); ?>dist/img/bg-banner-home.png"
              alt=""
              class="w-full h-full object-cover object-center"
              onerror="this.style.display='none'">
          </div>
          <div class="relative z-10 p-6 sm:p-8">
            <h2 class="text-white text-2xl sm:text-3xl font-bold leading-tight mb-3">
              Selamat datang di<br>ARA Online Assessment
            </h2>
            <p class="text-white/90 text-xs leading-5 max-w-sm">
              Secure Online Assessment merupakan sistem yang diperuntukkan untuk melakukan assessment
              terhadap individu secara online melalui platform yang terhubung dengan internet.
            </p>
          </div>
        </div>

        <!-- Stats Wrap -->
        <div class="flex flex-wrap items-center gap-4 mb-8">
          <!-- User Assessment Stat -->
          <div class="inline-flex items-center gap-3 bg-gradient-to-r from-emerald-100 to-green-200 rounded-xl px-5 py-3 w-full sm:w-auto"
            style="background: linear-gradient(90deg, #C4FFE1 0%, #B8FBB4 100%);min-width: 220px;">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="8" r="3" fill="#2E8B57"/>

                <circle cx="6.5" cy="10" r="2" fill="#2E8B57" opacity="0.7"/>

                <circle cx="17.5" cy="10" r="2" fill="#2E8B57" opacity="0.7"/>

                <path d="M6.5 18C6.5 15.5 8.5 13.5 11 13.5H13C15.5 13.5 17.5 15.5 17.5 18"
                      stroke="#2E8B57"
                      stroke-width="2"
                      stroke-linecap="round"/>

                <path d="M3 18C3 16.8 3.8 15.7 5 15.2"
                      stroke="#2E8B57"
                      stroke-width="1.5"
                      stroke-linecap="round"
                      opacity="0.7"/>

                <path d="M21 18C21 16.8 20.2 15.7 19 15.2"
                      stroke="#2E8B57"
                      stroke-width="1.5"
                      stroke-linecap="round"
                      opacity="0.7"/>
            </svg>

            <div>
              <div class="text-neutral-400 text-3xl font-bold" style="color: #7EBA7C;"><?php echo isset($total_users) ? number_format($total_users) : 0; ?></div>
              <div class="text-zinc-600 text-xs" style="color: #626262;">User Assessment</div>
            </div>
          </div>

          <!-- Assessment Room Stat -->
          <div class="inline-flex items-center gap-3 rounded-xl px-5 py-3 w-full sm:w-auto"
               style="background: linear-gradient(90deg, #FFF4C4 0%, #FFE38A 100%); min-width: 220px;">

            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="4" y="4" width="16" height="10" rx="2"
                      stroke="#D4A017"
                      stroke-width="2"/>

                <path d="M8 11L10.5 8.5L12.5 10.5L16 7"
                      stroke="#D4A017"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

                <path d="M12 14V19"
                      stroke="#D4A017"
                      stroke-width="2"
                      stroke-linecap="round"/>

                <path d="M8.5 20H15.5"
                      stroke="#D4A017"
                      stroke-width="2"
                      stroke-linecap="round"/>
            </svg>

            <div>
              <div class="text-3xl font-bold" style="color:#D4A017;">
                <?php echo isset($total_classroom) ? number_format($total_classroom) : 0; ?>
              </div>
              <div class="text-xs" style="color:#7A5A00;">
                Assessment Room
              </div>
            </div>
          </div>
        </div>

        <div>
          <!-- Main Table Section -->
          <div class="flex-1 min-w-0">
            <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
              <div class="flex items-center gap-2 mb-4">
                <svg class="w-9 h-9 text-sky-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75" />
                </svg>
                <h3 class="text-sky-400 text-xl font-bold">Tabel Ruang Assessment</h3>
              </div>

              <div class="overflow-x-auto w-full">
              <table id="assessmentTable" class="assessment-table" style="width:100%">
                <thead>
                  <tr>
                    <th style="width:50px">No.</th>
                    <th>Nama Kelas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Mulai</th>
                    <th>Peserta Masuk</th>
                    <th>Peserta Selesai</th>
                    <th style="width:80px">Dashboard</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 0;
                  if (isset($classrooms) && count($classrooms) > 0):
                    foreach ($classrooms as $value): $i++;
                  ?>
                      <tr class="assessment-row">
                        <td class="col-num text-center"><?php echo $i; ?></td>
                        <td class="col-name sm:truncate sm:max-w-[180px]">
                          <div class="mobile-row-head">
                            <span class="mobile-only mobile-num-badge">#<?php echo $i; ?></span>
                            <span class="class-name"><?php echo $value->classNm; ?></span>
                            <button type="button" class="mobile-only mobile-toggle-btn" aria-label="Buka/Tutup Detail" tabindex="-1">
                              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                          </div>
                        </td>
                        <td class="col-desc sm:truncate sm:max-w-[260px]">
                          <span class="mobile-only mobile-label"><svg class="w-3.5 h-3.5 text-sky-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Deskripsi</span>
                          <span class="text-right text-xs text-slate-700 sm:text-left"><?php echo $value->info; ?></span>
                        </td>
                        <td class="col-date">
                          <span class="mobile-only mobile-label"><svg class="w-3.5 h-3.5 text-sky-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> Tgl Mulai</span>
                          <span class="text-xs font-semibold text-slate-800"><?php echo date('d M Y H:i', strtotime($value->startDt)); ?></span>
                        </td>
                        <td class="col-masuk text-center">
                          <span class="mobile-only mobile-label"><svg class="w-3.5 h-3.5 text-sky-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg> Masuk</span>
                          <span class="text-xs font-bold text-slate-700"><?php echo isset($value->peserta_masuk) ? $value->peserta_masuk : '-'; ?></span>
                        </td>
                        <td class="col-selesai text-center">
                          <span class="mobile-only mobile-label"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Selesai</span>
                          <span class="text-xs font-bold text-slate-700"><?php echo isset($value->peserta_selesai) ? $value->peserta_selesai : '-'; ?></span>
                        </td>
                        <td class="col-action text-center">
                          <!-- Desktop circular button -->
                          <a href="<?php echo base_url(); ?>Timeline/View?d=<?php echo $value->classID ?>"
                            class="hidden sm:inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-b from-cyan-300 to-sky-200 hover:from-cyan-400 hover:to-sky-300 transition-all duration-200 shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                            </svg>
                          </a>
                          <!-- Mobile full-width button -->
                          <a href="<?php echo base_url(); ?>Timeline/View?d=<?php echo $value->classID ?>"
                            class="mobile-only btn-dashboard-mobile">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            Buka Dashboard Timeline
                          </a>
                        </td>
                      </tr>
                  <?php
                    endforeach;
                  endif;
                  ?>
                </tbody>
              </table>
              </div>
            </div>
          </div>


        </div>
      </div>
      <!-- Right Panel -->
      <div class="w-full lg:w-56 flex-shrink-0 space-y-4">
        <!-- User Table Section -->
        <a href="<?php echo base_url(); ?>user" class="flex w-full h-12 bg-gradient-to-l from-cyan-200 to-sky-500 rounded-xl items-center px-4 gap-2">
          <svg class="w-5 h-5 text-white flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
            <path d="M6.24995 7C6.24995 5.47501 6.85575 4.01247 7.93409 2.93414C9.01242 1.8558 10.475 1.25 12 1.25C13.5249 1.25 14.9875 1.8558 16.0658 2.93414C17.1441 4.01247 17.75 5.47501 17.75 7C17.75 8.52499 17.1441 9.98753 16.0658 11.0659C14.9875 12.1442 13.5249 12.75 12 12.75C10.475 12.75 9.01242 12.1442 7.93409 11.0659C6.85575 9.98753 6.24995 8.52499 6.24995 7ZM11.798 14.261C11.841 14.2545 11.8844 14.2508 11.928 14.25H12.072C12.116 14.25 12.1593 14.2537 12.202 14.261L19.497 15.544L19.535 15.552C20.879 15.862 22.323 16.715 22.604 18.372L22.608 18.401L22.722 19.278V19.28C22.986 21.289 21.393 22.75 19.512 22.75C19.4705 22.7492 19.429 22.7459 19.388 22.74H4.48795C2.60695 22.74 1.01295 21.278 1.27795 19.268L1.39195 18.399L1.39695 18.369C1.67695 16.742 3.13295 15.841 4.47395 15.55L4.50295 15.544L11.798 14.261Z" />
          </svg>
          <span class="text-white text-base font-bold">User List</span>
        </a>

        <!-- User Cards -->
        <?php if (isset($view_user) && count($view_user) > 0): ?>
          <?php foreach (array_slice($view_user, 0, 5) as $u): ?>
            <div class="bg-white rounded-xl border border-sky-200 p-3 relative">
              <div class="flex items-center gap-2">
                <div class="w-9 h-9 bg-zinc-300 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0 overflow-hidden">
                  <?php echo strtoupper(substr($u->employee_name, 0, 1)); ?>
                </div>
                <div class="text-stone-950 text-sm font-bold truncate"><?php echo $u->employee_name; ?></div>
              </div>
              <div class="text-stone-950 text-[10px] leading-4 mt-1.5">
                <?php echo $u->Position; ?> , <?php echo isset($u->classNm) ? $u->classNm : '-'; ?><br/><?php echo date('d M Y H:i', strtotime($u->last_update)); ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <!-- Assessment Room Section -->
        <a href="<?php echo base_url(); ?>classroom" class="flex w-full h-12 bg-gradient-to-l from-cyan-200 to-sky-500 rounded-xl items-center px-4 gap-2 mt-6">
          <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75" />
          </svg>
          <span class="text-white text-base font-bold">Room List</span>
        </a>

        <!-- Assessment Room Cards -->
        <?php if (isset($classrooms) && count($classrooms) > 0): ?>
          <?php foreach (array_slice($classrooms, 0, 3) as $value): ?>
            <div class="bg-white rounded-xl border border-sky-200 p-3">
              <div class="text-stone-950 text-sm font-bold truncate"><?php echo $value->classNm; ?></div>
              <div class="text-stone-950 text-[10px] leading-4 mt-1">
                <?php echo mb_strimwidth($value->info, 0, 80, '...'); ?><br>
                <?php echo date('d M Y H:i', strtotime($value->startDt)); ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>

  <!-- DataTables -->
  <script src="<?php echo base_url(); ?>plugins/datatables.net/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#assessmentTable').DataTable({
        pageLength: 10,
        order: [],
        columnDefs: [{
            orderable: false,
            targets: [0, 6]
          }
        ],
        language: {
          search: "",
          searchPlaceholder: "Cari...",
          zeroRecords: "Tidak ada data ditemukan",
          emptyTable: "Tidak ada assessment room aktif",
          info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data",
          paginate: {
            previous: "‹",
            next: "›"
          }
        },
        dom: '<"flex justify-between items-center mb-3"<"text-xs text-neutral-500"l><"dataTables_filter"f>>rt<"flex justify-between items-center mt-4"<"dataTables_info"i><"dataTables_paginate"p>>',
        drawCallback: function() {
          // Re-number rows sequentially after sort/filter
          var api = this.api();
          api.column(0, {
            search: 'applied',
            order: 'applied'
          }).nodes().each(function(cell, i) {
            cell.innerHTML = i + 1;
            $(cell).closest('tr').find('.mobile-num-badge').text('#' + (i + 1));
          });
        }
      });

      // Accordion toggle on mobile
      $(document).on('click', '#assessmentTable tbody tr.assessment-row td.col-name', function(e) {
        if (window.innerWidth > 768) return;
        if ($(e.target).closest('a').length) return;
        var $row = $(this).closest('tr.assessment-row');
        $row.toggleClass('is-expanded');
      });

      // Auto expand first row on mobile
      if (window.innerWidth <= 768) {
        $('#assessmentTable tbody tr.assessment-row:first').addClass('is-expanded');
      }
    });
  </script>
</body>

</html>