<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | User Account</title>  
  <?php include "includes/include_js_css.php"; ?>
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
    }

    table.user-table {
      border-collapse: separate !important;
      border-spacing: 0 8px !important;
      width: 100% !important;
    }

    table.user-table thead th {
      background: transparent !important;
      border: none !important;
      border-bottom: none !important;
      padding: 8px 12px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
      white-space: nowrap !important;
    }

    table.user-table thead th.sorting::after,
    table.user-table thead th.sorting_asc::after,
    table.user-table thead th.sorting_desc::after {
      opacity: 0.35 !important;
    }

    table.user-table tbody tr {
      background: white !important;
    }

    table.user-table tbody tr.odd {
      background: white !important;
    }

    table.user-table tbody tr.even {
      background: white !important;
    }

    table.user-table tbody tr:hover {
      background: #f0f9ff !important;
    }

    table.user-table tbody td {
      border: none !important;
      padding: 12px 12px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
      vertical-align: middle !important;
      white-space: nowrap !important;
    }

    table.user-table tbody tr td:first-child {
      border-top-left-radius: 16px !important;
      border-bottom-left-radius: 16px !important;
    }

    table.user-table tbody tr td:last-child {
      border-top-right-radius: 16px !important;
      border-bottom-right-radius: 16px !important;
    }

    table.user-table.no-footer {
      border-bottom: none !important;
    }

    /* ============================================================
       RESPONSIVE HORIZONTAL SCROLL + FLOATING DROPDOWN MANAGE
       IMPORTANT (DO NOT OVERWRITE - see .agents/skills/ara-responsive-tables/SKILL.md):
       Keep .user-table-container bounded (min-width: 0; max-width: 100%) and scroll
       wide columns horizontally inside .ara-table-scroll-x while Manage dropdowns
       float via position:fixed (window.araPositionFloatingMenu).
       ============================================================ */

    .user-table-container {
      position: relative !important;
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      box-sizing: border-box !important;
    }

    .user-table-container .dataTables_wrapper {
      position: relative !important;
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
    }

    table.user-table {
      width: 100% !important;
      min-width: 100% !important;
    }

    .user-table .dropdown,
    .user-table .btn-group {
      position: relative !important;
      overflow: visible !important;
    }

    .user-table td,
    .user-table tr,
    .user-table tbody {
      overflow: visible !important;
    }

    .user-table .dropdown-menu {
      position: absolute !important;
      z-index: 9999999 !important;
      min-width: 190px !important;
      margin-top: 5px !important;
      padding: 8px 0 !important;
      background: #ffffff !important;
      border: 1px solid rgba(0,0,0,.06) !important;
      border-radius: 12px !important;
      box-shadow:
        0 18px 45px rgba(0,0,0,.20),
        0 5px 15px rgba(0,0,0,.10) !important;
      overflow: visible !important;
    }

    .user-table .dropdown-menu > li > a {
      display: block !important;
      padding: 10px 18px !important;
      color: #52525b !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      white-space: nowrap !important;
      text-decoration: none !important;
    }

    /* Checkbox indikator bypass: hanya tampilan, tidak dapat diubah */
    .bypass-indicator {
      width: 17px;
      height: 17px;
      accent-color: #0284c7;
      cursor: default;
      pointer-events: none;
      vertical-align: middle;
    }

    .user-table .dropdown-menu > li > a:hover {
      background: #f0f9ff !important;
      color: #0284c7 !important;
    }

    .user-table .dropup .dropdown-menu {
      top: auto !important;
      bottom: 100% !important;
      margin-bottom: 5px !important;
      margin-top: 0 !important;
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

    /* Fix Bootstrap modal in Tailwind context */
    .modal {
      font-family: inherit !important;
    }

    .modal-content {
      border-radius: 16px !important;
      border: none !important;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
    }

    /* Mobile-only elements hidden on desktop */
    .mobile-only {
      display: none !important;
    }

    @media (max-width: 768px) {
      .mobile-only {
        display: inline-flex !important;
      }

      table.user-table {
        min-width: 0 !important;
        width: 100% !important;
        display: block !important;
        border: 0 !important;
      }

      table.user-table thead {
        display: none !important;
      }

      table.user-table tbody {
        display: block !important;
        width: 100% !important;
      }

      table.user-table tbody tr {
        display: block !important;
        width: 100% !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05) !important;
        margin-bottom: 12px !important;
        overflow: visible !important;
        box-sizing: border-box !important;
        transition: all 0.22s ease !important;
      }

      table.user-table tbody tr.is-expanded {
        border-color: #38bdf8 !important;
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.12) !important;
      }

      /* On mobile, collapse all td by default */
      table.user-table tbody tr td {
        display: none !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
      }

      /* Card Header (col-name) */
      table.user-table tbody tr td.col-name {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        white-space: normal !important;
        padding: 14px 16px !important;
        background: #ffffff !important;
        border: 0 !important;
        border-radius: 16px !important;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
      }

      table.user-table tbody tr.is-expanded td.col-name {
        border-radius: 16px 16px 0 0 !important;
      }

      table.user-table tbody tr td.col-name:active {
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

      table.user-table tbody tr.is-expanded .mobile-toggle-btn {
        transform: rotate(180deg);
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
      }

      table.user-table tbody tr td.dataTables_empty {
        display: block !important;
        text-align: center !important;
        padding: 24px 14px !important;
        background: #ffffff !important;
        border-radius: 16px !important;
        border: 1px dashed #cbd5e1 !important;
        color: #94a3b8 !important;
      }

      /* Expanded details */
      table.user-table tbody tr.is-expanded td.col-check,
      table.user-table tbody tr.is-expanded td.col-pos,
      table.user-table tbody tr.is-expanded td.col-jabatan,
      table.user-table tbody tr.is-expanded td.col-org,
      table.user-table tbody tr.is-expanded td.col-room,
      table.user-table tbody tr.is-expanded td.col-date,
      table.user-table tbody tr.is-expanded td.col-fulldata,
      table.user-table tbody tr.is-expanded td.col-bypass,
      table.user-table tbody tr.is-expanded td.col-action {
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

      table.user-table tbody tr.is-expanded td.col-action {
        background: #ffffff !important;
        border-top: 1px solid #e2e8f0 !important;
        border-radius: 0 0 16px 16px !important;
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
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="userTableApp()">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'user_account'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <!-- User Table Banner -->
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

          <h2 class="text-white text-xl font-bold">User Table</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">

        <!-- Tabs & Action Buttons -->
        <div class="flex flex-wrap items-center gap-3 mb-6">
          <!-- Role tabs -->
          <button @click="filterTab('Peserta')"
            :class="activeTab === 'Peserta' ? 'bg-gradient-to-r from-sky-400 to-sky-500 text-white' : 'bg-gradient-to-r from-white to-neutral-200 text-zinc-600'"
            class="w-28 h-11 rounded-[10px] text-xs font-bold transition-all">
            Peserta
          </button>
          <button @click="filterTab('Assessor')"
            :class="activeTab === 'Assessor' ? 'bg-gradient-to-r from-sky-400 to-sky-500 text-white' : 'bg-gradient-to-r from-white to-neutral-200 text-zinc-600'"
            class="w-28 h-11 rounded-[10px] text-xs font-bold transition-all">
            Assessor
          </button>
          <button @click="filterTab('Admin')"
            :class="activeTab === 'Admin' ? 'bg-gradient-to-r from-sky-400 to-sky-500 text-white' : 'bg-gradient-to-r from-white to-neutral-200 text-zinc-600'"
            class="w-32 h-11 rounded-[10px] text-xs font-bold transition-all">
            Administrator
          </button>

          <div class="flex-1"></div>

          <!-- Action buttons -->
          <button id="btnImport"
            class="flex items-center gap-2 h-11 px-4 bg-gradient-to-r from-neutral-50 to-neutral-200 rounded-[10px] text-zinc-600 text-xs font-bold hover:from-neutral-200 hover:to-neutral-300 transition-all">
            <svg class="w-4 h-4 text-red-800" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 16L7 11h3V4h4v7h3l-5 5zm-6 4h12v-2H6v2z" />
            </svg>
            Import data
          </button>

          <button class="classChoose2 flex items-center gap-2 h-11 px-4 bg-gradient-to-r from-neutral-50 to-neutral-200 rounded-[10px] text-zinc-600 text-xs font-bold hover:from-neutral-200 hover:to-neutral-300 transition-all">
            <svg class="w-5 h-5 text-red-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636a2 2 0 00-2.828 0L7 14.172V17h2.828l8.536-8.536a2 2 0 000-2.828z" />
            </svg>
            Get Attachment
          </button>

          <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-2 h-11 px-4 bg-gradient-to-r from-neutral-50 to-neutral-200 rounded-[10px] text-zinc-600 text-xs font-bold hover:from-neutral-200 hover:to-neutral-300 transition-all">
              <svg class="w-4 h-4 text-red-800" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 16L7 11h3V4h4v7h3l-5 5zm-6 4h12v-2H6v2z" />
              </svg>
              Export data
              <svg class="w-3.5 h-2" fill="currentColor" viewBox="0 0 14 8">
                <path d="M7 8L0 1h14z" />
              </svg>
            </button>
            <div x-show="open" @click.away="open = false"
              x-transition
              x-cloak
              class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
              <a href="javascript:void(0)" class="classChoose flex items-center gap-2 px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">
                Export Peserta
              </a>
              <a href="<?= base_url() ?>User/ExportAssessor" target="_blank" class="flex items-center gap-2 px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">
                Export Assessor
              </a>
              <a href="<?= base_url() ?>User/ExportAdmin" target="_blank" class="flex items-center gap-2 px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">
                Export Admin
              </a>
            </div>
          </div>

          <a href="javascript:void(0)"
            class="flex items-center gap-2 h-11 px-4 bg-gradient-to-r from-rose-500 to-red-600 rounded-[10px] text-white text-xs font-bold hover:from-rose-600 hover:to-red-700 transition-all dnone" id='btRemoveAll'>
            <span class="fa fa-trash"></span> Remove<span id="spSelected"></span>
          </a>

          <a href="<?= base_url() ?>User/add_user_view"
            class="flex items-center gap-2 h-11 px-4 bg-gradient-to-r from-sky-400 to-sky-500 rounded-[10px] text-white text-xs font-bold hover:from-sky-500 hover:to-sky-600 transition-all">
            Add New
          </a>
        </div>

        

        <!-- DataTable -->
        <div class="bg-white rounded-2xl p-4 user-table-container">
          <div
            x-show="activeTab == 'Peserta'"
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 w-full">
            <div class="flex items-center gap-2.5 w-full sm:w-auto">
              <span class="fa fa-search text-sky-500 text-lg flex-shrink-0"></span>
              <select
                  id="filterRoom"
                  class="w-full sm:w-auto h-11 rounded-[10px] border border-gray-300 px-3 text-xs font-bold bg-white sm:min-w-[240px]">
                  <option value="">Semua Assessment Room</option>
                  <option value="-1">Belum Diassign</option>
                  <?php foreach($destinations as $d){ ?>
                      <option value="<?= $d->classID ?>">
                          <?= htmlspecialchars($d->classNm) ?>
                      </option>
                  <?php } ?>
              </select>
            </div>
            <div class="flex items-center gap-2.5 w-full sm:w-auto">
              <span class="fa fa-home text-sky-500 text-lg flex-shrink-0"></span>
              <select
                  id="filterContract"
                  class="w-full sm:w-auto h-11 rounded-[10px] border border-gray-300 px-3 text-xs font-bold bg-white sm:min-w-[240px]">
                  <option value="">Semua Organisasi</option>
                  <option value="-1">Non Organisasi</option>
                  <?php foreach($contracts as $c){ ?>
                      <option value="<?= $c->contract_no ?>">
                          <?= htmlspecialchars($c->nama_organisasi)." (".$c->contract_no.")" ?>
                      </option>
                  <?php } ?>
              </select>
            </div>
          </div>
          <div class="ara-table-scroll-x">
            <table id="userTable" class="user-table" style="width:100%">
              <thead>
                <tr>
                  <th style="width:50px">No.</th>
                  <th><input type="checkbox" id="chkAll" /></th>
                  <th>Username</th>
                  <th>Nama User</th>
                  <th>Position</th>
                  <th>Jabatan</th>
                  <th>Nama Organisasi</th>
                  <th>Assessment Room</th>
                  <th>Tanggal Masuk</th>
                  <th style="width:70px">Full Data</th>
                  <th style="width:80px">Bypass</th>
                  <th style="width:130px">Action</th>
                </tr>
              </thead>
              <tbody>
                <!-- Rows will be populated by DataTables server-side processing -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div> 
  </main>


  <!-- User Detail Modal (Alpine.js) -->
  <div x-show="showModal" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center"
    @keydown.escape.window="closeModal()">
    <div class="absolute inset-0 bg-black/20" @click="closeModal()"></div>
    <div x-show="showModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
      class="relative w-[520px] max-h-[90vh] overflow-y-auto bg-white rounded-3xl border border-black z-10">
      <!-- Close -->
      <button @click="closeModal()" class="absolute top-3 right-3 w-9 h-9 flex items-center justify-center z-20">
        <svg class="w-8 h-8 text-black" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.59 12 17 15.59z" />
        </svg>
      </button>

      <!-- Logo -->
      <div class="flex justify-start pt-5 pb-2 pl-5">
        <img src="<?= base_url() ?>dist/img/logo.png" class="w-32 h-6 object-contain">
      </div>

      <!-- Content -->
      <template x-if="selectedUser">
        <div class="flex gap-6 p-6 pt-2">
          <!-- Photo -->
          <div class="flex-shrink-0">
            <div class="w-36 h-36 rounded-full bg-zinc-300 overflow-hidden flex items-center justify-center">
              <template x-if="selectedUser.photo">
                <img :src="'<?= base_url() ?>uploads/' + selectedUser.photo" class="w-56 h-80 object-cover">
              </template>
              <template x-if="!selectedUser.photo">
                <div class="w-full h-full flex items-center justify-center text-white text-5xl font-bold" x-text="selectedUser.employee_name ? selectedUser.employee_name.charAt(0).toUpperCase() : ''"></div>
              </template>
            </div>
          </div>
          <!-- Details -->
          <div class="flex-1 space-y-3">
            <div>
              <div class="text-neutral-500 text-xs">Username</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.username"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Nama User</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.employee_name"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Position</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.Position"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Jabatan</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.jabatan || '-'"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Email</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.email || '-'"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Phone</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.phone || '-'"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Nama Organisasi</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.nama_organisasi || '-'"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Assessment Room</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.classNm || '-'"></div>
            </div>
            <div>
              <div class="text-neutral-500 text-xs">Tanggal Masuk</div>
              <div class="text-neutral-500 text-base font-bold" x-text="selectedUser.last_update"></div>
            </div>

            <template x-if="getCustomFields().length > 0">
              <div class="pt-3 border-t border-gray-200">
                <div class="text-sky-500 text-sm font-bold mb-3">
                  Data Tambahan
                </div>

                <template x-for="field in getCustomFields()" :key="field.name">
                  <div class="mb-3">
                    <div class="text-neutral-500 text-xs" x-text="field.label"></div>
                    <div class="text-neutral-500 text-base font-bold break-words" x-text="field.value"></div>
                  </div>
                </template>
              </div>
            </template>

            <div class="pt-3 border-t border-gray-200">
              <a :href="'<?= base_url('Violation?userID=') ?>' + selectedUser.userID"
                 style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);"
                 class="inline-flex items-center justify-center gap-2 w-full h-11 rounded-xl text-white text-sm font-bold shadow-sm hover:opacity-95 transition">
                <i class="fa fa-exclamation-triangle"></i>
                Lihat Log Pelanggaran User Ini
              </a>
            </div>
          </div>
        </div>
      </template>
    </div>
     
  </div>

  <!-- Existing modals (Bootstrap-based, for user.js compatibility) -->
  <div class="bootstrap-stuff">
    <?php include "includes/import-modal.php"; ?>
    <?php include "includes/popup_class.php"; ?>
    <?php include "includes/popup_class2.php"; ?>
    <?php include "includes/popup_video.php"; ?>
    <?php include "includes/class/popup_result.php"; ?>
    <?php include "includes/class/popup_autosave.php"; ?>
    <?php include "includes/class/popup_special.php"; ?>
  </div>

  <!-- Scripts -->
  <script>
function userTableApp() {
  return {
    activeTab: 'Peserta',
    showModal: false,
    selectedUser: null,
    loadingUser: false,
    sidebarOpen: window.innerWidth >= 1024,

    filterTab(role) {
      this.activeTab = role;

      if (role !== "Peserta") {
        $("#filterContract").val("");
      }

      applyPesertaColumns(role);

      table.column(3).search(role);
      table.ajax.reload();
    },

    viewUser(userId) {
      var self = this;
      this.loadingUser = true;

      $.ajax({
        url: '<?= base_url() ?>User/get_user_detail/' + userId,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
          self.selectedUser = response.data;
          self.showModal = true;
        },
        error: function() {
          alert('Gagal memuat data user');
        },
        complete: function() {
          self.loadingUser = false;
        }
      });
    },

    getCustomFields() {
      if (!this.selectedUser) return [];

      let schema = [];
      let values = {};

      try {
        schema = this.selectedUser.dynamic_fields
          ? JSON.parse(this.selectedUser.dynamic_fields)
          : [];
      } catch (e) {
        schema = [];
      }

      try {
        values = this.selectedUser.dynamic_fields_value
          ? JSON.parse(this.selectedUser.dynamic_fields_value)
          : {};
      } catch (e) {
        values = {};
      }

      return schema.map(function(field) {
        return {
          label: field.label || field.name || '-',
          name: field.name || '',
          value: values[field.name] || '-'
        };
      });
    },

    closeModal() {
      this.showModal = false;
      this.selectedUser = null;
    }
  }
}

function confirmation(d) {
  var base = base_url + "User/Delete?d=" + d;
  var r = confirm("Are you sure?");
  if (r == true) {
    window.location.assign(base);
  }
}

var table;

function applyPesertaColumns(role) {
  if (!table) return;

  var isPeserta = role === "Peserta";

  // 5 = Jabatan
  // 6 = Nama Organisasi
  table.column(5).visible(isPeserta, false);
  table.column(6).visible(isPeserta, false);

  table.columns.adjust().draw(false);
}

$(document).ready(function() {
  if ($.fn.DataTable.isDataTable('#userTable')) {
    return;
  }

  table = $('#userTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '<?= base_url() ?>User/get_users_datatable',
      type: 'GET',
      data: function(d) {
        d.contractID = $("#filterContract").val();
        d.classID = $("#filterRoom").val();
      }
    },
    pageLength: 10,
    lengthMenu: [
      [10, 25, 50, 100, 500, 1000],
      [10, 25, 50, 100, 500, 1000]
    ],
    order: [
      [0, 'desc']
    ],
    columnDefs: [
      {
        targets: [0],
        className: 'col-no text-center',
        orderable: false
      },
      {
        targets: [1],
        className: 'col-check text-center',
        orderable: false,
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-check-square-o"></span> Pilih</span><div class="inline-block">' + data + '</div>';
          }
          return data;
        }
      },
      {
        targets: [2],
        className: 'col-name',
        render: function(data, type, row) {
          if (type === 'display') {
            var username = data || '';
            var name = row[3] || '';
            return '<div class="mobile-row-head">' +
                     '<span class="mobile-only mobile-num-badge">#</span>' +
                     '<div class="class-name">' +
                       '<span class="font-bold text-slate-800">' + username + '</span>' +
                       (name ? '<div class="mobile-only text-xs text-slate-500 font-normal leading-tight mt-0.5">' + name + '</div>' : '') +
                     '</div>' +
                     '<button type="button" class="mobile-only mobile-toggle-btn" aria-label="Buka/Tutup Detail" tabindex="-1">' +
                       '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>' +
                     '</button>' +
                   '</div>';
          }
          return data;
        }
      },
      {
        targets: [3],
        visible: false
      },
      {
        targets: [4],
        className: 'col-pos',
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-id-badge"></span> Position</span><span class="font-bold text-slate-700">' + (data || '-') + '</span>';
          }
          return data;
        }
      },
      {
        targets: [5],
        className: 'col-jabatan',
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-briefcase"></span> Jabatan</span><span class="text-slate-600 font-medium">' + (data || '-') + '</span>';
          }
          return data;
        }
      },
      {
        targets: [6],
        className: 'col-org',
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-building"></span> Organisasi</span><span class="text-slate-600 font-medium">' + (data || '-') + '</span>';
          }
          return data;
        }
      },
      {
        targets: [7],
        className: 'col-room',
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-users"></span> Room</span><span class="text-slate-600 font-medium">' + (data || '-') + '</span>';
          }
          return data;
        }
      },
      {
        targets: [8],
        className: 'col-date text-center',
        orderable: false,
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-calendar"></span> Tanggal Masuk</span><span class="text-slate-500 text-xs">' + (data || '-') + '</span>';
          }
          return data;
        }
      },
      {
        targets: [9],
        className: 'col-fulldata text-center',
        orderable: false,
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-user-circle"></span> Full Data</span><div class="inline-block">' + data + '</div>';
          }
          return data;
        }
      },
      {
        // Kolom indikator Bypass (read-only, tidak melakukan update apa pun).
        // Status checkbox dibaca dari properti row.active.
        targets: [10], 
        defaultContent: '',
        className: 'col-bypass text-center',
        orderable: false,
        searchable: false,
        render: function(data, type, row) {
          var isActive = data == 1  ? true : false; 
          if (type === 'display') {

            return '<span class="mobile-only mobile-label"><span class="fa fa-shield"></span> Bypass</span>' +
                   '<input type="checkbox" class="bypass-indicator" disabled="disabled" tabindex="-1" ' +
                   (isActive ? 'checked="checked"' : '') +
                   ' aria-label="Status bypass">';
          }
          return isActive ? 1 : 0;
        }
      },
      {
        targets: [11],
        data: 11,
        className: 'col-action text-center',
        orderable: false,
        render: function(data, type, row) {
          if (type === 'display') {
            return '<span class="mobile-only mobile-label"><span class="fa fa-cog"></span> Action</span><div class="inline-block">' + (data || '') + '</div>';
          }
          return data;
        }
      }
    ],
    language: {
      search: "",
      searchPlaceholder: "Cari...",
      zeroRecords: "Tidak ada data ditemukan",
      emptyTable: "Tidak ada data user",
      info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
      infoEmpty: "Tidak ada data",
      lengthMenu: "Show _MENU_ entries",
      paginate: {
        previous: "‹",
        next: "›"
      },
      processing: "<div class='text-center py-4'>Memuat data...</div>"
    },
    dom: '<"flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3 mb-3"<"dataTables_length"l><"dataTables_filter"f>>rt<"flex flex-col sm:flex-row justify-between items-center gap-3 mt-4"<"dataTables_info"i><"dataTables_paginate"p>>',
    scrollX: false,
    drawCallback: function() {
      var api = this.api();

      api.column(0, {
        search: 'applied',
        order: 'applied'
      }).nodes().each(function(cell, i) {
        cell.innerHTML = i + 1;
        $(cell).closest('tr').find('.mobile-num-badge').text('#' + (i + 1));
      });

      Alpine.initTree(document.querySelector('#userTable tbody'));
    },
    initComplete: function() {
      var api = this.api();

      api.column(3).search('Peserta');
      applyPesertaColumns('Peserta');
      api.draw();
    }
  });

  $("#filterContract,#filterRoom").on("change", function() {
    table.ajax.reload();
  });

  // Accordion toggle on mobile
  $(document).on('click', '#userTable tbody tr td.col-name', function(e) {
    if (window.innerWidth > 768) return;
    if ($(e.target).closest('a, button, input, select, textarea').length && !$(e.target).hasClass('mobile-toggle-btn')) return;
    var $row = $(this).closest('tr');
    $row.toggleClass('is-expanded');
  });
});
</script>



  <script src="<?= base_url() ?>dist/js/user.js?t=<?php echo time() ?>"></script>


