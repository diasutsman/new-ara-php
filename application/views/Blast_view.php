<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Blast Message</title>
  <!-- Favicon -->
  <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />

  <!-- Stylesheet -->
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap-2.css">

  <!-- jQuery 2.2.3 (required for Bootstrap 3.3.6) -->
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <!-- Bootstrap 3.3.6 JS (for modals, dropdowns, etc.) -->
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script>
  <!-- DataTables JS -->
  <script src="<?= base_url() ?>plugins/datatables.net/js/jquery.dataTables.min.js"></script>

  <link rel="stylesheet" href="<?= base_url() ?>plugins/datatables/jquery.dataTables.min.css">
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

    /* Fix dropdown visibility */
    .dropdown-menu {
      border-radius: 12px !important;
      padding: 8px !important;
      box-shadow: 0px 10px 35px rgba(0,0,0,0.12) !important;
      border: 1px solid rgba(0,0,0,0.05) !important;
    }
    
    .dropdown-menu > li > a {
      border-radius: 8px !important;
      padding: 8px 16px !important;
      font-size: 12px !important;
      font-weight: 600 !important;
      color: #5A5A5A !important;
    }
    
    .dropdown-menu > li > a:hover {
      background-color: #f4f4f5 !important;
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'blast_message'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <!-- Banner -->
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
          <h2 class="text-white text-xl font-bold">Blast Message</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">

        <!-- Tabs & Action Buttons -->
        <div class="flex flex-wrap items-center gap-3 mb-6">
          <div class="flex-1"></div>

          <!-- Upload Blast Dropdown -->
          <div class="dropdown">
            <button class="flex items-center gap-2 h-12 px-6 bg-gradient-to-r from-orange-400 to-amber-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%);">
              <span class="fa fa-print"></span> Upload Blast
              <span class="caret"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-right">
              <li><a href="javascript:void(0)" class="btNotifEmail">Blast Notif Seleksi (Email)</a></li>
              <li><a href="javascript:void(0)" class="btNotifSMS">Blast Notif Seleksi (SMS)</a></li>
            </ul>
          </div>

          <!-- Add New Button -->
          <a href="<?php echo base_url(); ?>blast/add_blast_view"
            class="flex items-center gap-2 h-12 px-6 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity"
            style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M22.1667 3.5H5.83333C4.55 3.5 3.5 4.55 3.5 5.83333V22.1667C3.5 23.45 4.55 24.5 5.83333 24.5H22.1667C23.45 24.5 24.5 23.45 24.5 22.1667V5.83333C24.5 4.55 23.45 3.5 22.1667 3.5ZM9.33333 19.8333C8.69167 19.8333 8.16667 19.3083 8.16667 18.6667V12.8333C8.16667 12.1917 8.69167 11.6667 9.33333 11.6667C9.975 11.6667 10.5 12.1917 10.5 12.8333V18.6667C10.5 19.3083 9.975 19.8333 9.33333 19.8333ZM14 19.8333C13.3583 19.8333 12.8333 19.3083 12.8333 18.6667V9.33333C12.8333 8.69167 13.3583 8.16667 14 8.16667C14.6417 8.16667 15.1667 8.69167 15.1667 9.33333V18.6667C15.1667 19.3083 14.6417 19.8333 14 19.8333ZM18.6667 19.8333C18.025 19.8333 17.5 19.3083 17.5 18.6667V16.3333C17.5 15.6917 18.025 15.1667 18.6667 15.1667C19.3083 15.1667 19.8333 15.6917 19.8333 16.3333V18.6667C19.8333 19.3083 19.3083 19.8333 18.6667 19.8333Z" fill="white" />
            </svg>
            Add New
          </a>
        </div>

        <!-- DataTable -->
        <div class="bg-white rounded-2xl p-4 min-w-0 max-w-full">
          <div class="ara-table-scroll-x">
          <table id="ProductTable" class="table table-bordered table-hover classroom-table">
            <thead>
              <tr>
                <th width="26px">No.</th>
                <th width="185px">Subject</th>
                <th>Destination</th>
                <th width="130px">Sender</th>
                <th width="100px">Tgl Buat</th>
                <th width="130px">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              foreach ($view_blast as $key =>$value) {
                $i++;
                ?>
                <tr>
                  <td width="32px" align="center"><?php echo $i?></td>
                  <td><?php echo $value->title; ?></td>
                  <td><?php echo $value->destination_text; ?></td>
                  <td><?php echo $value->employee_name; ?></td>
                  <td><?php echo date('d M Y H:i',strtotime($value->last_update)); ?></td>
                  <td>
                    <a href="<?php echo base_url(); ?>blast/update?typeCode=<?php echo $value->blastID; ?>" 
                       class="inline-flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-4 py-2 rounded-lg transition-colors border border-gray-200">
                      Copy Blast
                    </a>
                  </td>
                </tr>
                <?php
              }
              ?>
            </tbody>
          </table>
          </div>
        </div>

      </div>

    </div>
  </main>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/blast.js"></script>
  
  <script>
    $(document).ready(function() {
      // Re-initialize DataTable with the correct DOM structure for Tailwind
      if ($.fn.DataTable.isDataTable('#ProductTable')) {
        $('#ProductTable').DataTable().destroy();
      }
      
      $('#ProductTable').DataTable({
        responsive: true,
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
        columnDefs: [{
          defaultContent: "-",
          targets: "_all",
          orderable: false, 
          targets: [0]
        }]
      });
    });
  </script>

  <div class="bootstrap-stuff">
    <?php include "includes/import-blast-dialog.php";?>
    <?php include "includes/import-sms-dialog.php";?>
  </div>
</body>

</html>
