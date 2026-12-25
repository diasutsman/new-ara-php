<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Result Assessment (Actual)</title>
  <?php include "includes/include_js_css.php"; ?>
  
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

  <style>
    .result-page { width: 100%; margin: 0 auto; font-size: 13px; }
    .result-page .question-page { font-size: 12px !important; line-height: 1.5; }
    .result-page .question-page > tbody > tr > td { font-size: 12px !important; }
    .result-page .answer-option { font-size: 12px !important; line-height: 1.45; min-height: 42px; padding: 8px 11px; }
    .result-page .result-guide-content, .result-page .guide-table td { font-size: 12px; line-height: 1.55; }
    .result-page #breakdown .box-header h3, .result-page .result-guide h3 { font-size: 13px !important; }
    .result-page .result-nav .table td, .result-page .result-nav .table th,
    .result-page .result-nav .table tbody td { font-size: 11px !important; }
    .result-page .result-nav .table a { font-size: 11px; }
    .result-page .result-shell { background: #fff; border: 1px solid #e7eaef; border-radius: 8px; padding: 32px; }
    .result-page .result-title { margin: 0 0 20px; font-size: 19px; font-weight: 700; color: #30343a; }
    .result-page .result-banner { position: relative; background: linear-gradient(105deg, #079fdf 0%, #49bde9 55%, #d2f0ff 100%); border-radius: 20px; box-shadow: 0 4px 12px rgba(0, 87, 145, .12); overflow: hidden; margin-bottom: 24px; }
    .result-page .result-banner-inner { position: relative; z-index: 1; padding: 22px 28px 24px; }
    .result-page .result-banner-title { margin: 0 0 17px; color: #fff; font-size: 21px; line-height: 1.35; font-weight: 700; }
    .result-page .result-banner-info { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .result-page .result-banner-item { min-width: 0; padding: 11px 15px; background: rgba(255,255,255,.92); border: 1px solid rgba(255,255,255,.75); border-radius: 10px; }
    .result-page .result-banner-label { display: block; color: #55728a; font-size: 11px; line-height: 1.35; font-weight: 600; margin-bottom: 4px; }
    .result-page .result-banner-value { display: block; color: #173a56; font-size: 13px; line-height: 1.45; font-weight: 700; overflow-wrap: anywhere; }
    @media (max-width: 900px) { .result-page .result-banner-info { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 600px) { .result-page .result-banner-inner { padding: 19px; } .result-page .result-banner-title { font-size: 18px; margin-bottom: 13px; } .result-page .result-banner-info { grid-template-columns: 1fr; gap: 8px; } }
    .result-page .table { width: 100%; max-width: 100%; }
    .result-page .table td, .result-page .table th { vertical-align: top; }
    .result-page .nav-tabs-custom { background: #fff; box-shadow: none; }
    .result-page #breakdown { display: flex; flex-wrap: wrap; gap: 18px; align-items: flex-start; }
    .result-page #breakdown > .col-md-8 { float: none !important; flex: 1 1 auto; width: calc(100% - 378px) !important; min-width: 0; padding: 0 !important; }
    .result-page #breakdown > .col-md-4 { float: none !important; flex: 0 0 360px; width: 360px !important; min-width: 0; padding: 0 !important; }
    .result-page #breakdown > .col-md-8 > .box, .result-page #breakdown > .col-md-4 > .box { min-width: 0; }
    .result-page #breakdown > .col-md-8 .box-body { overflow-x: auto; }
    .result-page .box { border: 1px solid #e4e7eb; border-radius: 6px; box-shadow: none; }
    .result-page .box-header { padding: 15px 18px; border-bottom: 1px solid #e4e7eb; }
    .result-page .box-body { padding: 18px; }
    .result-page .question-page { table-layout: auto; }
    .result-page .question-page > tbody > tr > td { overflow-wrap: anywhere; }
    .result-page .question-page td table { border-collapse: collapse !important; max-width: 100%; }
    .result-page .question-page td table td, .result-page .question-page td table th { border: 1px solid #333 !important; padding: 8px 10px !important; }
    .result-page .question-page ol { list-style: decimal !important; margin: 1em 0 !important; padding-left: 40px !important; }
    .result-page .question-page ul { list-style: disc !important; margin: 1em 0 !important; padding-left: 40px !important; }
    .result-page .question-page li { display: list-item !important; }
    .result-page .question-page p { display: block !important; margin: 1em 0 !important; }
    /* Halaman hasil: fokus ke dokumen soal dan respons peserta. */
    .result-page .result-title, .result-page #userTable,
    .result-page .nav-tabs, .result-page #report,
    .result-page #breakdown .box-footer, .result-page .score,
    .result-page #score_assessment { display: none !important; }
    .result-page #breakdown { display: flex !important; }
    .result-page #breakdown > .col-md-8 { width: calc(100% - 378px) !important; flex: 1 1 auto; }
    .result-page #breakdown > .col-md-4 { display: block !important; width: 360px !important; flex: 0 0 360px; }
    .result-page #breakdown > .col-md-4 .box { position: sticky; top: 120px; }
    .result-page #breakdown > .col-md-4 .box-body { overflow-x: auto; }
    .result-page #breakdown > .col-md-4 .table td, .result-page #breakdown > .col-md-4 .table th { font-size: 12px; padding: 8px; overflow-wrap: anywhere; }
    .result-page .result-guide { background: #fff; border: 1px solid #e9eef5; border-radius: 14px; padding: 20px 24px; margin-bottom: 20px; }
    .result-page .result-guide h3 { margin: 0 0 14px; font-size: 17px; font-weight: 700; color: #1f2937; }
    .result-page .result-guide-content { line-height: 1.65; overflow-wrap: anywhere; }
    .result-page .result-guide-content table { max-width: 100%; }
    .result-page .result-toolbar { display: flex; flex: 0 0 100%; justify-content: flex-end; margin: 0; }
    .result-page .result-toggle { border: 1px solid #bae6fd; background: #f0f9ff; color: #0369a1; border-radius: 10px; padding: 9px 14px; font-weight: 700; }
    .result-page #breakdown.nav-closed > .col-md-4 { display: none !important; }
    .result-page #breakdown.nav-closed > .col-md-8 { width: 100% !important; flex: 1 1 100%; }
    .result-page .result-nav .box-header h3 { font-size: 16px; font-weight: 700; }
    .result-page #breakdown .result-nav .box-header { display: block; min-height: 0; padding: 16px 18px; }
    .result-page .result-nav-heading { display: flex; align-items: center; gap: 10px; }
    .result-page .result-nav-symbol { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 34px; width: 34px; height: 34px; border-radius: 10px; background: #e0f2fe; color: #0284c7; font-size: 17px; font-weight: 700; }
    .result-page #breakdown .result-nav-title { display: block; width: auto; margin: 0; font-size: 13px !important; line-height: 1.25; font-weight: 800; }
    .result-page .result-nav-hint { display: block; margin-top: 3px; color: #64748b; font-size: 11px; font-weight: 500; line-height: 1.35; }
    .result-page .result-nav-summary { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 13px; }
    .result-page .result-nav-stat { display: inline-flex; align-items: baseline; gap: 5px; padding: 5px 9px; border: 1px solid #dce7f3; border-radius: 8px; background: #fff; color: #475569; font-size: 11px; font-weight: 600; }
    .result-page .result-nav-stat strong { color: #0f172a; font-size: 12px; }
    .result-page .result-check { display: inline-block; padding: 3px 7px; border-radius: 7px; font-size: 10px; font-weight: 700; white-space: nowrap; }
    .result-page .result-check-correct { color: #047857; background: #d1fae5; }
    .result-page .result-check-wrong { color: #b91c1c; background: #fee2e2; }
    .result-page .result-check-ungraded { color: #64748b; background: #f1f5f9; }
    .result-page .answer-option.is-selected { border-color: #3b82f6; background: #eff6ff; }
    .result-page .answer-option.is-correct { border-color: #34d399; background: #ecfdf5; }
    .result-page .answer-option.is-selected.is-wrong { border-color: #fca5a5; background: #fef2f2; }
    .result-page .answer-option.is-selected::after,
    .result-page .answer-option.is-correct::after { display: inline-block; margin-left: auto; padding-left: 6px; font-size: 10px; font-weight: 700; white-space: nowrap; }
    .result-page .answer-option.is-selected::after { content: "Dipilih"; color: #2563eb; }
    .result-page .answer-option.is-correct::after { content: "Benar"; color: #047857; }
    .result-page .answer-option.is-selected.is-correct::after { content: "Dipilih · Benar"; color: #047857; }
    .result-page .answer-option.is-selected.is-wrong::after { content: "Dipilih · Salah"; color: #b91c1c; }
    .result-page .question-page td > .answer-option { display: inline-flex; width: calc(25% - 13px); margin: 0 9px 8px 0; vertical-align: top; }
    .result-page .result-nav .table { border-collapse: separate; border-spacing: 0 6px; }
    .result-page .result-nav .table thead th { background: #f8fafc; border: 0; color: #64748b; font-size: 11px; }
    .result-page .result-nav .table tbody td { background: #fff; border: 1px solid #eef2f7; vertical-align: middle !important; }
    .result-page .result-nav .table a { color: #0284c7; font-weight: 700; }
    .result-page .result-nav .filled { accent-color: #10b981; opacity: 1; }
    .result-page .result-nav #no-data-row.d_none { display: none !important; }
    .result-page .result-guide, .result-page #breakdown > .col-md-8 > .box, .result-page .result-nav > .box { padding: 0; border: 0; border-radius: 16px; overflow: hidden; background: #fff; box-shadow: 0 12px 28px rgba(15,23,42,.07); }
    .result-page .result-guide h3, .result-page #breakdown .box-header { display: flex; align-items: center; min-height: 70px; margin: 0; padding: 16px 22px; background: #f0f9ff; border-bottom: 1px solid #dce7f3; font-size: 15px; font-weight: 800; color: #142235; }
    .result-page #breakdown .box-header h3 { margin: 0; font-size: 15px; font-weight: 800; }
    .result-page .result-guide h3 .fa, .result-page #breakdown .box-header .fa { display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px; margin-right: 10px; border-radius: 10px; background: #e0f2fe; color: #0284c7; }
    .result-page .result-guide-content { padding: 20px 22px; }
    .result-page .guide-table { width: 100%; border-collapse: collapse; line-height: 1.5; }
    .result-page .guide-table th, .result-page .guide-table td { border: 1px solid #dce5f0; padding: 16px; vertical-align: middle; }
    .result-page .guide-table th { width: 220px; text-align: left; background: #f8fafc; font-size: 13px; }
    .result-page #breakdown > .col-md-8 > .box > .box-body { padding: 22px; }
    .result-page .question-page { border: 0 !important; margin: 0 0 18px !important; }
    .result-page .question-page > tbody > tr > td { border: 0 !important; padding: 9px !important; }
    .result-page .question-page > tbody > tr > td[rowspan]:first-child { width: 52px !important; min-width: 52px; padding: 9px 5px !important; text-align: center; }
    .result-page .question-badge { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 48px; border-radius: 12px; color: #fff; background: #0ea5e9; font-weight: 800; }
    .result-page .question-page .cell { background: #fff; }
    .result-page .question-page .cell + .cell { background: #f8fafc; border-radius: 10px; padding: 10px !important; }
    .result-page .question-page .cell input { accent-color: #0284c7; opacity: 1; }
    .result-page .result-nav .box-body { max-height: 520px !important; padding: 8px 12px !important; }
    .result-page .result-nav .table { border-collapse: separate !important; border-spacing: 0 5px !important; }
    .result-page .result-nav .table thead th { padding: 10px !important; white-space: nowrap; text-align: center; }
    .result-page .result-nav .table tbody td { border: 1px solid #e4edf7 !important; padding: 9px !important; font-size: 12px !important; text-align: center; }
    .result-page .result-nav .table tbody td:nth-child(2) { text-align: left; }
    .result-page .result-nav input[type=checkbox] { appearance: none; width: 17px; height: 17px; border: 2px solid #cbd5e1; border-radius: 50%; background: #fff; opacity: 1; }
    .result-page .result-nav input[type=checkbox]:checked { border-color: #10b981; background: #10b981; box-shadow: inset 0 0 0 3px #fff; }
    .result-page .answer-option { min-height: 42px; padding: 8px 11px; }
    .result-page .question-page { display: table !important; width: 100% !important; margin: 0 0 18px; }
    .result-page .question-page > tbody > tr > td:first-child { min-width: 35px; }
    .result-page .answer-options { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; padding: 8px 0 16px; }
    .result-page .answer-option { display: flex; gap: 12px; align-items: flex-start; width: 100%; min-height: 46px; padding: 11px 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; font-weight: 400; line-height: 1.5; margin: 0; overflow-wrap: anywhere; }
    .result-page .answer-option.is-selected { border-color: #3b82f6; background: #eff6ff; }
    .result-page .answer-option.is-correct { border-color: #34d399; background: #ecfdf5; }
    .result-page .answer-option.is-selected.is-wrong { border-color: #fca5a5; background: #fef2f2; }
    .result-page .answer-option input { flex: 0 0 auto; margin: 3px 0 0; accent-color: #059669; opacity: 1; }
    .result-page .answer-option span { min-width: 0; }
    .result-page .result-shell { padding: 28px; }
    .result-page .cke { max-width: 100%; }
    .result-page .essay-response { width: 100%; min-height: 520px; }
    @media (max-width: 1350px) { .result-page .answer-options { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 1100px) { .result-page #breakdown { flex-direction: column; } .result-page #breakdown > .col-md-8, .result-page #breakdown > .col-md-4 { width: 100% !important; flex: 0 0 auto; } .result-page .result-shell { padding: 16px; } .result-page .box-body { padding: 10px; } .result-page .answer-options { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (max-width: 760px) { .result-page .answer-options { grid-template-columns: repeat(2, minmax(0, 1fr)); } .result-page .question-page td > .answer-option { width: calc(50% - 12px); } }
    @media (max-width: 480px) { .result-page .answer-options { grid-template-columns: 1fr; } .result-page .question-page td > .answer-option { width: 100%; } }
  </style>
</head>
<body class="assessment-actual-page bg-white antialiased" x-data="{ sidebarOpen: false }">

  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'assessment_room'; ?>
  <?php $this->load->view('includes/hidden'); ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen transition-all duration-300" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-6 lg:p-8 result-page">

      <!-- Banner -->
      <div class="result-banner">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
               alt=""
               class="w-full h-full object-cover object-center"
               onerror="this.style.display='none'">
        </div>
        <div class="result-banner-inner">
          <div style="color:rgba(255,255,255,.9);font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:6px;">Data Result Assessment</div>
          <h2 class="result-banner-title"><?php echo isset($request) ? htmlspecialchars((string) $request->examTitle, ENT_QUOTES, 'UTF-8') : 'Hasil Assessment'; ?></h2>
          <?php if (isset($request) || isset($taken)) { ?>
            <div class="result-banner-info">
              <?php if (isset($request) && !empty($request->classNm)) { ?>
                <div class="result-banner-item"><span class="result-banner-label">Assessment Room</span><strong class="result-banner-value"><?php echo htmlspecialchars((string) $request->classNm, ENT_QUOTES, 'UTF-8'); ?></strong></div>
              <?php } ?>
              <?php if (isset($taken) && !empty($taken->employee_name)) { ?>
                <div class="result-banner-item"><span class="result-banner-label">Nama Peserta</span><strong class="result-banner-value"><?php echo htmlspecialchars((string) $taken->employee_name, ENT_QUOTES, 'UTF-8'); ?></strong></div>
              <?php } ?>
              <?php if (isset($taken) && !empty($taken->responseDt) && strtotime($taken->responseDt) !== false) { ?>
                <div class="result-banner-item"><span class="result-banner-label">Waktu Pengerjaan</span><strong class="result-banner-value"><?php echo date('d M Y H:i', strtotime($taken->responseDt)); ?></strong></div>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-6">
        <div class="bg-white rounded-2xl p-6 result-shell">
        
        <?php if (isset($request)) { ?>        
                <input type="hidden" id="hid_id" name="hid_id" value="<?php echo $req ?>" />
                <input type="hidden" id="hid_grouping" name="hid_grouping" value="<?php echo $request->grouping ?>" />
          <h3 class="font-bold text-lg mb-4 text-zinc-700 result-title"><span class="fa fa-exclamation-circle"></span> &nbsp;Informasi Singkat Terkait Assessment</h3>
                            <div class="ara-table-scroll-x">
                            <table id="userTable" class="table table-bordered table-hover">
                              <thead>
                                <tr>
                                  <td width="25%"><strong>Nama Peserta</strong></td>
                                  <td><?php echo $taken->employee_name ?> <strong>(<?php echo $taken->username ?>)</strong></td>
                                </tr>
                                <tr>
                                  <td><strong>Assessment Room</strong></td>
                                  <td><?php echo $request->classNm ?></td>
                                </tr>
                                <tr>
                                  <td><strong>Judul Exam</strong></td>
                                  <td><?php echo $request->examTitle ?></td>
                                </tr>
                                <tr>
                                  <td><strong>Waktu Response</strong></td>
                                  <td><?php echo date('d M Y H:i', strtotime($taken->responseDt)) ?></td>
                                </tr>
                                <tr>
                                  <td><strong>No. Urut</strong></td>
                                  <td>  
                                    #<?php echo $taken->responseID ?>
                                  </td>
                                </tr>
                                <tr>
                                  <td><strong>Panduan Pengerjaan</strong></td> 
                                  <td><?php echo $request->description2 ?></td>
                                </tr>
                                <?php if ($request->manualScoring == 1) { ?>
                                  <tr>
                                    <td><strong>Nilai Assessment</strong></td> 
                                    <td>
                                      <input type="number" id="score_assessment" value="<?php echo $taken->score ?>" class="form-control" data-id="<?php echo $taken->responseID ?>" />
                                    </td>
                                  </tr>
                                <?php } ?>
                                <tr>
                                  <td><strong>Recording Files</strong></td>
                                  <td>  
                                    <?php if ($screenshot > 0) { ?>
                                      <a href="<?php echo base_url() ?>Exam/ExportScreenshot?r=<?php echo $taken->responseID ?>">Download Screenshots</a> 
                                      | 
                                    <?php } ?>
                                    <?php if ($video > 0) { ?>
                                      <a href="<?php echo base_url() ?>Exam/ExportVideo?r=<?php echo $taken->responseID ?>">Download Video</a>
                                    <?php } ?>
                                  </td>
                                </tr>
                              </thead>
                            </table>
                            </div>

                        <section class="result-guide" aria-label="Panduan pengerjaan assessment">
                          <h3><span class="fa fa-exclamation-circle"></span> Informasi Singkat Terkait Assessment</h3>
                          <div class="result-guide-content">
                            <table class="guide-table"><tbody>
                              <?php if (isset($request->showTime) && (int) $request->showTime === 1) { ?>
                                <tr><th scope="row">Durasi Pengerjaan</th><td><?php echo (isset($request->duration) && (int) $request->duration > 0) ? htmlspecialchars($request->duration . ' ' . $request->durationNm, ENT_QUOTES, 'UTF-8') : 'Tidak ada batas waktu' ?></td></tr>
                              <?php } ?>
                              <tr><th scope="row">Panduan Pengerjaan</th><td><?php echo $request->description2 ?></td></tr>
                              <?php if ($this->session->userdata("position") == POSITION_ADMIN && !empty($screenshot) && $screenshot > 0) { ?>
                                <tr>
                                  <th scope="row">Screenshot Ujian (<?php echo (int)$screenshot; ?>x)</th>
                                  <td>
                                    <div style="margin-bottom: 12px;">
                                      <a href="<?php echo base_url() ?>Exam/ExportScreenshot?r=<?php echo $taken->responseID ?>" class="btn btn-sm btn-info" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%); border: none; color: #fff; font-weight: 700; border-radius: 10px; padding: 6px 14px;">
                                        <span class="fa fa-download"></span> Download Semua Screenshot (.ZIP)
                                      </a>
                                    </div>
                                    <?php if (!empty($screenshot_files) && is_array($screenshot_files)) { ?>
                                      <div id="resultScreenshotGallery" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px;">
                                        <?php foreach ($screenshot_files as $idx => $ssFile) {
                                          $isMid = (strpos($ssFile, '_tengah_') !== false);
                                          $isStart = (strpos($ssFile, '_awal_') !== false);
                                          $badgeLabel = $isMid ? 'Screenshot Pertengahan (2/2)' : ($isStart ? 'Screenshot Awal (1/2)' : ('Screenshot #' . ($idx + 1)));
                                          $secureImgUrl = base_url('Screenshot/image?file=' . urlencode($ssFile));
                                        ?>
                                          <div class="screenshot-card" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; background: #f8fafc;">
                                            <div style="padding: 8px 12px; background: #0f172a; color: #fff; font-size: 12px; font-weight: 700; display: flex; justify-content: space-between; align-items: center;">
                                              <span><i class="fa fa-camera" style="color: #38bdf8; margin-right: 6px;"></i><?php echo htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                              <a href="<?php echo $secureImgUrl; ?>" target="_blank" style="color: #38bdf8; font-size: 11px; text-decoration: none;">Perbesar <i class="fa fa-external-link"></i></a>
                                            </div>
                                            <a href="<?php echo $secureImgUrl; ?>" target="_blank" style="display: block;">
                                              <img src="<?php echo $secureImgUrl; ?>" alt="<?php echo htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100%; height: auto; display: block;" />
                                            </a>
                                          </div>
                                        <?php } ?>
                                      </div>
                                    <?php } ?>
                                  </td>
                                </tr>
                              <?php } ?>
                            </tbody></table>
                          </div>
                        </section>

                        <div class="row">
                          <div class="col-md-12">
                            <div class="nav-tabs-custom">
                              <ul class="nav nav-tabs">
                                  <li class="active"><a href="#breakdown" data-toggle="tab">Breakdown Hasil</a></li>
                                  <?php if ($request->shortAnswer == 1) { ?>
                                  <li><a href="#report" data-toggle="tab">Statistik Multiple Choice</a></li>
                                  <?php } ?>
                              </ul>

                              <div class="tab-content">
                                <div class="tab-pane active nav-closed" id="breakdown">
                                  <div class="result-toolbar">
                                    <button type="button" id="btnToggleQuestionNav" class="result-toggle" aria-expanded="false" aria-controls="resultQuestionNav">
                                      <span class="fa fa-eye"></span> Tampilkan Daftar Isi
                                    </button>
                                  </div>
                                  <div class="col-md-8" style="padding:0;margin:0">
                                    <div class="box">
                                      <div class="box-header">
                                        <h3 class="box-title" style="width:100%">
                                          <span class="fa fa-pencil"></span> &nbsp;Lihat Pertanyaan dan Jawaban
                                        </h3>
                                      </div>
                                      <div class="box-body">
                                      <?php // if ($taken == null) { ?>

                                      <?php 
                                        // Calculate Page
                                        $page = (int) ceil(sizeof($detail) / max(1, (int) $request->questionShownNum));
                                        $pageDet = array();
                                        $responseDet = array();
                                        $cateDet = array();
                                        $takenDet = array();
                                        $ansDet = array();
                                        $i = 0;
                                        $no = 1;
                                        $num_ans = 6;
                                        $jml_correct = 0;
                                        $jml_wrong = 0;
                                        $jml_ungraded = 0;
                                        $jml_filled = 0;
                                        for($s=0; $s<$page ; $s++)
                                        {
                                            $start = ($s * $request->questionShownNum);
                                            $end = ($s + 1) * $request->questionShownNum;
                                            $end = ($end > sizeof($detail)) ? sizeof($detail) : $end;
                                      ?>
                                      <input type="hidden" id="hid_page"  name="hid_page" value="<?php echo $page ?>" />
                                        <table class="table table-hover question-page" data-page="<?php echo $s+1 ?>">
                                              <?php 
                                              
                                              if (sizeof($detail) > 0) 
                                              {
                                                for ($d = $start; $d < $end; $d++) 
                                                {
                                                    // if ($request->shuffle == 1)
                                                    // {
                                                    //   do {
                                                    //     $qIndex = rand(1,sizeof($detail)) - 1;
                                                    //   } while (in_array($qIndex, $takenDet));
                                                    //   array_push($takenDet, $qIndex);
                                                    // } else 
                                                        $qIndex = $d;

                                                    $det = $detail[$qIndex];
                                                    if ($det->jml_done > 0)
                                                      $jml_filled++;
                                                    $pageDet[$det->questionID] = $s+1;
                                                    if ($request->grouping == 1) {
                                                      $cateDet[$det->categoryID] = $s+1;
                                                    }
                                                    // Hitung status pilihan ganda sekali per soal.
                                                    if ((int) $det->questionTypeID === 1) {
                                                      $selectedIds = array();
                                                      $correctIds = array();
                                                      $selectedRightCount = 0;
                                                      foreach ((array) (isset($answers[$det->questionID]) ? $answers[$det->questionID] : array()) as $resp) {
                                                        if (!isset($resp->answers) || $resp->answers === '' || $resp->answers === null) continue;
                                                        $selectedIds[(string) $resp->answers] = true;
                                                        if (isset($resp->isRightAnswer) && (int) $resp->isRightAnswer === 1) $selectedRightCount++;
                                                      }
                                                      foreach ((array) $det->answers as $choice) {
                                                        if (isset($choice->isRightAnswer) && (int) $choice->isRightAnswer === 1) {
                                                          $correctIds[(string) $choice->answerID] = true;
                                                        }
                                                      }
                                                      $hasKey = (int) $det->jml_right > 0 || !empty($correctIds);
                                                      if ($hasKey) {
                                                        $isCorrect = !empty($selectedIds) && (
                                                          !empty($correctIds)
                                                            ? count(array_diff_key($selectedIds, $correctIds)) === 0 && count($selectedIds) === count($correctIds)
                                                            : $selectedRightCount === (int) $det->jml_right && count($selectedIds) === (int) $det->jml_right
                                                        );
                                                        $responseDet[$det->questionID] = $isCorrect
                                                          ? '<span class="result-check result-check-correct">Correct</span>'
                                                          : '<span class="result-check result-check-wrong">Wrong</span>';
                                                        if ($isCorrect) $jml_correct++; else $jml_wrong++;
                                                      } else {
                                                        $responseDet[$det->questionID] = '<span class="result-check result-check-ungraded">Belum dinilai</span>';
                                                        $jml_ungraded++;
                                                      }
                                                    }
                                                ?>
                                                <tr>
                                                  <td class="<?php echo ($det->validate_papi == 1 && $i % 4 != 0) ? 'v_none' : '' ?> <?php echo trim(strip_tags($det->questionText)) == '-' ? 'pad-top' : '' ?>" width="30px" id="<?php echo ($request->grouping == 1) ? "group_".$det->categoryID : "question_".$det->questionID ?>" align="center" rowspan="<?php 
                                                    if ($det->validate_papi == 1)
                                                        echo 1;
                                                    else if ($det->questionTypeID == 1 && is_array($det->answers))
                                                        echo 2;
                                                    else if ($det->questionTypeID == 6)
                                                        echo 5;
                                                    else
                                                        echo 2; 
                                                  ?>"><span class="question-badge"><?php echo $no ?>.</span></td>
                                                  <td style="padding-bottom: 0px" class="<?php echo trim(strip_tags($det->questionText)) == '-' ? 'd_none' : '' ?>" colspan="<?php 
                                              if ($det->questionTypeID == 6)
                                                echo 3;
                                              else 
                                                echo (is_array($det->answers)) ? ((sizeof($det->answers)-1) * 2 < 4) ? 4 : (sizeof($det->answers)-1) * 2 : 1;
                                            ?>">

                                             <?php if ($det->questionTypeID == 1 && $det->validate_papi == 1) 
                                              { 
                                                $taken = array();
                                                $ansidx = 0;
                                                $num_ans = sizeof($det->answers);
                                                $num_ans = ($num_ans == 0) ? 1 : $num_ans;
                                                for ($j=0;$j<sizeof($det->answers);$j++) 
                                                {
                                                    // Random until right
                                                    // if ($det->shuffleAnswer == 1)
                                                    // {
                                                    //     do {
                                                    //       $index = rand(1,6) - 1;
                                                    //     } while (in_array($index, $taken));
                                                    //     array_push($taken, $index);
                                                    // } else 
                                                        $index = $j;
                                                    $ans = $det->answers[$index];

                                                    $anseq = array("seq" => $j + 1,
                                                                   "questionID" => $det->questionID,
                                                                   "answerID" => $ans->answerID);
                                                    array_push($ansDet, $anseq);

                                                    // if ($ansidx % $num_ans  == 0) {
                                                    //     if ($ansidx != 0)
                                                    //       echo "<td></td></tr><tr><td style='padding-bottom:6px'></td></tr>";
                                                    //     echo "<tr>";
                                                    // }
                                                        
                                        ?>
                                            
                                                  <?php $papiSelected = isset($selectedIds[(string) $ans->answerID]); $papiCorrect = isset($correctIds[(string) $ans->answerID]); ?>
                                                  <label class="answer-option<?php echo $papiSelected ? ' is-selected' : '' ?><?php echo $papiCorrect ? ' is-correct' : '' ?><?php echo $papiSelected && !empty($correctIds) && !$papiCorrect ? ' is-wrong' : '' ?>">
                                                    <input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-value="<?php echo $ans->scoreVal ?>" data-group="<?php echo $det->categoryID ?>" data-validate="<?php echo $det->validate_papi ?>" class="answers" disabled data-input="check" name="quest<?php echo $det->questionID ?>" <?php echo $papiSelected ? 'checked' : '' ?> />
                                                    <span><?php echo $ans->answerText ?></span>
                                                  </label>
                                        <?php   
                                                  $ansidx++;
                                                } 
                                                // if ($ansidx % $num_ans  == 0) {
                                                //         if ($ansidx != 0)
                                                //           echo "<td></td></tr><tr><td style='padding-bottom:6px'></td></tr>";
                                                //     }

                                                ?>
                                        
                                        <?php } ?>
                                            <?php echo $det->questionText; ?>
                                           
                                            <input type="hidden" name="questionID<?php echo $i ?>" id="questionID<?php echo $i ?>" value="<?php echo $det->questionID ?>" />

                                          </td>
                                                  <td align="right" colspan="<?php echo trim(strip_tags($det->questionText)) == '-' ? 8 : 2 ?>">
                                                    <strong>
                                                    <?php if ((int) $det->questionTypeID === 1) echo $responseDet[$det->questionID]; ?>
                                                    </strong>
                                                  </td>
                                                </tr>

                                                <?php if ($det->questionTypeID == 1 && $det->validate_papi == 0) { ?>
                                                <tr class="choice-answer-row">
                                                  <td colspan="10">
                                                    <div class="answer-options">
                                                      <?php foreach ((array) $det->answers as $ans) {
                                                        $selected = false;
                                                        if (isset($answers[$det->questionID])) {
                                                          foreach ($answers[$det->questionID] as $resp) {
                                                            if ((string) $resp->answers === (string) $ans->answerID) {
                                                              $selected = true;
                                                              break;
                                                            }
                                                          }
                                                        }
                                                      ?>
                                                        <?php $keyOption = isset($correctIds[(string) $ans->answerID]); ?>
                                                        <label class="answer-option<?php echo $selected ? ' is-selected' : '' ?><?php echo $keyOption ? ' is-correct' : '' ?><?php echo $selected && !empty($correctIds) && !$keyOption ? ' is-wrong' : '' ?>">
                                                          <input type="<?php echo $det->jml_right > 1 ? 'checkbox' : 'radio' ?>"
                                                            class="answers" data-id="<?php echo (int) $det->questionID ?>"
                                                            data-type="1" name="quest<?php echo (int) $det->questionID ?>"
                                                            value="<?php echo htmlspecialchars((string) $ans->answerID, ENT_QUOTES, 'UTF-8') ?>"
                                                            <?php echo $selected ? 'checked' : '' ?> disabled>
                                                          <span><?php echo $ans->answerText ?></span>
                                                        </label>
                                                      <?php } ?>
                                                    </div>
                                                  </td>
                                                </tr>
                                                <?php } else if ($det->questionTypeID == 2) { ?>
                                                <tr>
                                                    <?php 
                                                        if (sizeof($det->answers) > 0) 
                                                        {
                                                        $ansidx = 0;
                                                        $num_ans = sizeof($det->answers);
                                                        $num_ans = ($num_ans == 0) ? 1 : $num_ans;

                                                        for ($j=0;$j<sizeof($det->answers);$j++) 
                                                        {
                                                          $index = $j;
                                                          $ans = $det->answers[$index];
                                                        ?>
                                                        <td>
                                                          <input type="text" style="width:78%;display:inline" disabled data-id="<?php echo $det->questionID ?>" name="quest<?php echo $det->questionID ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" class="answers form-control" data-input="text" placeholder="Input jawaban <?php echo $j+1 ?> disini.." value="<?php 
                                                                            if (isset($answers[$det->questionID]))
                                                                            {
                                                                              foreach ($answers[$det->questionID] as $resp) {
                                                                                  if ($resp->answerID == $ans->answerID) {
                                                                                    $ans2 = $resp->scoreVal;
                                                                                    echo $resp->answers;
                                                                                    break;
                                                                                  }
                                                                              }
                                                                            }
                                                                      ?>" /> &nbsp;&nbsp;<label class="badge-jwb"><?php echo $ans2 ?></label></td>
                                                      <?php } 
                                                        } else {
                                                      ?>
                                                        <td colspan="5"><input type="text" style="width:80%;display:inline" disabled data-ans="" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="answers form-control" placeholder="Input jawaban disini.." value="<?php 
                                                              if (isset($answers[$det->questionID]))
                                                                echo $answers[$det->questionID][0]->answers;
                                                          ?>" />
                                                          <?php if ($request->manualScoring == 1) { ?>
                                                          &nbsp;
                                                          <input type="number" style="width:15%;display:inline" data-ans="" data-detail="<?php 
                                                              if (isset($answers[$det->questionID]))
                                                                echo $answers[$det->questionID][0]->detailID;
                                                              else
                                                                echo 0;
                                                          ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="score form-control" placeholder="Input score disini.." value="<?php 
                                                              if (isset($answers[$det->questionID]))
                                                                echo $answers[$det->questionID][0]->score;
                                                              else
                                                                echo 0;
                                                          ?>" />
                                                          <?php } ?>
                                                        </td>
                                                      <?php } ?>
                                                    
                                                </tr>
                                                <tr><td style='padding-bottom:16px'></td></tr>
                                                <?php } else if ($det->questionTypeID == 3) { ?>
                                                <tr>
                                                    <td>
                                                      <textarea readonly class="answers essay-response" id="answer_<?php echo (int) $det->questionID ?>" data-id="<?php echo (int) $det->questionID ?>" data-type="<?php echo (int) $det->questionTypeID ?>" aria-label="Jawaban peserta"><?php
                                                        $essay = isset($answers[$det->questionID][0]->answers) ? (string) $answers[$det->questionID][0]->answers : '';
                                                        echo htmlspecialchars($essay, ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                      <?php if ($request->manualScoring == 1) { ?>
                                                          <br/>
                                                          <b>Score : </b> &nbsp;
                                                          <input type="number" style="width:80%;display:inline" data-ans="" data-detail="<?php 
                                                              if (isset($answers[$det->questionID]))
                                                                echo $answers[$det->questionID][0]->detailID;
                                                              else
                                                                echo 0;
                                                          ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="score form-control" placeholder="Input score disini.." value="<?php 
                                                              if (isset($answers[$det->questionID]))
                                                                echo $answers[$det->questionID][0]->score;
                                                              else
                                                                echo 0;
                                                          ?>" />
                                                          <?php } ?>                                                 
                                                    </td>
                                                </tr>
                                                <tr><td style='padding-bottom:16px'></td></tr>
                                                <?php } else if ($det->questionTypeID == 4) { ?>
                                                <tr>
                                                    <td>
                                                      <table class="table table-bordered table-striped">
                                                        <thead>
                                                          <th width="80px">Urutan</th>
                                                          <th width="180px">Nama Dokumen</th>
                                                          <th>Alasan</th>
                                                        </thead>
                                                        <tbody>
                                                          <?php 
                                                            $taken = array();
                                                            $ansidx = 0;
                                                            $num_ans = sizeof($det->answers);
                                                            $num_ans = ($num_ans == 0) ? 1 : $num_ans;
                                                            for ($j=0;$j<sizeof($det->answers);$j++) 
                                                            {
                                                                // Random until right
                                                                // if ($det->shuffleAnswer == 1)
                                                                // {
                                                                //     do {
                                                                //       $index = rand(1,6) - 1;
                                                                //     } while (in_array($index, $taken));
                                                                //     array_push($taken, $index);
                                                                // } else 
                                                                    $index = $j;
                                                                $ans = $det->answers[$index];

                                                                $anseq = array("seq" => $j + 1,
                                                                               "questionID" => $det->questionID,
                                                                               "answerID" => $ans->answerID);
                                                                array_push($ansDet, $anseq);

                                                                if ($ansidx % $num_ans  == 0) {
                                                                    if ($ansidx != 0)
                                                                      echo "<td></td></tr><tr><td style='padding-bottom:16px'></td></tr>";
                                                                    echo "<tr>";
                                                                }

                                                                $values = explode(";",$ans->scoreVal);
                                                          ?>
                                                          <tr>
                                                            <td>
                                                              <select disabled class="answers form-control" id="cbUrutan" name="cbUrutan" data-id="<?php echo $det->questionID ?>" data-input="dropdown" data-type="<?php echo $det->questionTypeID ?>">
                                                                <option value=""></option>
                                                                <?php foreach ($values as $val) : ?>
                                                                  <option value="<?php echo $val ?>"

                                                                    <?php 
                                                                        if (isset($answers[$det->questionID]))
                                                                        {
                                                                          foreach ($answers[$det->questionID] as $resp) {
                                                                              if ($resp->answers == $val && $resp->answerID == $ans->answerID) {
                                                                                echo "selected";
                                                                                break;
                                                                              }
                                                                          }
                                                                        }
                                                                    ?>
                                                                    ><?php echo $val ?></option>
                                                                <?php endforeach; ?>
                                                              </select>
                                                            </td>
                                                            <td><?php echo $ans->answerText ?></td>
                                                            <td>
                                                              <textarea disabled class="reasons form-control" id="reason_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input alasan disini.." rows="4"><?php 
                                                                        if (isset($answers[$det->questionID]))
                                                                        {
                                                                          foreach ($answers[$det->questionID] as $resp) {
                                                                              if ($resp->answerID == $ans->answerID) {
                                                                                echo $resp->reasons;
                                                                                break;
                                                                              }
                                                                          }
                                                                        }
                                                                    ?></textarea>
                                                            </td>
                                                          </tr>
                                                          <?php 
                                                              }
                                                          ?>
                                                        </tbody>
                                                      </table>

                                                      
                                                    </td>
                                                </tr>
                                                <tr><td style='padding-bottom:16px'></td></tr>
                                                <?php } else if ($det->questionTypeID == 7) { ?>
                                                <tr>
                                                    <td>
                                                      <table class="table table-bordered table-striped">
                                                        <thead>
                                                          <th width="80px">Urutan</th>
                                                          <th width="180px">Nama Pertanyaan</th>
                                                          <th class="d_none">Alasan</th>
                                                        </thead>
                                                        <tbody>
                                                          <?php 
                                                            $taken = array();
                                                            $ansidx = 0;
                                                            $num_ans = sizeof($det->answers);
                                                            $num_ans = ($num_ans == 0) ? 1 : $num_ans;
                                                            for ($j=0;$j<sizeof($det->answers);$j++) 
                                                            {
                                                                // Random until right
                                                                // if ($det->shuffleAnswer == 1)
                                                                // {
                                                                //     do {
                                                                //       $index = rand(1,6) - 1;
                                                                //     } while (in_array($index, $taken));
                                                                //     array_push($taken, $index);
                                                                // } else 
                                                                    $index = $j;
                                                                $ans = $det->answers[$index];

                                                                $anseq = array("seq" => $j + 1,
                                                                               "questionID" => $det->questionID,
                                                                               "answerID" => $ans->answerID);
                                                                array_push($ansDet, $anseq);

                                                                if ($ansidx % $num_ans  == 0) {
                                                                    if ($ansidx != 0)
                                                                      echo "<td></td></tr><tr><td style='padding-bottom:16px'></td></tr>";
                                                                    echo "<tr>";
                                                                }

                                                                $values = explode(";",$ans->scoreVal);
                                                          ?>
                                                          <tr>
                                                            <td>
                                                              <select disabled class="answers form-control" id="cbUrutan" name="cbUrutan" data-id="<?php echo $det->questionID ?>" data-input="dropdown" data-type="<?php echo $det->questionTypeID ?>">
                                                                <option value=""></option>
                                                                <?php foreach ($values as $val) : ?>
                                                                  <option value="<?php echo $val ?>"

                                                                    <?php 
                                                                        if (isset($answers[$det->questionID]))
                                                                        {
                                                                          foreach ($answers[$det->questionID] as $resp) {
                                                                              if ($resp->answers == $val && $resp->answerID == $ans->answerID) {
                                                                                echo "selected";
                                                                                break;
                                                                              }
                                                                          }
                                                                        }
                                                                    ?>
                                                                    ><?php echo $val ?></option>
                                                                <?php endforeach; ?>
                                                              </select>
                                                            </td>
                                                            <td><?php 
                                                              $answerTexts = explode(";", $ans->answerText);
                                                              if (sizeof($answerTexts) <= 1)
                                                                echo $ans->answerText;
                                                              else {
                                                                if ($user->gender == "F")
                                                                  echo $answerTexts[1];
                                                                else
                                                                  echo $answerTexts[0];
                                                              }
                                                            ?></td>
                                                            <td class="d_none">
                                                              <textarea disabled class="reasons form-control" id="reason_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input alasan disini.." rows="4"><?php 
                                                                        if (isset($answers[$det->questionID]))
                                                                        {
                                                                          foreach ($answers[$det->questionID] as $resp) {
                                                                              if ($resp->answerID == $ans->answerID) {
                                                                                echo $resp->reasons;
                                                                                break;
                                                                              }
                                                                          }
                                                                        }
                                                                    ?></textarea>
                                                            </td>
                                                          </tr>
                                                          <?php 
                                                              }
                                                          ?>
                                                        </tbody>
                                                      </table>

                                                      
                                                    </td>
                                                </tr>
                                                <tr><td style='padding-bottom:16px'></td></tr>
                                                <?php } else if ($det->questionTypeID == 5) { ?>
                                                <tr>
                                                    <td><strong>Uploaded File : </strong> &nbsp;&nbsp;&nbsp;&nbsp;
                                                      <?php if (isset($answers[$det->questionID])) { ?>
                                                        <?php if  ($answers[$det->questionID][0]->answers != "" && $answers[$det->questionID][0]->answers != null) { ?>
                                                              <a href="<?php echo base_url() ?>uploads/answer/<?php 
                                                                  if (isset($answers[$det->questionID]))
                                                                    echo $answers[$det->questionID][0]->answers;
                                                              ?>" target="_blank"><span class="fa fa-download"></span> &nbsp;Download Berkas..</a>
                                                          <?php } else { ?>
                                                            <strong><span class="fa fa-exclamation-circle"></span> &nbsp;Tidak ada berkas ditemukan -</strong>
                                                          <?php } ?>
                                                      <?php } else { ?>
                                                        <strong><span class="fa fa-exclamation-circle"></span> &nbsp;Tidak ada berkas ditemukan -</strong>
                                                      <?php } ?>
                                                      </td>
                                                </tr>
                                                <?php } else if ($det->questionTypeID == 6) { ?>
                                                <tr>
                                                    <td width="100px">Nama</td>
                                                    <td><input type="text" disabled data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="nama form-control" data-input="text" value="<?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->nama;
                                                    ?>" /></td>
                                                </tr>
                                                 <tr>
                                                    <td>Tanggal</td>
                                                    <td><input type="text" disabled data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="tanggal form-control" data-input="text" value="<?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->tanggal;
                                                    ?>" /></td>
                                                </tr>
                                                 <tr>
                                                    <td>Respon Dokumen</td>
                                                    <td><input type="text" disabled data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="respon form-control" data-input="text" value="<?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->respon;
                                                    ?>" /></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><textarea disabled class="answers form-control" id="answer_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input jawaban disini.." rows="8"><?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->answers;
                                                    ?></textarea></td>
                                                </tr>
                                                <?php } else if ($det->questionTypeID == 9) { ?>
                                                <tr>
                                                  <td colspan="2">
                                                    <!-- <div class="pull-right" style="font-size:14pt">
                                                      <span class="fa fa-clock-o"></span> &nbsp;<b><span id="spTimer">00:00:00</span></b>
                                                    </div>
                                                    <div class="clear"></div> -->
                                                    <div style="overflow:auto;width:800px;margin-top:12px">
                                                        
                                                        <?php 
                                                        if (isset($answers[$det->questionID])) {
                                                          $pauliObj = json_decode($answers[$det->questionID][0]->answers); 

                                                        ?>

                                                        <div style="width:<?php echo $request->pauliCol * 75?>px" class="answers" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>">
                                                        <?php 
                                                            $tabindex = 1;
                                                            $btnindex = 1;
                                                            for ($head=0;$head < $request->pauliCol;$head++) { 
                                                                $total = 0;
                                                          ?>
                                                            <div class="pull-left pauli-col" id="pauli_col_<?php echo $head ?>" data-idx="<?php echo $head ?>" style="width:auto;min-height:300px">
                                                              <?php for($sub=0; $sub < $request->pauliRow; $sub++) { ?>
                                                              <?php 
                                                                $pauliObj->answer[$tabindex-1] = !isset($pauliObj->answer[$tabindex-1]) ? "" : $pauliObj->answer[$tabindex-1];
                                                                $pauliObj->question[$btnindex-1] = !isset($pauliObj->question[$btnindex-1]) ? 0 : $pauliObj->question[$btnindex-1];
                                                                $ans = $pauliObj->question[$btnindex - 1];
                                                                $total = ($total + $ans) % 10;
                                                               ?>
                                                                <button type="button" class="btn btn-default btn-pauli <?php echo ($pauliObj->answer[$tabindex-1] != '') ? 'btn-danger' : '' ?>" <?php echo ($pauliObj->answer[$tabindex-1] != '') ? 'style="color:white" disabled' : '' ?> data-index="<?php echo $btnindex ?>" data-ans="<?php echo $total ?>" data-col="<?php echo $head ?>" data-row="<?php echo $sub ?>">
                                                                  <strong><?php echo $ans ?></strong>
                                                                </button>
                                                                <?php if ($sub > 0) { ?>
                                                                  <input type="text" maxlength="1" data-id="<?php echo $det->questionID ?>" value="<?php echo $pauliObj->answer[$tabindex-1] ?>" id="text-pauli-<?php echo $tabindex ?>" disabled tabindex="<?php echo $tabindex ?>" class="text-pauli num" data-ans="<?php echo $total ?>" data-col="<?php echo $head ?>" data-row="<?php echo $sub ?>" style="width:22px;text-align:center;top:-16px;position:relative" />
                                                                <?php
                                                                    $tabindex++; 
                                                                  } ?>
                                                                <br/>
                                                              <?php 
                                                                  $btnindex++;
                                                                } ?>
                                                            </div>
                                                          <?php } ?>
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                  </td>
                                                </tr>
                                                <?php } ?>
                                              <?php 
                                                  if (($det->validate_papi == 1 && $i % 4 == 0) || $det->validate_papi == 0) {
                                                    $no++;
                                                  }

                                                  if (($det->validate_papi == 1 && $i % 4 == 3) || $det->validate_papi == 0) {
                                                    echo "<tr><td style='padding-bottom:12px'></td></tr>";
                                                  }

                                                  $i++;
                                                } 
                                            } else {?>
                                            <tr>
                                              <td colspan="11" align="center"><span class="fa fa-exclamation-circle"></span> &nbsp;Tidak ada pertanyaan ditemukan!</td>
                                            </tr>
                                            <?php } ?>
                                        </table>

                                      <?php } ?>
                                      </div>
                                      
                                      <?php // } else { ?>
                                       <!--  <table class="table table-hover">
                                          <tr>
                                            <td colspan="11" align="center"><span class="fa fa-exclamation-circle"></span> &nbsp;Asessment telah selesai di-submit oleh anda !</td>
                                          </tr>
                                      </table> -->
                                      <?php // } ?>

                                    </div>
                                    
                                    <div class="box-footer">
                                      <button type="button" id="btnBack" class="btn btn-default pull-left"><span class="fa fa-arrow-left"></span> &nbsp;<strong>Kembali</strong></button>

                                      <?php if ($page > 1) : ?>
                                        <button type="button" id="btnNext" class="btn btn-default pull-right"><strong>Selanjutnya</strong> &nbsp;<span class="fa fa-arrow-right"></span></button>
                                      <?php endif; ?>
                                    </div>

                                  </div>
                                <div class="col-md-4 result-nav" id="resultQuestionNav">
                                  <div class="box">
                                    <div class="box-header">
                                      <div class="result-nav-heading">
                                        <span class="result-nav-symbol" aria-hidden="true">☷</span>
                                        <div>
                                          <h3 class="box-title result-nav-title">Daftar Isi</h3>
                                          <span class="result-nav-hint">Klik untuk navigasi ke soal</span>
                                        </div>
                                      </div>
                                      <div class="result-nav-summary">
                                        <span class="result-nav-stat">Filled <strong><?php echo (int) $jml_filled ?></strong></span>
                                        <span class="result-nav-stat">Not <strong><?php echo max(0, sizeof($detail) - $jml_filled) ?></strong></span>
                                        <span class="result-nav-stat">Correct <strong><?php echo (int) $jml_correct ?></strong></span>
                                        <span class="result-nav-stat">Wrong <strong><?php echo (int) $jml_wrong ?></strong></span>
                                        <?php if ($jml_ungraded > 0) { ?><span class="result-nav-stat">Belum dinilai <strong><?php echo (int) $jml_ungraded ?></strong></span><?php } ?>
                                      </div>
                                    </div>
                                    <div class="box-body" style="max-height: <?php echo floor( (($request->questionShownNum == 1) ? 1000 : $request->questionShownNum) * 2.5) * 44 ?>px;overflow-y: auto">
                                      <table class="table table-bordered table-striped">
                                        <thead>
                                          <th width="28px">No.</th>
                                          <th>Question</th>
                                          <th width="60px">Filled?</th>
                                          <th width="90px">Check</th>
                                        </thead>
                                        <tbody>
                                          <?php 
                                          $no = 1;
                                          if ($request->grouping == 1) {
                                      ?>
                                          <tr id="no-data-row" class="<?php echo (sizeof($category) > 0) ? 'd_none' : '' ?>">
                                            <td colspan="3" align="center">
                                              <span class="fa fa-exclamation-circle"></span> &nbsp;<strong>Tidak data ditemukan!</strong>
                                            </td>
                                          </tr>

                                          <?php 
                                            foreach($category as $cate) : 
                                              if (isset($cateDet[$cate->categoryID]))
                                              {
                                              ?>
                                            <tr class="row-filled">
                                              <td align="center"><?php echo $no ?></td>
                                              <td><a href="javascript:void(0)" class="pageCate" data-page="<?php echo $cateDet[$cate->categoryID] ?>" data-id="<?php echo $cate->categoryID ?>">
                                                <?php if (trim(strip_tags((string) $cate->categoryNm)) === '' || trim(strip_tags((string) $cate->categoryNm)) === '-') { ?>
                                                  Question #<?php echo $no ?>
                                                <?php } else { 
                                                  echo $cate->categoryNm;
                                                } ?>
                                                </a></td>
                                              <td align="center"><input type="checkbox" data-id="<?php echo $cate->categoryID ?>" class="filled" disabled  /></td>
                                              <td><?php
                                                $categoryCorrect = 0; $categoryWrong = 0; $categoryUngraded = 0;
                                                foreach ($detail as $item) {
                                                  if ((string) $item->categoryID !== (string) $cate->categoryID || !isset($responseDet[$item->questionID])) continue;
                                                  if (strpos($responseDet[$item->questionID], 'result-check-correct') !== false) $categoryCorrect++;
                                                  elseif (strpos($responseDet[$item->questionID], 'result-check-wrong') !== false) $categoryWrong++;
                                                  else $categoryUngraded++;
                                                }
                                                if ($categoryCorrect || $categoryWrong) echo (int) $categoryCorrect . ' benar / ' . (int) $categoryWrong . ' salah';
                                                elseif ($categoryUngraded) echo 'Belum dinilai';
                                                else echo '—';
                                              ?></td>
                                            </tr>
                                          <?php 
                                                $no++;
                                              }
                                            endforeach; ?>
                                      <?php 
                                          } else {
                                      ?>
                                          <tr id="no-data-row" class="<?php echo (sizeof($detail) > 0) ? 'd_none' : '' ?>">
                                            <td colspan="3" align="center">
                                              <span class="fa fa-exclamation-circle"></span> &nbsp;<strong>Tidak data ditemukan!</strong>
                                            </td>
                                          </tr>
                                      <?php 
                                          foreach($detail as $det) : ?>

                                        <tr>
                                          <td align="center"><?php echo $no ?></td>
                                          <td><a href="javascript:void(0)" class="pageLink" data-page="<?php echo $pageDet[$det->questionID] ?>" data-id="<?php echo $det->questionID ?>">
                                            <?php if (trim(strip_tags((string) $det->questionCaption)) === '' || trim(strip_tags((string) $det->questionCaption)) === '-') { ?>
                                              Question #<?php echo $no ?>
                                            <?php } else { 
                                              echo $det->questionCaption;
                                            } ?>
                                            </a></td>
                                          <td align="center"><input type="checkbox" disabled <?php echo ($det->jml_done > 0) ? "checked='checked'" : "" ?> /></td>
                                          <td><?php echo isset($responseDet[$det->questionID]) ? $responseDet[$det->questionID] : '—' ?></td>
                                        </tr>
                                      <?php
                                          $no++; 
                                          endforeach; 
                                        }
                                      ?>
                                        </tbody>
                                      </table>
                                    </div>
                                    <div class="box-footer">
                                    </div>
                                  </div>
                                </div>
                                <div style="clear: both"></div>
                                </div>
                                <div class="tab-pane" id="report">
                                  <div class="ara-table-scroll-x">
                                  <table id="ProductTable" class="table table-striped table-bordered">
                                    <thead>
                                      <th width="30px">No.</th>
                                      <th>Category</th>
                                      <th>Value</th>
                                      <th width="100px">Jumlah</th>
                                    </thead>
                                    <tbody>
                                      <?php
                                          $no = 1; 
                                          foreach ($report as $rpt) { ?>
                                        <tr>
                                          <td align="center"><?php echo $no ?>.</td>
                                          <td><?php echo $rpt->categoryNm ?></td>
                                          <td><?php echo $rpt->scoreVal ?></td>
                                          <td align="center"><?php echo $rpt->jmlScore ?></td>
                                        </tr>
                                      <?php
                                            $no++; 
                                          } ?>
                                    </tbody>
                                  </table>
                                  </div>
                                </div>

                            </div>

                          </div>

                        </div>
                      </div>
        <?php } ?>
        </div>
      </div>
    </div>
  </main>
  <?php include "includes/footer3.php"; ?>
  <div class="bootstrap-stuff">
    <div class="d_none" id="div_json" name="div_json"><?php echo $result ?></div>
    <div class="d_none" id="div_groups" name="div_groups"><?php echo json_encode($category) ?></div>
    <?php include "includes/exam/add_category_dialog.php"; ?>
    <?php include "includes/exam/add_exam_dialog.php"; ?>
    <?php include "includes/exam/add_answer_dialog.php"; ?>
  </div>
  <script src="<?php echo base_url(); ?>plugins/ckeditor/ckeditor.js"></script>
  <script>
    (function () {
      function initResponseEditors() {
        var toggle = document.getElementById('btnToggleQuestionNav');
        var layout = document.getElementById('breakdown');
        if (toggle && layout) {
          toggle.addEventListener('click', function () {
            var hidden = layout.classList.toggle('nav-closed');
            toggle.setAttribute('aria-expanded', hidden ? 'false' : 'true');
            toggle.innerHTML = hidden
              ? '<span class="fa fa-eye"></span> Tampilkan Daftar Isi'
              : '<span class="fa fa-eye-slash"></span> Sembunyikan Daftar Isi';
          });
        }
        document.querySelectorAll('.result-page .pageLink, .result-page .pageCate').forEach(function (link) {
          link.addEventListener('click', function (event) {
            event.preventDefault();
            var id = this.getAttribute('data-id');
            var prefix = this.classList.contains('pageCate') ? 'group_' : 'question_';
            var target = document.getElementById(prefix + id);
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
          });
        });
        document.querySelectorAll('.result-page .question-page b').forEach(function (label) {
          if (label.textContent.trim().toLowerCase() === 'score :') label.style.display = 'none';
        });
        if (typeof CKEDITOR === 'undefined') return;
        document.querySelectorAll('textarea.essay-response').forEach(function (field) {
          if (CKEDITOR.instances[field.id]) return;
          CKEDITOR.replace(field.id, {
            readOnly: true,
            height: 650,
            resize_enabled: true,
            removePlugins: 'elementspath',
            // Konten lama menggunakan tabel, format dokumen, dan atribut gaya.
            allowedContent: true,
            disallowedContent: 'script; iframe; object; embed; form; *[on*]'
          });
        });
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initResponseEditors);
      } else {
        initResponseEditors();
      }
    }());
  </script>
</body>
</html>
