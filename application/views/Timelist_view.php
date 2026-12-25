<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Daftar Assessment</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .timeline-page .page-shell {
      background: #f4f4f5;
      border-radius: 20px;
      padding: 24px;
      margin-bottom: 24px;
    }

    .timeline-page .page-card {
      background: #ffffff;
      border: 1px solid #eef2f7;
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
      padding: 22px;
    }

    .timeline-page .card-top {
      align-items: center;
      display: flex;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 18px;
      flex-wrap: wrap;
    }

    .timeline-page .card-title {
      align-items: center;
      color: #27272a;
      display: flex;
      font-size: 16px;
      font-weight: 900;
      gap: 10px;
      margin: 0;
    }

    .timeline-page .card-title .fa {
      align-items: center;
      background: #e0f2fe;
      border-radius: 10px;
      color: #0284c7;
      display: inline-flex;
      height: 34px;
      justify-content: center;
      width: 34px;
    }

    .timeline-page .table-wrap {
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      overflow-x: auto;
      width: 100%;
    }

    .timeline-page .table-wrap::-webkit-scrollbar {
      height: 8px;
    }

    .timeline-page .table-wrap::-webkit-scrollbar-track {
      background: #f4f4f5;
      border-radius: 999px;
    }

    .timeline-page .table-wrap::-webkit-scrollbar-thumb {
      background: #bae6fd;
      border-radius: 999px;
    }

    .timeline-page table.assessment-table {
      border: 0 !important;
      border-collapse: separate !important;
      border-spacing: 0 !important;
      margin: 0 !important;
      min-width: 980px;
      width: 100% !important;
    }

    .timeline-page table.assessment-table thead th {
      background: #f8fafc !important;
      border: 0 !important;
      border-bottom: 1px solid #e5e7eb !important;
      color: #475569 !important;
      font-size: 12px !important;
      font-weight: 900 !important;
      padding: 13px 14px !important;
      vertical-align: middle !important;
      white-space: nowrap !important;
    }

    .timeline-page table.assessment-table tbody td {
      background: #ffffff !important;
      border: 0 !important;
      border-bottom: 1px solid #eef2f7 !important;
      color: #52525b !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      line-height: 1.5;
      padding: 14px !important;
      vertical-align: middle !important;
    }

    .timeline-page table.assessment-table tbody tr:hover td {
      background: #f0f9ff !important;
    }

    .timeline-page .class-name {
      color: #111827;
      display: block;
      font-size: 13px;
      font-weight: 900;
      white-space: normal;
    }

    .timeline-page .class-desc {
      color: #71717a;
      display: -webkit-box;
      font-size: 12px;
      font-weight: 600;
      line-height: 1.55;
      max-width: 520px;
      overflow: hidden;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      white-space: normal;
    }

    .timeline-page .date-badge {
      background: #f8fafc;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      color: #475569;
      display: inline-flex;
      font-size: 11px;
      font-weight: 800;
      padding: 7px 9px;
      white-space: nowrap;
    }

    .timeline-page .action-group {
      align-items: center;
      display: flex;
      gap: 8px;
      justify-content: center;
      white-space: nowrap;
    }

    .timeline-page .btn-icon {
      align-items: center;
      background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(1, 167, 230, .22);
      color: #ffffff !important;
      display: inline-flex;
      height: 36px;
      justify-content: center;
      text-decoration: none !important;
      transition: all .2s ease;
      width: 36px;
    }

    .timeline-page .btn-icon:hover,
    .timeline-page .btn-dashboard:hover {
      opacity: .9;
      transform: translateY(-1px);
    }

    .timeline-page .btn-dashboard {
      align-items: center;
      background: linear-gradient(90deg, #facc15 0%, #f59e0b 100%);
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(245, 158, 11, .2);
      color: #ffffff !important;
      display: inline-flex;
      font-size: 12px;
      font-weight: 900;
      gap: 6px;
      min-height: 36px;
      padding: 8px 12px;
      text-decoration: none !important;
      transition: all .2s ease;
    }

    /* DataTables modern */
    .timeline-page .dataTables_wrapper {
      width: 100%;
      max-width: 100%;
      min-width: 0;
    }

    .timeline-page .dataTables_wrapper .dataTables_length {
      color: #71717a;
      float: left;
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 14px;
    }

    .timeline-page .dataTables_wrapper .dataTables_length select {
      background: #f8fafc;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      color: #52525b;
      height: 34px;
      margin: 0 8px;
      outline: none;
      padding: 5px 10px;
    }

    .timeline-page .dataTables_wrapper .dataTables_filter {
      float: right;
      margin-bottom: 14px;
      text-align: right;
    }

    .timeline-page .dataTables_wrapper .dataTables_filter label {
      align-items: center;
      color: #71717a;
      display: inline-flex;
      font-size: 12px;
      font-weight: 700;
      gap: 8px;
      margin: 0;
    }

    .timeline-page .dataTables_wrapper .dataTables_filter input {
      background: #f8fafc !important;
      border: 1px solid #e5e7eb !important;
      border-radius: 12px !important;
      box-shadow: none !important;
      color: #111827 !important;
      font-size: 12px !important;
      height: 36px !important;
      margin-left: 0 !important;
      outline: none !important;
      padding: 8px 12px !important;
      width: 250px !important;
    }

    .timeline-page .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #00aef0 !important;
      box-shadow: 0 0 0 3px rgba(0,174,240,.14) !important;
    }

    .timeline-page .dataTables_wrapper .dataTables_info {
      color: #71717a;
      font-size: 12px;
      font-weight: 700;
      padding-top: 14px;
    }

    .timeline-page .dataTables_wrapper .dataTables_paginate {
      padding-top: 10px;
    }

    .timeline-page .dataTables_wrapper .dataTables_paginate .paginate_button {
      background: #ffffff !important;
      border: 1px solid #e5e7eb !important;
      border-radius: 10px !important;
      color: #52525b !important;
      font-size: 12px !important;
      font-weight: 800 !important;
      margin: 0 3px !important;
      padding: 6px 11px !important;
    }

    .timeline-page .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%) !important;
      border-color: #01A7E6 !important;
      color: #ffffff !important;
    }

    .timeline-page .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #f0f9ff !important;
      border-color: #bae6fd !important;
      color: #0284c7 !important;
    }

    .timeline-page table.dataTable.no-footer {
      border-bottom: 0 !important;
    }

    /* Mobile-only elements hidden on desktop */
    .timeline-page .mobile-only {
      display: none !important;
    }

    @media (max-width: 768px) {
      .timeline-page .page-shell {
        padding: 0;
        background: transparent;
      }

      .timeline-page .page-card {
        padding: 14px 12px;
        border-radius: 20px;
      }

      .timeline-page .card-top {
        margin-bottom: 12px;
      }

      .timeline-page .card-title {
        font-size: 15px;
      }

      .timeline-page .mobile-only {
        display: inline-flex !important;
      }

      .timeline-page .table-wrap {
        border: none !important;
        border-radius: 0 !important;
        overflow: visible !important;
        background: transparent !important;
      }

      .timeline-page table.assessment-table {
        min-width: 0 !important;
        width: 100% !important;
        display: block !important;
        border: 0 !important;
      }

      .timeline-page table.assessment-table thead {
        display: none !important;
      }

      .timeline-page table.assessment-table tbody {
        display: block !important;
        width: 100% !important;
      }

      .timeline-page table.assessment-table tbody tr.timeline-row {
        display: block !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05) !important;
        margin-bottom: 12px !important;
        overflow: hidden !important;
        transition: all 0.22s ease !important;
      }

      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded {
        border-color: #38bdf8 !important;
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.12) !important;
      }

      /* On mobile, collapse all td by default */
      .timeline-page table.assessment-table tbody tr.timeline-row td {
        display: none !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
      }

      /* Accordion Header Row */
      .timeline-page table.assessment-table tbody tr.timeline-row td.col-name {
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

      .timeline-page .mobile-row-head {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 10px;
        width: 100% !important;
      }

      .timeline-page .mobile-num-badge {
        background: #e0f2fe;
        color: #0284c7;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 8px;
        border-radius: 8px;
        flex-shrink: 0;
      }

      .timeline-page .mobile-row-head .class-name {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.4;
        flex: 1 1 auto;
        min-width: 0;
        word-break: break-word;
        white-space: normal !important;
      }

      .timeline-page .mobile-toggle-btn {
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

      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded .mobile-toggle-btn {
        transform: rotate(180deg);
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
      }

      .timeline-page table.assessment-table tbody tr td.dataTables_empty {
        display: block !important;
        text-align: center !important;
        padding: 24px 14px !important;
        background: #ffffff !important;
        border-radius: 16px !important;
        border: 1px dashed #cbd5e1 !important;
        color: #94a3b8 !important;
      }

      /* Expanded State */
      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded td.col-desc,
      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded td.col-start,
      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded td.col-end {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px !important;
        background: #f8fafc !important;
        border: 0 !important;
        border-top: 1px dashed #e2e8f0 !important;
      }

      .timeline-page .mobile-label {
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

      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded td.col-desc .class-desc {
        text-align: right;
        max-width: 65%;
        font-size: 12px;
        color: #334155;
      }

      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded td.col-action {
        display: block !important;
        padding: 12px 14px !important;
        background: #ffffff !important;
        border: 0 !important;
        border-top: 1px solid #e2e8f0 !important;
      }

      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded td.col-action .action-group {
        display: block !important;
        width: 100% !important;
      }

      .timeline-page table.assessment-table tbody tr.timeline-row.is-expanded td.col-action .btn-dashboard {
        width: 100% !important;
        min-height: 44px !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 12px !important;
        background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%) !important;
        box-shadow: 0 4px 12px rgba(1, 167, 230, 0.25) !important;
      }

      /* Search & Length Filter Mobile Styling */
      .timeline-page .dataTables_wrapper .dataTables_length,
      .timeline-page .dataTables_wrapper .dataTables_filter {
        float: none !important;
        text-align: left !important;
        margin-bottom: 12px !important;
      }

      .timeline-page .dataTables_wrapper .dataTables_filter label {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 6px !important;
        width: 100% !important;
      }

      .timeline-page .dataTables_wrapper .dataTables_filter input {
        width: 100% !important;
        box-sizing: border-box !important;
        border-radius: 12px !important;
        min-height: 42px !important;
        padding: 8px 14px !important;
      }

      .timeline-page .dataTables_wrapper .dataTables_info,
      .timeline-page .dataTables_wrapper .dataTables_paginate {
        float: none !important;
        text-align: center !important;
      }
    }
  </style>
</head>

<body class="timeline-page bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'timeline'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen transition-all duration-300" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-8">
          <h2 class="text-white text-xl font-bold">Daftar Ruang Assessment</h2>
          <p class="text-white/90 text-xs font-semibold mt-1">Pilih ruang assessment untuk melihat dashboard dan timeline</p>
        </div>
      </div>

      <form id="productView" method="POST" action="<?php echo base_url() ?>Project">
        <input type="hidden" name="action" id="action">

        <div class="page-shell">
          <div class="page-card">
            <div class="card-top">
              <h3 class="card-title">
                <span class="fa fa-list"></span>
                Tabel Ruang Assessment
              </h3>
            </div>

            <div class="table-wrap">
              <table id="ProductTable" class="table assessment-table">
                <thead>
                  <tr>
                    <th class="text-center" width="55px">No.</th>
                    <th width="280px">Nama Kelas</th>
                    <th>Deskripsi</th>
                    <th width="145px">Tgl Mulai</th>
                    <th width="145px">Tgl Selesai</th>
                    <th width="145px" class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $i = 0;
                    foreach ($view_certif as $key => $value) {
                      $i++;
                  ?>
                    <tr class="timeline-row">
                      <td class="col-num" align="center"><?php echo $i ?>.</td>
                      <td class="col-name">
                        <div class="mobile-row-head">
                          <span class="mobile-only mobile-num-badge">#<?php echo $i; ?></span>
                          <span class="class-name"><?php echo $value->classNm ?></span>
                          <button type="button" class="mobile-only mobile-toggle-btn" aria-label="Buka/Tutup Detail">
                            <i class="fa fa-chevron-down"></i>
                          </button>
                        </div>
                      </td>
                      <td class="col-desc">
                        <span class="mobile-only mobile-label"><i class="fa fa-info-circle text-sky-500"></i> Deskripsi</span>
                        <span class="class-desc" title="<?php echo htmlspecialchars(strip_tags($value->info)); ?>">
                          <?php echo $value->info ?>
                        </span>
                      </td>
                      <td class="col-start">
                        <span class="mobile-only mobile-label"><i class="fa fa-calendar text-sky-500"></i> Tgl Mulai</span>
                        <span class="date-badge"><?php echo date('d M Y H:i', strtotime($value->startDt)) ?></span>
                      </td>
                      <td class="col-end">
                        <span class="mobile-only mobile-label"><i class="fa fa-flag-checkered text-sky-500"></i> Tgl Selesai</span>
                        <span class="date-badge"><?php echo date('d M Y H:i', strtotime($value->endDt)) ?></span>
                      </td>
                      <td class="col-action text-center">
                        <div class="action-group">
                          <a href="<?php echo base_url(); ?>Timeline/View?d=<?php echo $value->classID ?>"
                            class="btn-dashboard">
                            <span class="fa fa-dashboard"></span>
                            Timeline
                          </a>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </form>

    </div>
  </main>

  <?php include "includes/footer3.php" ?>

  <div class="bootstrap-stuff">
    <?php include "includes/class/popup_rule.php"; ?>
  </div>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/timelist.js"></script>
  <script type="text/javascript">
    $(function() {
      // Toggle accordion on mobile when clicking header or toggle button
      $(document).on('click', '#ProductTable tbody tr.timeline-row td.col-name', function(e) {
        if (window.innerWidth > 768) return;
        if ($(e.target).closest('a').length) return;
        
        var $row = $(this).closest('tr.timeline-row');
        $row.toggleClass('is-expanded');
      });

      // Auto expand first row on mobile for instant visibility
      if (window.innerWidth <= 768) {
        $('#ProductTable tbody tr.timeline-row:first').addClass('is-expanded');
      }
    });
  </script>
</body>
</html>