<script>
/* AUTO DROPUP UNTUK ROW BAWAH */
(function () {

  function setDropDirection(button) {
    var $button = $(button);
    var $group = $button.closest('.dropdown, .btn-group');

    if (!$group.length) return;

    var $menu = $group.find('.dropdown-menu').first();

    if (!$menu.length) return;

    var wasVisible = $menu.is(':visible');

    if (!wasVisible) {
      $menu.css({
        display: 'block',
        visibility: 'hidden'
      });
    }

    var menuHeight = $menu.outerHeight() || 200;

    if (!wasVisible) {
      $menu.css({
        display: '',
        visibility: ''
      });
    }

    var rect = button.getBoundingClientRect();
    var viewportHeight =
      window.innerHeight ||
      document.documentElement.clientHeight;

    var roomBelow = viewportHeight - rect.bottom;
    var roomAbove = rect.top;

    if (
      roomBelow < menuHeight + 20 &&
      roomAbove > roomBelow
    ) {
      $group.addClass('dropup');
    } else {
      $group.removeClass('dropup');
    }
  }

  $(document).on(
    'show.bs.dropdown',
    '#userTable .dropdown, #userTable .btn-group',
    function () {
      var button = $(this)
        .find('[data-toggle="dropdown"], .dropdown-toggle')
        .first()[0];

      if (button) {
        setDropDirection(button);
      }
    }
  );

  $(document).on(
    'mousedown',
    '#userTable button, #userTable a',
    function () {
      var label = $.trim($(this).text()).toLowerCase();

      if (
        label.indexOf('manage') === 0 ||
        $(this).hasClass('dropdown-toggle') ||
        $(this).is('[data-toggle="dropdown"]')
      ) {
        setDropDirection(this);
      }
    }
  );

})();
</script>


  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>
</body>

</html>