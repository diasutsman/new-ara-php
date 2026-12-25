<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Assessment Room</title>
  <?php include "includes/include_js_css.php"; ?>
  <style>
    /* Ensure table uses full width */
    .dataTables_wrapper .table {
      width: 100% !important;
    }

    /* Fix filter input */
    .dataTables_filter input {
      margin-left: 10px !important;
    }

    /* Fix length menu */
    .dataTables_length select {
      margin: 0 10px;
    }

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

    table.classroom-table {
      border-collapse: separate !important;
      border-spacing: 0 8px !important;
      width: 100% !important;
    }

    table.classroom-table thead th {
      background: transparent !important;
      border: none !important;
      border-bottom: none !important;
      padding: 8px 12px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
      white-space: nowrap !important;
    }

    table.classroom-table thead th.sorting::after,
    table.classroom-table thead th.sorting_asc::after,
    table.classroom-table thead th.sorting_desc::after {
      opacity: 0.35 !important;
    }

    table.classroom-table tbody tr {
      background: white !important;
    }

    table.classroom-table tbody tr.odd {
      background: white !important;
    }

    table.classroom-table tbody tr.even {
      background: white !important;
    }

    table.classroom-table tbody tr:hover {
      background: #f0f9ff !important;
    }

    table.classroom-table tbody td {
      border: none !important;
      padding: 12px 12px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
      vertical-align: middle !important;
      white-space: nowrap !important;
    }

    table.classroom-table tbody tr td:first-child {
      border-top-left-radius: 16px !important;
      border-bottom-left-radius: 16px !important;
    }

    table.classroom-table tbody tr td:last-child {
      border-top-right-radius: 16px !important;
      border-bottom-right-radius: 16px !important;
    }

    table.classroom-table.no-footer {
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

      table.classroom-table {
        min-width: 0 !important;
        width: 100% !important;
        display: block !important;
        border: 0 !important;
      }

      table.classroom-table thead {
        display: none !important;
      }

      table.classroom-table tbody {
        display: block !important;
        width: 100% !important;
      }

      table.classroom-table tbody tr {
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

      table.classroom-table tbody tr.is-expanded {
        border-color: #38bdf8 !important;
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.12) !important;
      }

      table.classroom-table tbody tr td {
        display: none !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
      }

      table.classroom-table tbody tr td.col-name {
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

      table.classroom-table tbody tr.is-expanded td.col-name {
        border-radius: 16px 16px 0 0 !important;
      }

      table.classroom-table tbody tr td.col-name:active {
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
        pointer-events: none;
        transition: transform 0.25s ease, background-color 0.2s ease, color 0.2s ease;
      }

      table.classroom-table tbody tr.is-expanded .mobile-toggle-btn {
        transform: rotate(180deg);
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
      }

      table.classroom-table tbody tr td.dataTables_empty {
        display: block !important;
        text-align: center !important;
        padding: 24px 14px !important;
        background: #ffffff !important;
        border-radius: 16px !important;
        border: 1px dashed #cbd5e1 !important;
        color: #94a3b8 !important;
      }

      table.classroom-table tbody tr.is-expanded td.col-desc,
      table.classroom-table tbody tr.is-expanded td.col-date,
      table.classroom-table tbody tr.is-expanded td.col-masuk,
      table.classroom-table tbody tr.is-expanded td.col-selesai,
      table.classroom-table tbody tr.is-expanded td.col-active,
      table.classroom-table tbody tr.is-expanded td.col-action {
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

      table.classroom-table tbody tr.is-expanded td.col-action {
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

<body class="bg-white antialiased" x-data="classroomApp()">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'assessment_room'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <!-- Assessment Room Banner -->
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
          <h2 class="text-white text-xl font-bold">Assessment Room</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">

        <!-- Tabs & Action Buttons -->
        <div class="flex flex-wrap items-center gap-3 mb-6">
          <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
            <!-- Status tabs -->
            <button @click="filterTab('1')"
              :class="activeTab === '1' ? 'bg-[linear-gradient(90deg,#53D0FF_0%,#01A7E6_100%)] text-white' : 'bg-[linear-gradient(90deg,#FCFCFC_0%,#E0E0E0_100%)] text-zinc-600'"
              class="w-28 h-11 rounded-[10px] text-xs font-bold transition-all">
              Active
            </button>
            <button @click="filterTab('0')"
              :class="activeTab === '0' ? 'bg-[linear-gradient(90deg,#53D0FF_0%,#01A7E6_100%)] text-white' : 'bg-[linear-gradient(90deg,#FCFCFC_0%,#E0E0E0_100%)] text-zinc-600'"
              class="w-32 h-11 rounded-[10px] text-xs font-bold transition-all">
              Not Active
            </button>
            <button @click="filterTab('%')"
              :class="activeTab === '%' ? 'bg-[linear-gradient(90deg,#53D0FF_0%,#01A7E6_100%)] text-white' : 'bg-[linear-gradient(90deg,#FCFCFC_0%,#E0E0E0_100%)] text-zinc-600'"
              class="w-28 h-11 rounded-[10px] text-xs font-bold transition-all">
              All
            </button>
          <?php endif; ?>

          <div class="flex-1"></div>

          <!-- Add New Room Button -->
          <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
            <a href="<?= base_url('Classroom/add_request_view') ?>"
              class="flex items-center gap-2 h-12 px-6 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity"
              style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">

              <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.1667 3.5H5.83333C4.55 3.5 3.5 4.55 3.5 5.83333V22.1667C3.5 23.45 4.55 24.5 5.83333 24.5H22.1667C23.45 24.5 24.5 23.45 24.5 22.1667V5.83333C24.5 4.55 23.45 3.5 22.1667 3.5ZM9.33333 19.8333C8.69167 19.8333 8.16667 19.3083 8.16667 18.6667V12.8333C8.16667 12.1917 8.69167 11.6667 9.33333 11.6667C9.975 11.6667 10.5 12.1917 10.5 12.8333V18.6667C10.5 19.3083 9.975 19.8333 9.33333 19.8333ZM14 19.8333C13.3583 19.8333 12.8333 19.3083 12.8333 18.6667V9.33333C12.8333 8.69167 13.3583 8.16667 14 8.16667C14.6417 8.16667 15.1667 8.69167 15.1667 9.33333V18.6667C15.1667 19.3083 14.6417 19.8333 14 19.8333ZM18.6667 19.8333C18.025 19.8333 17.5 19.3083 17.5 18.6667V16.3333C17.5 15.6917 18.025 15.1667 18.6667 15.1667C19.3083 15.1667 19.8333 15.6917 19.8333 16.3333V18.6667C19.8333 19.3083 19.3083 19.8333 18.6667 19.8333Z" fill="white" />
              </svg>

              Add New Room
            </a>
          <?php endif; ?>
        </div>

        <!-- DataTable -->
        <div class="bg-white rounded-2xl p-4 min-w-0 max-w-full">
          <div class="ara-table-scroll-x">
            <table id="classroomTable" class="table table-bordered table-hover classroom-table">
            <thead>
              <tr>
                <th width="50px">No.</th>
                <th>Nama Kelas</th>
                <th>Deskripsi</th>
                <th>Tanggal Mulai</th>
                <th>Peserta Masuk</th>
                <th>Peserta Selesai</th>
                <th>Active</th>
                <th width="100px">Action</th>
              </tr>
            </thead>
            <tbody>
              <!-- Data will be loaded via AJAX -->
            </tbody>
          </table>
          </div>
        </div>

      </div>

    </div>
  </main>

  <!-- User Detail Modal -->
  <div x-show="showUserModal" x-transition x-cloak style="display:none"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.away="showUserModal = false" class="bg-white rounded-2xl max-w-2xl w-full max-h-[80vh] overflow-y-auto">
      <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-zinc-700">User Details</h3>
      </div>
      <div class="p-6" x-html="userDetailContent"></div>
    </div>
  </div>

  <link rel="stylesheet" href="<?= base_url() ?>plugins/chosen/chosen.min.css">
  <script src="<?= base_url() ?>plugins/chosen/chosen.jquery.min.js"></script>

  <script>
    function classroomApp() {
      return {
        activeTab: '1',
        showUserModal: false,
        sidebarOpen: window.innerWidth >= 1024,
        userDetailContent: '',
        table: null,

        init: function() {
          this.initDataTable();
        },

        initDataTable: function() {
          var self = this;
          this.table = $('#classroomTable').DataTable({
            responsive: false,
            processing: true,
            serverSide: true,
            ajax: {
              url: '<?= base_url('Classroom/get_classroom_datatable') ?>',
              type: 'GET',
              data: function(d) {
                d.active_filter = self.activeTab;
              }
            },
            order: [
              [1, 'asc']
            ],
            columns: [{
                data: null,
                className: "col-no text-center",
                orderable: false,
                searchable: false
              },
              {
                data: 1,
                className: "col-name",
                render: function(data, type, row, meta) {
                  if (type === 'display') {
                    var num = meta.row + meta.settings._iDisplayStart + 1;
                    return '<div class="mobile-row-head">' +
                             '<span class="mobile-only mobile-num-badge">#' + num + '</span>' +
                             '<div class="class-name">' +
                               '<span class="font-bold text-slate-800">' + (data || '-') + '</span>' +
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
                data: 2,
                className: "col-desc text-center",
                render: function(data, type, row) {
                  if (type === 'display') {
                    return '<span class="mobile-only mobile-label"><span class="fa fa-info-circle"></span> Deskripsi</span><span class="text-slate-600 font-medium">' + (data || '-') + '</span>';
                  }
                  return data;
                }
              },
              {
                data: 3,
                className: "col-date text-center",
                render: function(data, type, row) {
                  if (type === 'display') {
                    return '<span class="mobile-only mobile-label"><span class="fa fa-calendar"></span> Tanggal Mulai</span><span class="text-slate-500 text-xs">' + (data || '-') + '</span>';
                  }
                  return data;
                }
              },
              {
                data: 4,
                className: "col-masuk text-center",
                render: function(data, type, row) {
                  if (type === 'display') {
                    return '<span class="mobile-only mobile-label"><span class="fa fa-sign-in"></span> Peserta Masuk</span><span class="font-bold text-sky-600">' + (data || '0') + '</span>';
                  }
                  return data;
                }
              },
              {
                data: 5,
                className: "col-selesai text-center",
                render: function(data, type, row) {
                  if (type === 'display') {
                    return '<span class="mobile-only mobile-label"><span class="fa fa-check-circle"></span> Peserta Selesai</span><span class="font-bold text-emerald-600">' + (data || '0') + '</span>';
                  }
                  return data;
                }
              },
              {
                data: 6,
                className: "col-active text-center",
                render: function(data, type, row) {
                  var chk = '<input type="checkbox" class="w-5 h-5 accent-sky-500" disabled ' +
                         (data == "YES" ? 'checked' : '') +
                         '>';
                  if (type === 'display') {
                    return '<span class="mobile-only mobile-label"><span class="fa fa-toggle-on"></span> Status Aktif</span><div class="inline-block">' + chk + '</div>';
                  }
                  return chk;
                }
              },
              {
                data: 7,
                className: "col-action text-center",
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                  if (type === 'display') {
                    return '<span class="mobile-only mobile-label"><span class="fa fa-cog"></span> Action</span><div class="inline-block">' + data + '</div>';
                  }
                  return data;
                }
              }
            ],
            columnDefs: [{
              targets: 0,
              render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
              }
            }],
            language: {
              search: '',
              searchPlaceholder: 'Search...',
              lengthMenu: 'Show _MENU_ entries',
              info: 'Showing _START_ to _END_ of _TOTAL_ entries',
              paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
              }
            },
            dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
              "<'row'<'col-sm-12'tr>>" +
              "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            drawCallback: function() {
              Alpine.initTree(document.querySelector('#classroomTable tbody'));
            }
          });

          // Mobile accordion toggle
          $(document).off('click', '#classroomTable tbody tr td.col-name').on('click', '#classroomTable tbody tr td.col-name', function(e) {
            if (window.innerWidth > 768) return;
            if ($(e.target).closest('a, button, input, select, textarea').length && !$(e.target).hasClass('mobile-toggle-btn')) return;
            var $row = $(this).closest('tr');
            $row.toggleClass('is-expanded');
          });
        },

        filterTab: function(status) {
          this.activeTab = status;
          if (this.table) {
            this.table.ajax.reload(null, false);
          }
        },

        viewUser: function(userID) {
          var self = this;
          fetch('<?= base_url('User/get_user_detail') ?>/' + userID)
            .then(function(response) {
              return response.json();
            })
            .then(function(data) {
              if (data.status === 'success') {
                var user = data.data;
                self.userDetailContent = '<div class="space-y-4">' +
                  '<div class="grid grid-cols-2 gap-4">' +
                  '<div><span class="text-zinc-500 text-xs">Username:</span> <span class="font-bold">' + user.username + '</span></div>' +
                  '<div><span class="text-zinc-500 text-xs">Position:</span> <span class="font-bold">' + user.Position + '</span></div>' +
                  '<div><span class="text-zinc-500 text-xs">Name:</span> <span class="font-bold">' + user.employee_name + '</span></div>' +
                  '<div><span class="text-zinc-500 text-xs">Email:</span> <span class="font-bold">' + (user.email || '-') + '</span></div>' +
                  '<div><span class="text-zinc-500 text-xs">NIP:</span> <span class="font-bold">' + (user.nip || '-') + '</span></div>' +
                  '<div><span class="text-zinc-500 text-xs">Phone:</span> <span class="font-bold">' + (user.phone || '-') + '</span></div>' +
                  '</div>' +
                  '</div>';
                self.showUserModal = true;
              }
            });
        }
      };
    }

    // Global functions for legacy compatibility
    function confirmation(classID) {
      if (confirm('Are you sure you want to delete this classroom?')) {
        window.location.href = '<?= base_url('Classroom/delete?classID=') ?>' + classID;
      }
    }

    function resetName(classID) {
      if (confirm('Are you sure you want to reset all user names in this classroom?')) {
        window.location.href = '<?= base_url('Classroom/reset?classID=') ?>' + classID;
      }
    }

    function clearResponse(classID) {
      if (confirm('Are you sure you want to clear all responses in this classroom?')) {
        window.location.href = '<?= base_url('Classroom/clear?classID=') ?>' + classID;
      }
    }

    function clearRecordings(classID) {
      if (confirm('Are you sure you want to clear all recordings in this classroom?')) {
        window.location.href = '<?= base_url('Classroom/clear_recording?classID=') ?>' + classID;
      }
    }
  </script>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/project.js"></script>
  <div class="bootstrap-stuff">
    <?php include "includes/popup_class3.php"; ?>
    <?php include "includes/class/popup_rule.php"; ?>
    <?php include "includes/class/popup_recaps.php"; ?>
    <?php include "includes/class/popup_get.php"; ?>
    <?php include "includes/class/popup_special_get.php"; ?>
  </div>

  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>
</body>

</html>