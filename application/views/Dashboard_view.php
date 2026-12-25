<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Dashboard Progress</title>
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

    table.progress-table {
      border-collapse: separate !important;
      border-spacing: 0 8px !important;
      width: 100% !important;
    }

    table.progress-table thead th {
      background: transparent !important;
      border: none !important;
      border-bottom: none !important;
      padding: 8px 12px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
      white-space: nowrap !important;
    }

    table.progress-table thead th.sorting::after,
    table.progress-table thead th.sorting_asc::after,
    table.progress-table thead th.sorting_desc::after {
      opacity: 0.35 !important;
    }

    table.progress-table tbody tr {
      background: white !important;
    }

    table.progress-table tbody tr.odd {
      background: white !important;
    }

    table.progress-table tbody tr.even {
      background: white !important;
    }

    table.progress-table tbody tr:hover {
      background: #f0f9ff !important;
    }

    table.progress-table tbody td {
      border: none !important;
      padding: 10px 12px !important;
      font-size: 12px !important;
      font-weight: 700 !important;
      color: #737373 !important;
      vertical-align: middle !important;
      white-space: nowrap !important;
    }

    table.progress-table tbody tr td:first-child {
      border-top-left-radius: 16px !important;
      border-bottom-left-radius: 16px !important;
    }

    table.progress-table tbody tr td:last-child {
      border-top-right-radius: 16px !important;
      border-bottom-right-radius: 16px !important;
    }

    table.progress-table.no-footer {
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

    /* Timeline horizontal scroll */
    .timeline-scroll::-webkit-scrollbar {
      height: 4px;
    }

    .timeline-scroll::-webkit-scrollbar-track {
      background: transparent;
    }

    .timeline-scroll::-webkit-scrollbar-thumb {
      background: #d4d4d8;
      border-radius: 4px;
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'dashboard'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <!-- Dashboard Progress Banner -->
      <div class="relative rounded-[20px] overflow-hidden mb-6 
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]" style="box-shadow: 0px 4px 5.5px rgba(0, 0, 0, 0.13);border-radius: 20px;">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-8">
           <h2 class="text-white text-xl font-bold">Dashboard Progress</h2>
        </div>
        <!-- <div class="absolute right-0 top-0 h-full w-1/2 hidden lg:flex items-center justify-end">
          <img src="<?php echo base_url(); ?>dist/img/login_illustration.svg" alt="" class="h-64 w-auto object-contain opacity-30">
        </div> -->
      </div>

      <?php if (isset($classroom) && $classroom): ?>
        <?php
        $classNm = $classroom->classNm;
        $exams = isset($exams) ? $exams : array();
        $users = isset($users) ? $users : array();
        $responses = isset($responses) ? $responses : array();
        ?>

        <!-- Timeline Assessment Room -->
        <div class="bg-zinc-100 rounded-[20px] p-6 mb-6">
          <div class="flex items-center gap-2 mb-6">
            <svg class="w-7 h-7 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="12" r="10" />
              <path d="M12 6v6l4 2" />
            </svg>
            <div>
              <div class="text-sky-400 text-xs">Timeline Assessment Room</div>
              <div class="text-sky-400 text-xl font-bold">"<?php echo $classNm; ?>"</div>
            </div>
          </div>

          <!-- White card for timeline -->
          <div class="bg-white rounded-2xl p-6">
            <?php if (count($exams) > 0): ?>
              <div class="relative">
                <!-- Navigation arrows -->
                <button onclick="document.getElementById('timelineTrack').scrollBy({left:-200,behavior:'smooth'})"
                  class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 w-7 h-7 bg-sky-400 rounded-full flex items-center justify-center text-white hover:bg-sky-500 transition">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11 2L5 8l6 6" />
                  </svg>
                </button>

                <!-- Timeline line -->
                <div class="border-t-2 border-gray-200 absolute top-[22px] left-[44px] right-[44px]"></div>

                <div id="timelineTrack" class="flex gap-[102px] overflow-x-auto timeline-scroll pb-4 px-6 relative" style="scroll-behavior:smooth">
                  <?php $seq = 0;
                  foreach ($exams as $idx => $exam): $seq++; ?>
                    <?php
                    // Check if any user has completed this exam
                    $has_response = false;
                    foreach ($users as $u) {
                      if (isset($responses[$u->userID][$exam->examID])) {
                        $has_response = true;
                        break;
                      }
                    }
                    $active = $has_response;
                    ?>
                    <div class="flex flex-col items-center flex-shrink-0" style="min-width:44px">
                      <!-- Circle -->
                      <div class="w-11 h-11 rounded-full flex items-center justify-center z-10 relative
                  <?php echo $active ? 'bg-cyan-600 border-2 border-sky-400' : 'bg-neutral-200 border-2 border-zinc-400'; ?>">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75" />
                        </svg>
                      </div>
                      <!-- Name -->
                      <div class="text-neutral-400 text-xs font-bold mt-2 text-center whitespace-nowrap">
                        <?php echo isset($exam->examTitle) ? $exam->examTitle : 'Stop Gap ' . $seq; ?>
                      </div>
                      <!-- Badge -->
                      <div class="h-4 px-2 rounded-[5px] mt-1 flex items-center gap-1
                  <?php echo $active ? 'bg-green-700' : 'bg-zinc-400'; ?>">
                        <svg class="w-2.5 h-2 text-white flex-shrink-0" fill="currentColor" viewBox="0 0 10 8">
                          <path d="M3.5 6.5L1.5 4.5l0.7-0.7L3.5 5.1l3.3-3.3 0.7 0.7z" />
                        </svg>
                        <span class="text-white text-[10px]">Open</span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>

                <button onclick="document.getElementById('timelineTrack').scrollBy({left:200,behavior:'smooth'})"
                  class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 w-7 h-7 bg-black rounded-full flex items-center justify-center text-white hover:bg-gray-800 transition">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M5 2l6 6-6 6" />
                  </svg>
                </button>
              </div>
            <?php else: ?>
              <div class="text-center py-8 text-neutral-400 text-sm">Belum ada exam di classroom ini</div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Tabel Progress Assessment Room -->
        <div class="bg-zinc-100 rounded-[20px] p-6">
          <div class="flex items-center gap-2 mb-6">
            <svg class="w-10 h-10 text-sky-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M10.875 12h2.25m-2.25 0c-.621 0-1.125.504-1.125 1.125M13.125 12c.621 0 1.125.504 1.125 1.125m-2.25 0c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125" />
            </svg>
            <div>
              <div class="text-sky-400 text-xs">Tabel Progress Assessment Room</div>
              <div class="text-sky-400 text-xl font-bold">"<?php echo $classNm; ?>"</div>
            </div>
          </div>

          <?php if (count($exams) > 0 && count($users) > 0): ?>
            <div class="bg-white rounded-2xl p-4 overflow-x-auto">
              <table id="progressTable" class="progress-table" style="width:100%">
                <thead>
                  <tr>
                    <th style="width:50px">No.</th>
                    <th>Nama User</th>
                    <?php $seq = 0;
                    foreach ($exams as $exam): $seq++; ?>
                      <th><?php echo isset($exam->examTitle) ? $exam->examTitle : 'Stop Gap ' . $seq; ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php $i = 0;
                  foreach ($users as $user): $i++; ?>
                    <tr>
                      <td class="text-center"><?php echo $i; ?></td>
                      <td><?php echo $user->employee_name; ?></td>
                      <?php foreach ($exams as $exam): ?>
                        <td>
                          <?php if (isset($responses[$user->userID][$exam->examID])): ?>
                            <?php
                            $resp = $responses[$user->userID][$exam->examID];
                            $time_spent = '-';
                            if (isset($resp->startDt) && isset($resp->endDt) && !empty($resp->endDt)) {
                              $diff = strtotime($resp->endDt) - strtotime($resp->startDt);
                              $h = floor($diff / 3600);
                              $m = floor(($diff % 3600) / 60);
                              $s = $diff % 60;
                              $time_spent = sprintf('%02d:%02d:%02d', $h, $m, $s);
                            }
                            $dur_label = isset($exam->durationNm) ? $exam->durationNm : '00:00:00';
                            ?>
                            <div class="flex flex-col gap-0.5">
                              <div class="w-24 h-7 bg-zinc-400 rounded-none flex items-center justify-center">
                                <span class="text-white text-xs font-bold"><?php echo $dur_label; ?></span>
                              </div>
                              <div class="w-24 h-7 bg-sky-500 rounded-none flex items-center justify-center">
                                <span class="text-white text-xs font-bold"><?php echo $time_spent; ?></span>
                              </div>
                            </div>
                          <?php else: ?>
                            <div class="flex flex-col gap-0.5">
                              <div class="w-24 h-7 bg-zinc-400 rounded-none flex items-center justify-center">
                                <span class="text-white text-xs font-bold">00:00:00</span>
                              </div>
                              <div class="w-24 h-7 bg-zinc-400 rounded-none flex items-center justify-center">
                                <span class="text-white text-xs font-bold">00:00:00</span>
                              </div>
                            </div>
                          <?php endif; ?>
                        </td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="text-center py-12 text-neutral-400 text-sm">Belum ada data progress</div>
          <?php endif; ?>
        </div>

      <?php else: ?>
        <div class="bg-zinc-100 rounded-[20px] p-12 text-center">
          <p class="text-neutral-400 text-sm">Classroom tidak ditemukan</p>
          <a href="<?php echo base_url(); ?>home" class="text-sky-400 text-sm font-bold mt-2 inline-block">Kembali ke Dashboard</a>
        </div>
      <?php endif; ?>

    </div>
  </main>

  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>

  <!-- DataTables -->
  <script src="<?php echo base_url(); ?>plugins/datatables.net/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
      if ($('#progressTable').length && $('#progressTable tbody tr').length > 0) {
        $('#progressTable').DataTable({
          pageLength: 10,
          order: [],
          columnDefs: [{
            orderable: false,
            targets: 0
          }],
          language: {
            search: "",
            searchPlaceholder: "Cari...",
            zeroRecords: "Tidak ada data ditemukan",
            emptyTable: "Belum ada data progress",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            paginate: {
              previous: "‹",
              next: "›"
            }
          },
          dom: '<"flex justify-between items-center mb-3"<"text-xs text-neutral-500"l><"dataTables_filter"f>>rt<"flex justify-between items-center mt-4"<"dataTables_info"i><"dataTables_paginate"p>>',
          scrollX: true,
          drawCallback: function() {
            var api = this.api();
            api.column(0, {
              search: 'applied',
              order: 'applied'
            }).nodes().each(function(cell, i) {
              cell.innerHTML = i + 1;
            });
          }
        });
      }
    });
  </script>
</body>

</html>