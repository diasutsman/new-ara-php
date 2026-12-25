<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Organisasi</title>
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

    /* Checkbox styling */
    .custom-checkbox {
      width: 16px;
      height: 16px;
      border-radius: 4px;
      border: 1px solid #d1d5db;
      appearance: none;
      -webkit-appearance: none;
      outline: none;
      cursor: not-allowed;
      position: relative;
      background-color: #f3f4f6;
    }
    .custom-checkbox:checked {
      background-color: #0ea5e9;
      border-color: #0ea5e9;
    }
    .custom-checkbox:checked::after {
      content: '';
      position: absolute;
      left: 4px;
      top: 1px;
      width: 5px;
      height: 10px;
      border: solid white;
      border-width: 0 2px 2px 0;
      transform: rotate(45deg);
    }
    
    /* Action buttons */
    .btn-action {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      transition: all 0.2s;
      border: none;
      cursor: pointer;
    }
    .btn-update {
      background-color: #f0f9ff;
      color: #0284c7;
    }
    .btn-update:hover {
      background-color: #e0f2fe;
      color: #0369a1;
    }
    .btn-delete {
      background-color: #fef2f2;
      color: #dc2626;
    }
    .btn-delete:hover {
      background-color: #fee2e2;
      color: #b91c1c;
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

      table.classroom-table tbody tr.is-expanded td.col-id,
      table.classroom-table tbody tr.is-expanded td.col-periode,
      table.classroom-table tbody tr.is-expanded td.col-job,
      table.classroom-table tbody tr.is-expanded td.col-room,
      table.classroom-table tbody tr.is-expanded td.col-active,
      table.classroom-table tbody tr.is-expanded td.col-date,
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

<body class="bg-white antialiased" x-data="contractApp()">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'contract'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url(); ?>dist/img/bg-banner-all.png" alt="" class="w-full h-full object-cover object-center" onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-6 sm:p-8">
          <h2 class="text-white text-xl font-bold">Data Organisasi</h2>
        </div>
      </div>

      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">

        <div class="flex flex-wrap items-center gap-3 mb-6">
          <div class="flex-1"></div>

          <a href="<?= base_url('Contract/add_type_view') ?>"
            class="flex items-center gap-2 h-12 px-6 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity"
            style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">

            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M22.1667 3.5H5.83333C4.55 3.5 3.5 4.55 3.5 5.83333V22.1667C3.5 23.45 4.55 24.5 5.83333 24.5H22.1667C23.45 24.5 24.5 23.45 24.5 22.1667V5.83333C24.5 4.55 23.45 3.5 22.1667 3.5ZM9.33333 19.8333C8.69167 19.8333 8.16667 19.3083 8.16667 18.6667V12.8333C8.16667 12.1917 8.69167 11.6667 9.33333 11.6667C9.975 11.6667 10.5 12.1917 10.5 12.8333V18.6667C10.5 19.3083 9.975 19.8333 9.33333 19.8333ZM14 19.8333C13.3583 19.8333 12.8333 19.3083 12.8333 18.6667V9.33333C12.8333 8.69167 13.3583 8.16667 14 8.16667C14.6417 8.16667 15.1667 8.69167 15.1667 9.33333V18.6667C15.1667 19.3083 14.6417 19.8333 14 19.8333ZM18.6667 19.8333C18.025 19.8333 17.5 19.3083 17.5 18.6667V16.3333C17.5 15.6917 18.025 15.1667 18.6667 15.1667C19.3083 15.1667 19.8333 15.6917 19.8333 16.3333V18.6667C19.8333 19.3083 19.3083 19.8333 18.6667 19.8333Z" fill="white" />
            </svg>
            Add New
          </a>
        </div>

        <form id="contractView" method="POST" action="<?= base_url('Contract') ?>">
          <input type="hidden" name="action" id="action">

          <div class="bg-white rounded-2xl p-4 min-w-0 max-w-full">
            <div class="ara-table-scroll-x">
            <table id="ContractTable" class="table table-bordered table-hover classroom-table">
              <thead>
                <tr>
                  <th width="30px">No.</th>
                  <th width="185px">ID Organisasi</th>
                  <th width="190px">Organisasi</th>
                  <th width="185px">Periode</th>
                  <th>Job Desc</th>
                  <th width="200px">Assessment Room</th>
                  <th width="70px" class="text-center">Aktif?</th>
                  <th width="120px">Tgl Buat</th>
                  <th width="140px" class="text-center">Action</th>
                </tr>
              </thead>

              <tbody>
                <?php
                $i = 0;
                foreach ($view_type as $value) {
                  $i++;
                ?>
                  <tr class="contract-row">
                    <td align="center" class="col-no"><?= $i ?></td>
                    <td class="col-id">
                      <span class="mobile-only mobile-label"><span class="fa fa-tag"></span> ID Organisasi</span>
                      <span class="font-mono text-xs text-slate-700"><?= htmlspecialchars($value->contract_no ?? '') ?></span>
                    </td>
                    <td class="col-name">
                      <div class="mobile-row-head">
                        <span class="mobile-only mobile-num-badge">#<?= $i ?></span>
                        <div class="class-name">
                          <span class="font-bold text-slate-800"><?= htmlspecialchars($value->nama_organisasi ?? '') ?></span>
                          <?php if (!empty($value->contract_no)) { ?>
                            <div class="mobile-only text-xs text-slate-500 font-normal mt-0.5">(<?= htmlspecialchars($value->contract_no) ?>)</div>
                          <?php } ?>
                        </div>
                        <button type="button" class="mobile-only mobile-toggle-btn" aria-label="Buka/Tutup Detail" tabindex="-1">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                      </div>
                    </td>

                    <td align="center" class="col-periode">
                      <span class="mobile-only mobile-label"><span class="fa fa-calendar"></span> Periode</span>
                      <span class="text-slate-600 text-xs">
                        <?php if ($value->startDt != "" && $value->endDt != "") { ?>
                          <?= !empty($value->startDt) ? date('d M Y', strtotime($value->startDt)) : '-' ?> - 
                          <?= !empty($value->endDt) ? date('d M Y', strtotime($value->endDt)) : '-' ?>
                        <?php } else echo "-"; ?>
                      </span>
                    </td>
                    <td class="col-job">
                      <span class="mobile-only mobile-label"><span class="fa fa-briefcase"></span> Job Desc</span>
                      <span class="text-slate-600 font-medium"><?= htmlspecialchars($value->job_desc ?? '-') ?></span>
                    </td>
                    <td class="col-room">
                      <span class="mobile-only mobile-label"><span class="fa fa-users"></span> Room</span>
                      <span class="text-slate-600 font-medium"><?= htmlspecialchars($value->classNm ?? '-') ?></span>
                    </td>
                    <td align="center" class="col-active">
                      <span class="mobile-only mobile-label"><span class="fa fa-toggle-on"></span> Status Aktif</span>
                      <div class="inline-block">
                        <input type="checkbox"
                               class="custom-checkbox"
                               disabled
                               <?= $value->active == 1 ? 'checked' : '' ?>>
                      </div>
                    </td>

                    <td align="center" class="col-date">
                      <span class="mobile-only mobile-label"><span class="fa fa-clock-o"></span> Tgl Buat</span>
                      <span class="text-slate-500 text-xs"><?= !empty($value->last_update) ? date('d M Y H:i', strtotime($value->last_update)) : '-' ?></span>
                    </td>

                    <td class="col-action">
                      <span class="mobile-only mobile-label"><span class="fa fa-cog"></span> Action</span>
                      <div class="flex gap-2 justify-end sm:justify-start">
                        <a href="<?= base_url(); ?>Contract/update?contractID=<?= $value->contractID ?>"
                           class="btn-action btn-update">
                          Update
                        </a>

                        <?php if ($value->contract_no != '-') { ?>
                          <button type="button"
                                  onclick="confirmation('<?= $value->contractID ?>')"
                                  class="btn-action btn-delete">
                            Delete
                          </button>
                        <?php } ?>
                      </div>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
            </div>
          </div>
        </form>

      </div>
    </div>
  </main>

  <?php include "includes/footer3.php" ?>

  <script>
    function contractApp() {
      return {
        table: null,
        sidebarOpen: window.innerWidth >= 1024,

        init: function() {
          this.initDataTable();
        },

        initDataTable: function() {
          this.table = $('#ContractTable').DataTable({
            responsive: false,
            order: [],
            columnDefs: [{
              targets: [8],
              orderable: false,
              searchable: false
            }],
            language: {
              search: '',
              searchPlaceholder: 'Cari kontrak...',
              lengthMenu: 'Tampilkan _MENU_ data',
              info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
              paginate: {
                first: 'Awal',
                last: 'Akhir',
                next: 'Next',
                previous: 'Previous'
              }
            },
            dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                 "<'row'<'col-sm-12'tr>>" +
                 "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            drawCallback: function() {
              var api = this.api();
              api.column(0, { search: 'applied', order: 'applied' }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
                $(cell).closest('tr').find('.mobile-num-badge').text('#' + (i + 1));
              });
            }
          });

          // Mobile accordion toggle
          $(document).off('click', '#ContractTable tbody tr td.col-name').on('click', '#ContractTable tbody tr td.col-name', function(e) {
            if (window.innerWidth > 768) return;
            if ($(e.target).closest('a, button, input, select, textarea').length && !$(e.target).hasClass('mobile-toggle-btn')) return;
            var $row = $(this).closest('tr');
            $row.toggleClass('is-expanded');
          });
        }
      };
    }

    function confirmation(contractID) {
      if (confirm('Yakin ingin menghapus kontrak ini?')) {
        window.location.href = "<?= base_url('Contract/delete?contractID=') ?>" + contractID;
      }
    }
  </script>

</body>

</html>
