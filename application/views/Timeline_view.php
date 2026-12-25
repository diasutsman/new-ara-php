<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Dashboard Progress</title>
  <?php include "includes/include_js_css.php"; ?>
  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    }

    [x-cloak] {
      display: none !important;
    }

    .sidebar-link {
      transition: all 0.2s ease;
    }

    .sidebar-link:hover {
      color: #0ea5e9;
    }

    .sidebar-link.active {
      background: linear-gradient(to right, #67e8f9, #0ea5e9);
      color: white;
      border-radius: 16px;
      box-shadow: 0 4px 4px rgba(0, 0, 0, 0.25);
    }

    .sidebar-link.active svg {
      color: white;
    }

    .scrollbar-hide::-webkit-scrollbar {
      display: none;
    }

    .scrollbar-hide {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }


    /* Timeline redesigned */
    .timeline-card {
      background: #f4f4f5;
      border-radius: 20px;
      padding: 24px;
      margin-bottom: 24px;
    }

    .timeline-inner {
      background: #fff;
      border-radius: 18px;
      padding: 22px 26px;
      box-shadow: 0 10px 28px rgba(15,23,42,.05);
      overflow: hidden;
      border: 1px solid #eef2f7;
    }

    .timeline-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 22px;
    }

    .timeline-icon {
      width: 42px;
      height: 42px;
      border-radius: 14px;
      background: #e0f2fe;
      color: #0284c7;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .timeline-subtitle {
      color: #0284c7;
      font-size: 12px;
      font-weight: 800;
      line-height: 1.2;
    }

    .timeline-title {
      color: #0284c7;
      font-size: 20px;
      font-weight: 900;
      line-height: 1.3;
      margin-top: 3px;
    }

    .timeline-wrap {
      position: relative;
      padding: 4px 42px 0;
    }

    .timeline-track {
      display: flex;
      gap: 78px;
      overflow-x: auto;
      scroll-behavior: auto;
      padding: 8px 0 18px;
    }

    .timeline-track::-webkit-scrollbar {
      height: 7px;
    }

    .timeline-track::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 999px;
    }

    .timeline-track::-webkit-scrollbar-thumb {
      background: #7dd3fc;
      border-radius: 999px;
    }

    .timeline-line {
      position: absolute;
      top: 30px;
      left: 74px;
      right: 74px;
      height: 3px;
      background: #e5e7eb;
      border-radius: 999px;
      z-index: 0;
    }

    .timeline-item {
      position: relative;
      z-index: 2;
      flex: 0 0 120px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .timeline-dot {
      width: 46px;
      height: 46px;
      border-radius: 999px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 3px solid;
      font-size: 16px;
    }

    .timeline-dot.complete,
    .timeline-dot.active {
      background: #0891b2;
      border-color: #7dd3fc;
      color: #fff;
    }

    .timeline-dot.active {
      box-shadow: 0 0 0 5px rgba(14, 165, 233, .14);
    }

    .timeline-dot.locked {
      background: #e5e7eb;
      border-color: #a1a1aa;
      color: #fff;
    }

    .timeline-label {
      margin-top: 10px;
      max-width: 120px;
      text-align: center;
      color: #52525b;
      font-size: 11px;
      font-weight: 900;
      line-height: 1.35;
      min-height: 30px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .timeline-badge {
      margin-top: 6px;
      height: 20px;
      padding: 0 8px;
      border-radius: 6px;
      color: #fff;
      font-size: 10px;
      font-weight: 900;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .timeline-badge.open { background: #15803d; }
    .timeline-badge.locked { background: #a1a1aa; }

    .timeline-counts {
      display: flex;
      gap: 5px;
      margin-top: 7px;
      min-height: 24px;
    }

    .timeline-count {
      width: 24px;
      height: 24px;
      border-radius: 999px;
      color: #fff;
      font-size: 11px;
      font-weight: 900;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
    }

    .timeline-count.done { background: #0ea5e9; }
    .timeline-count.progress { background: #f59e0b; }

    .timeline-stopgap {
      margin-top: 8px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      color: #71717a;
      font-size: 10px;
      font-weight: 800;
    }

    .timeline-stopgap input {
      width: 16px;
      height: 16px;
      accent-color: #0891b2;
    }

    .timeline-arrow {
      position: absolute;
      top: 20px;
      z-index: 5;
      width: 30px;
      height: 30px;
      border-radius: 999px;
      border: 0;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: none;
    }

    .timeline-arrow:hover {
      transform: none;
      opacity: .92;
    }

    .timeline-arrow.left { left: 0; background: #38bdf8; }
    .timeline-arrow.right { right: 0; background: #111827; }

    td div { padding: 0px 10px; }

    /* Warna pembeda status waktu */
    .time-duration {
      background: #71717a !important;
      color: #fff !important;
      border: 1px solid #52525b;
    }

    .time-empty {
      background: #e5e7eb !important;
      color: #71717a !important;
      border: 1px solid #d4d4d8;
    }

    .time-started {
      background: #f59e0b !important;
      color: #fff !important;
      border: 1px solid #d97706;
    }

    .time-filled {
      background: #22c55e !important;
      color: #fff !important;
      border: 1px solid #16a34a;
      box-shadow: 0 3px 8px rgba(22, 163, 74, .18);
    }

    .time-disabled {
      background: #ef4444 !important;
      color: #fff !important;
      border: 1px solid #dc2626;
    }

    .time-cell-box {
      min-width: 86px;
      white-space: nowrap;
    }

    .label-elapsed {
      cursor: pointer;
      user-select: none;
      transition: filter .15s ease, transform .15s ease;
    }

    .label-elapsed:hover {
      filter: brightness(.92);
    }

    .label-elapsed:active {
      transform: scale(.98);
    }

    .label-elapsed.is-loading {
      pointer-events: none;
      opacity: .65;
    }

    .time-status-legend {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      align-items: center;
      margin: -8px 0 18px;
      color: #52525b;
      font-size: 11px;
      font-weight: 800;
    }

    .time-status-legend-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .time-status-legend-color {
      width: 12px;
      height: 12px;
      border-radius: 4px;
      display: inline-block;
    }

    .legend-filled { background: #22c55e; }
    .legend-started { background: #f59e0b; }
    .legend-empty { background: #d4d4d8; }
    .legend-disabled { background: #ef4444; }

    /* DataTables layout */
    .progress-table-container {
      width: 100%;
      max-width: 100%;
      min-width: 0;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    #userTable_wrapper {
      width: 100%;
    }

    #userTable_wrapper .dataTables_scroll {
      width: 100%;
      overflow: hidden;
    }

    #userTable_wrapper .dataTables_scrollBody {
      overflow-x: auto !important;
      overflow-y: visible !important;
      padding-bottom: 4px;
    }

    #userTable_wrapper .dataTables_length,
    #userTable_wrapper .dataTables_filter {
      margin-bottom: 16px;
      color: #52525b;
      font-size: 13px;
    }

    #userTable_wrapper .dataTables_filter {
      float: right;
      text-align: right;
    }

    #userTable_wrapper .dataTables_filter label,
    #userTable_wrapper .dataTables_length label {
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
    }

    #userTable_wrapper .dataTables_filter input,
    #userTable_wrapper .dataTables_length select {
      border: 1px solid #d4d4d8;
      background: #fff;
      border-radius: 8px;
      min-height: 38px;
      padding: 7px 10px;
      outline: none;
    }

    #userTable_wrapper .dataTables_filter input:focus,
    #userTable_wrapper .dataTables_length select:focus {
      border-color: #38bdf8;
      box-shadow: 0 0 0 3px rgba(56, 189, 248, .15);
    }

    #userTable_wrapper:after {
      content: "";
      display: block;
      clear: both;
    }

    @media (max-width: 768px) {
      .timeline-card { padding: 16px; }
      .timeline-inner { padding: 18px; }
      .timeline-wrap { padding-left: 36px; padding-right: 36px; }
      .timeline-track { gap: 44px; }
      .timeline-item { flex-basis: 108px; }
      .timeline-title { font-size: 16px; }

      #userTable_wrapper .dataTables_length,
      #userTable_wrapper .dataTables_filter {
        float: none;
        width: 100%;
        text-align: left;
      }

      #userTable_wrapper .dataTables_filter label,
      #userTable_wrapper .dataTables_length label {
        justify-content: flex-start;
      }

      #userTable_wrapper .dataTables_filter input {
        width: 100%;
        max-width: 260px;
      }
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>

  <!-- SIDEBAR -->
  <?php $sidebar_active = 'dashboard'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <input type="hidden" id="hid_class" name="hid_class" value="<?php echo $classrooms->classID ?>" />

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

      <div id="time_board">
        <!-- Timeline Section -->
        <div class="timeline-card">
          <div class="timeline-inner">
            <div class="timeline-header">
              <div class="timeline-icon">
                <span class="fa fa-line-chart"></span>
              </div>
              <div>
                <div class="timeline-subtitle">Timeline Assessment Room</div>
                <div class="timeline-title">&quot;<?php echo $classrooms->classNm ?>&quot;</div>
              </div>
            </div>

            <div class="timeline-wrap">
              <button type="button" class="timeline-arrow left"
                onclick="var track=document.getElementById('timeline-track');if(track){track.scrollLeft-=260;}">
                <span class="fa fa-chevron-left"></span>
              </button>

              <div class="timeline-line"></div>

              <div class="timeline-track" id="timeline-track">
                <?php
                  $jum = 0;
                  foreach ($classrooms->exams as $exam):
                    $is_complete = ($exam->jml_user_real > 0);
                    $is_active = ($exam->jml_user > 0 || $jum > 0);
                    $state = $is_complete ? 'complete' : ($is_active ? 'active' : 'locked');
                    $is_open = ($is_complete || $is_active);
                    $jum = $exam->jml_user_real;
                ?>
                  <div class="timeline-item">
                    <div class="timeline-dot <?php echo $state; ?>">
                      <?php if ($is_complete): ?>
                        <span class="fa fa-check"></span>
                      <?php elseif ($is_active): ?>
                        <span class="fa fa-clock-o"></span>
                      <?php else: ?>
                        <span class="fa fa-lock"></span>
                      <?php endif; ?>
                    </div>

                    <div class="timeline-label" title="<?php echo $exam->examTitle; ?>">
                      <?php echo $exam->examTitle; ?>
                    </div>

                    <div class="timeline-badge <?php echo $is_open ? 'open' : 'locked'; ?>">
                      <span class="fa <?php echo $is_open ? 'fa-check' : 'fa-lock'; ?>"></span>
                      <?php echo $is_open ? 'Open' : 'Locked'; ?>
                    </div>

                    <?php if ($exam->stopGap == 1): ?>
                      <label class="timeline-stopgap">
                        <input type="checkbox"
                          value="1"
                          class="chkStopGap"
                          data-id="<?php echo $exam->examID ?>"
                          <?php echo $exam->proceed == 1 ? 'checked' : '' ?> />
                        Proceed
                      </label>
                    <?php endif; ?>

                    <div class="timeline-counts">
                      <?php if ($exam->jml_user_real > 0): ?>
                        <a href="javascript:void(0)" class="btnTags"
                          data-title="<?php echo $exam->examTitle ?>"
                          data-exam="<?php echo $exam->examID ?>">
                          <span class="timeline-count done"><?php echo $exam->jml_user_real ?></span>
                        </a>
                      <?php endif; ?>

                      <?php if ($exam->jml_user > 0): ?>
                        <a href="javascript:void(0)" class="btnProgress"
                          data-title="<?php echo $exam->examTitle ?>"
                          data-exam="<?php echo $exam->examID ?>">
                          <span class="timeline-count progress"><?php echo $exam->jml_user ?></span>
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>

              <button type="button" class="timeline-arrow right"
                onclick="var track=document.getElementById('timeline-track');if(track){track.scrollLeft+=260;}">
                <span class="fa fa-chevron-right"></span>
              </button>
            </div>
          </div>
        </div>

        <!-- Progress Table Section -->
        <div class="bg-zinc-100 rounded-[20px] p-6">
          <!-- Table Header -->
          <div class="flex items-center gap-2 mb-6">
            <svg class="w-8 h-8 text-sky-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125" />
            </svg>
            <div>
              <div class="text-sky-400 text-xs">Tabel Progress Assessment Room</div>
              <div class="text-sky-400 text-xl font-bold">"<?php echo $classrooms->classNm ?>"</div>
            </div>
          </div>

          <!-- Legend status waktu -->
          <div class="time-status-legend">
            <span class="time-status-legend-item">
              <span class="time-status-legend-color legend-filled"></span>
              Sudah ada waktu
            </span>
            <span class="time-status-legend-item">
              <span class="time-status-legend-color legend-started"></span>
              Sudah mulai
            </span>
            <span class="time-status-legend-item">
              <span class="time-status-legend-color legend-empty"></span>
              Belum mulai
            </span>
            <span class="time-status-legend-item">
              <span class="time-status-legend-color legend-disabled"></span>
              Timer dinonaktifkan
            </span>
          </div>

          <!-- Progress Table -->
          <div class="progress-table-container ara-table-scroll-x">
            <table class="w-full text-xs" id="userTable">
              <thead>
                <tr>
                  <th class="text-left text-neutral-500 font-bold py-3 px-3" style="width: 30px">No.</th>
                  <th class="text-left text-neutral-500 font-bold py-3 px-3 w-40">Nama User
                    <svg class="w-3 h-3 inline ml-1 text-stone-300" fill="currentColor" viewBox="0 0 16 14">
                      <path d="M3 5l5-5 5 5H3zM3 9l5 5 5-5H3z" />
                    </svg>
                  </th>
                  <?php foreach ($classrooms->exams as $exam): ?>
                    <th class="text-center text-neutral-500 font-bold py-3 px-1 w-24"><?php echo $exam->examTitle ?>
                      <svg class="w-3 h-3 inline ml-0.5 text-stone-300" fill="currentColor" viewBox="0 0 16 14">
                        <path d="M3 5l5-5 5 5H3zM3 9l5 5 5-5H3z" />
                      </svg>
                    </th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php
                $this->load->helper("my_time_helper");
                $i = 0;
                if (isset($view_user)):
                  foreach ($view_user as $value): $i++;
                ?>
                    <tr class="bg-white rounded-xl">
                      <td class="py-2 px-3 rounded-l-xl text-neutral-500 font-bold" style="width: 30px"><?php echo $i; ?></td>
                      <td class="py-2 px-3 text-neutral-500 font-bold"><?php echo $value->employee_name; ?></td>
                      <?php foreach ($classrooms->exams as $exam): ?>
                        <?php
                        $has_response = isset($response[$value->userID][$exam->examID]);
                        $is_disabled = $has_response && $response[$value->userID][$exam->examID]->timerDisabled == 1;
                        $elapsed = $has_response ? $response[$value->userID][$exam->examID]->elapsed : 0;
                        $duration = ($exam->duration > 0) ? $exam->duration * $exam->toSeconds : 0;
                        ?>
                        <?php
                          /*
                           * Status warna waktu:
                           * - Merah  : timerDisabled = 1
                           * - Hijau  : elapsed > 0
                           * - Kuning : response sudah ada tetapi elapsed masih 0
                           * - Abu    : belum ada response
                           */
                          if ($is_disabled) {
                            $elapsedClass = 'time-disabled';
                            $elapsedIcon  = 'fa-ban';
                            $elapsedTitle = 'Timer dinonaktifkan';
                          } elseif ($elapsed > 0) {
                            $elapsedClass = 'time-filled';
                            $elapsedIcon  = 'fa-check-circle';
                            $elapsedTitle = 'Sudah ada waktu pengerjaan';
                          } elseif ($has_response) {
                            $elapsedClass = 'time-started';
                            $elapsedIcon  = 'fa-clock-o';
                            $elapsedTitle = 'Sudah mulai, waktu masih nol';
                          } else {
                            $elapsedClass = 'time-empty';
                            $elapsedIcon  = 'fa-minus-circle';
                            $elapsedTitle = 'Belum mulai';
                          }

                          $elapsedText = ($duration > 0 || $has_response)
                            ? time_from_seconds((int) $elapsed)
                            : '-';
                        ?>

                        <td class="py-1 px-1">
                          <div
                            class="time-cell-box time-duration text-xs font-bold text-center py-1.5 rounded-sm"
                            title="Durasi maksimal">
                            <span class="fa fa-hourglass-end"></span>
                            &nbsp;
                            <?php echo ($duration > 0) ? time_from_seconds($duration) : "-"; ?>
                          </div>

                          <div
                            class="time-cell-box label-elapsed <?php echo $elapsedClass; ?> text-xs font-bold text-center py-1.5 rounded-sm mt-0.5"
                            role="button"
                            tabindex="0"
                            data-user="<?php echo htmlspecialchars($value->userID, ENT_QUOTES, 'UTF-8'); ?>"
                            data-exam="<?php echo htmlspecialchars($exam->examID, ENT_QUOTES, 'UTF-8'); ?>"
                            data-timer="<?php echo $is_disabled ? 1 : 0; ?>"
                            data-exists="<?php echo $has_response ? 1 : 0; ?>"
                            title="<?php echo htmlspecialchars(
                              $is_disabled
                                ? 'Klik untuk mengaktifkan kembali timer'
                                : ($has_response
                                  ? 'Klik untuk menghentikan timer'
                                  : 'Peserta belum memulai tahap ini'),
                              ENT_QUOTES,
                              'UTF-8'
                            ); ?>">
                            <span class="fa <?php echo $elapsedIcon; ?>"></span>
                            &nbsp;
                            <?php echo $elapsedText; ?>
                          </div>
                        </td>
                      <?php endforeach; ?>
                    </tr>
                <?php endforeach;
                endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <?php include "includes/footer3.php" ?>
  <div class="bootstrap-stuff">
    <?php include "includes/user-dialog.php" ?>
    <?php include "includes/popup_video.php"; ?>
    <?php include "includes/class/popup_result.php"; ?>
    <?php include "includes/class/popup_report.php"; ?>
    <?php include "includes/class/popup_special.php"; ?>
    <?php include "includes/class/popup_autosave.php"; ?>
  </div>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/timeline.js?t=<?php echo time() ?>"></script>
  <script type="text/javascript">
    $(document).ready(function () {
      var $table = $('#userTable');

      if (!$table.length || !$.fn.DataTable) {
        return;
      }

      /* Hindari inisialisasi DataTable dua kali dari file JS lain. */
      if ($.fn.DataTable.isDataTable('#userTable')) {
        $table.DataTable().destroy();
      }

      var userTable = $table.DataTable({
        pageLength: 10,
        lengthMenu: [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, 'Semua']
        ],
        paging: true,
        info: true,
        searching: true,
        ordering: true,
        autoWidth: false,
        scrollX: true,
        scrollCollapse: true,
        order: [],
        columnDefs: [
          {
            targets: 0,
            orderable: false,
            searchable: false,
            width: '45px'
          },
          {
            targets: 1,
            width: '180px'
          }
        ],
        dom: '<"dt-top"lf>rt<"dt-bottom"ip><"clear">',
        language: {
          search: 'Search:',
          searchPlaceholder: 'Cari nama user...',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
          infoEmpty: 'Menampilkan 0 - 0 dari 0 data',
          infoFiltered: '(difilter dari _MAX_ total data)',
          zeroRecords: 'Data tidak ditemukan',
          emptyTable: 'Belum ada data user',
          paginate: {
            first: 'Awal',
            previous: 'Sebelumnya',
            next: 'Berikutnya',
            last: 'Akhir'
          }
        },
        drawCallback: function () {
          var api = this.api();
          var pageInfo = api.page.info();

          /* Nomor urut mengikuti halaman aktif. */
          api.column(0, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = pageInfo.start + i + 1;
          });
        },
        initComplete: function () {
          this.api().columns.adjust();
        }
      });

      $(window).on('resize.userTable', function () {
        userTable.columns.adjust();
      });
    });
  </script>
</body>

</html>
