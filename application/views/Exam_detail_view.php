<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Assessment</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .classroom-detail-page .detail-shell {
      background: #f4f4f5;
      border-radius: 20px;
      padding: 24px;
    }

    .classroom-detail-page .detail-card {
      background: #ffffff;
      border: 1px solid #f1f5f9;
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
      padding: 24px;
    }

    .classroom-detail-page .section-title {
      align-items: center;
      color: #27272a;
      display: flex;
      font-size: 16px;
      font-weight: 800;
      gap: 10px;
      letter-spacing: 0;
      margin: 0 0 18px;
    }

    .classroom-detail-page .section-title .fa {
      align-items: center;
      background: #e0f2fe;
      border-radius: 10px;
      color: #0284c7;
      display: inline-flex;
      height: 34px;
      justify-content: center;
      width: 34px;
    }

    .classroom-detail-page .table-responsive-wrap {
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      overflow-x: auto;
      width: 100%;
    }

    .classroom-detail-page .table-responsive-wrap::-webkit-scrollbar {
      height: 8px;
    }

    .classroom-detail-page .table-responsive-wrap::-webkit-scrollbar-track {
      background: #f4f4f5;
      border-radius: 999px;
    }

    .classroom-detail-page .table-responsive-wrap::-webkit-scrollbar-thumb {
      background: #bae6fd;
      border-radius: 999px;
    }

    .classroom-detail-page .table-responsive-wrap::-webkit-scrollbar-thumb:hover {
      background: #7dd3fc;
    }

    .classroom-detail-page .table-bordered {
      border: 0;
      border-collapse: separate;
      border-radius: 14px;
      border-spacing: 0;
      margin-bottom: 0;
      min-width: 760px;
      overflow: hidden;
      width: 100%;
    }

    .classroom-detail-page .table-bordered th,
    .classroom-detail-page .table-bordered td {
      border-color: #e5e7eb;
      color: #3f3f46;
      font-size: 12px;
      line-height: 1.45;
      padding: 12px 14px;
      vertical-align: middle !important;
    }

    .classroom-detail-page .table-bordered th {
      background: #f8fafc;
      color: #475569;
      font-weight: 800;
      white-space: nowrap;
    }

    .classroom-detail-page .table-hover > tbody > tr:hover {
      background-color: #f0f9ff;
    }

    .classroom-detail-page .info-table {
      min-width: 0;
    }

    .classroom-detail-page .info-table td:first-child {
      background: #f8fafc;
      color: #52525b;
      font-weight: 800;
      width: 30%;
    }

    .classroom-detail-page .nav-tabs-custom {
      border-radius: 18px;
      box-shadow: none;
      margin-bottom: 0;
    }

    .classroom-detail-page .nav-tabs {
      align-items: center;
      border-bottom: 1px solid #e5e7eb;
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 24px;
      padding-bottom: 12px;
    }

    .classroom-detail-page .nav-tabs > li {
      float: none;
      margin-bottom: 0;
    }

    .classroom-detail-page .nav-tabs > li > a {
      background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);
      border: 0 !important;
      border-radius: 10px;
      color: #71717a;
      font-size: 12px;
      font-weight: 800;
      line-height: 1;
      margin-right: 0;
      padding: 14px 18px;
      transition: all 0.2s ease;
    }

    .classroom-detail-page .nav-tabs > li > a:hover {
      color: #0284c7;
      opacity: 0.9;
    }

    .classroom-detail-page .nav-tabs > li.active > a,
    .classroom-detail-page .nav-tabs > li.active > a:focus,
    .classroom-detail-page .nav-tabs > li.active > a:hover {
      background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);
      border: 0 !important;
      color: #ffffff;
      box-shadow: 0 4px 10px rgba(1, 167, 230, 0.25);
    }

    .classroom-detail-page .action-bar {
      align-items: center;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: flex-end;
      margin-bottom: 16px;
    }

    .classroom-detail-page .primary-action,
    .classroom-detail-page .table-action-primary {
      background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);
      border: 0;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(1, 167, 230, 0.22);
      color: #ffffff !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 800;
      gap: 6px;
      min-height: 38px;
      padding: 9px 14px;
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .classroom-detail-page .primary-action:hover,
    .classroom-detail-page .table-action-primary:hover {
      color: #ffffff !important;
      opacity: 0.9;
      text-decoration: none;
      transform: translateY(-1px);
    }

    .classroom-detail-page .table-action-muted {
      background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%);
      border: 0;
      border-radius: 10px;
      color: #52525b;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 800;
      min-height: 34px;
      padding: 8px 12px;
      white-space: nowrap;
    }

    .classroom-detail-page .dropdown-toggle {
      /*background: #ffffff !important;*/
      /*border: 1px solid #e5e7eb !important;*/
      border-radius: 10px !important;
      color: #fff !important;
      font-size: 12px !important;
      font-weight: 800 !important;
      min-height: 34px;
      padding: 8px 12px !important;
    }

    .classroom-detail-page .dropdown-menu {
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      box-shadow: 0 16px 35px rgba(15, 23, 42, 0.12);
      padding: 8px;
    }

    .classroom-detail-page .dropdown-menu > li > a {
      border-radius: 8px;
      color: #52525b;
      font-size: 12px;
      font-weight: 700;
      padding: 9px 10px;
    }

    .classroom-detail-page .dropdown-menu > li > a:hover {
      background: #f0f9ff;
      color: #0284c7;
    }


    /* Custom Manage Popup */
    .classroom-detail-page .manage-wrap {
      position: relative;
      display: inline-block;
    }

    .classroom-detail-page .btn-manage {
      /*background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%) !important;*/
      border: 0 !important;
      border-radius: 10px !important;
      color: #ffffff !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      font-size: 12px !important;
      font-weight: 800 !important;
      min-height: 34px;
      padding: 8px 13px !important;
      box-shadow: 0 4px 10px rgba(1, 167, 230, 0.22);
      white-space: nowrap;
    }

    .classroom-detail-page .btn-manage:hover,
    .classroom-detail-page .btn-manage:focus {
      color: #ffffff !important;
      opacity: 0.92;
      outline: none;
      transform: translateY(-1px);
    }

    .classroom-detail-page .manage-menu {
      display: none;
      position: fixed;
      z-index: 99999;
      min-width: 210px;
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      box-shadow: 0 16px 35px rgba(15, 23, 42, 0.16);
      padding: 8px;
      list-style: none;
      text-align: left;
      margin: 0;
    }

    .classroom-detail-page .manage-menu > li > a {
      display: block;
      border-radius: 8px;
      color: #52525b;
      font-size: 12px;
      font-weight: 700;
      padding: 9px 10px;
      text-decoration: none;
      white-space: nowrap;
    }

    .classroom-detail-page .manage-menu > li > a:hover,
    .classroom-detail-page .manage-menu > li > a:focus {
      background: #f0f9ff;
      color: #0284c7;
      text-decoration: none;
    }

    .classroom-detail-page .manage-menu > li > a.text-red-500 {
      color: #ef4444 !important;
    }

    .classroom-detail-page .manage-menu > li > a.text-red-500:hover {
      background: #fef2f2;
      color: #dc2626 !important;
    }

    .classroom-detail-page .manage-menu .divider {
      height: 1px;
      margin: 6px 0;
      overflow: hidden;
      background-color: #e5e7eb;
    }
  </style>
</head>

<body class="classroom-detail-page bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'assessment'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url() ?>dist/img/bg-banner-all.png" class="w-full h-full object-cover object-center" onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">Data Assessment</h2>
        </div>
      </div>

      <?php if (isset($request)) { ?>        
        <input type="hidden" id="hid_id" name="hid_id" value="<?php echo $req ?>" />
        
        <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6">
          <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 text-center">Informasi Assessment</h3>
            <div class="overflow-x-auto">
              <table class="table table-bordered table-hover w-full">
                <tbody>
                  <tr>
                    <td width="25%"><strong>Judul Exam</strong></td>
                    <td><?php echo $request->examTitle ?></td>
                  </tr>
                  <tr>
                    <td><strong>Tgl Mulai</strong></td>
                    <td><?php echo ($request->startDt != "") ? date('d M Y H:i', strtotime($request->startDt)) : "-" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Tgl Selesai</strong></td>
                    <td><?php echo ($request->endDt != "") ? date('d M Y H:i', strtotime($request->endDt)) : "-" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Durasi</strong></td>
                    <td><?php echo $request->duration ?> <?php echo $request->durationNm ?></td>
                  </tr>
                  <tr>
                    <td><strong>Grace Period</strong></td>
                    <td><?php echo $request->graceDuration ?> <?php echo $request->graceDurationNm ?></td>
                  </tr>
                  <tr>
                    <td><strong>Num Questions in Page</strong></td>
                    <td><?php echo $request->questionShownNum ?> Questions</td>
                  </tr>
                  <tr>
                    <td><strong>Mandatory?</strong></td>
                    <td><?php echo ($request->mandatory == 1) ? "Yes" : "No" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Can Retake?</strong></td>
                    <td><?php echo ($request->retake == 1) ? "Yes" : "No" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Shuffle?</strong></td>
                    <td><?php echo ($request->shuffle == 1) ? "Yes" : "No" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Open Result ?</strong></td>
                    <td><?php echo ($request->openResult == 1) ? "Yes" : "No" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Link Prev Result ?</strong></td>
                    <td><?php echo ($request->linkPrevResult == 1) ? "Yes" : "No" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Aktif?</strong></td>
                    <td><?php echo ($request->active == 1) ? "Yes" : "No" ?></td>
                  </tr>
                  <tr>
                    <td><strong>Panduan Pengerjaan</strong></td> 
                    <td><?php echo $request->description2 ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Kategori Pertanyaan</h3>
            <div class="mb-4 text-right">
              <a id="btnAddCate" href="javascript:void(0)">
                <button type="button" class="bg-gradient-to-r from-[#53D0FF] to-[#01A7E6] text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:opacity-90"><span class="fa fa-plus"></span> &nbsp;Buat Kategori</button>
              </a>
            </div>
            <div class="overflow-x-auto">
              <table id="ProductTable" class="table table-bordered table-hover w-full">
                <thead>
                  <tr>
                    <th width="30px" class="text-center">No.</th>
                    <th width="190px">Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="120px">Tgl Buat</th>
                    <th width="80px" class="text-center">Val DISC?</th>
                    <th width="80px" class="text-center">Aktif?</th>
                    <th width="160px"></th>
                  </tr>   
                </thead>
                <tbody id="tbod">
                  <?php 
                    $i = 0;
                    foreach ($category as $cate) { ?>
                    <tr>
                      <td align="center"><?php echo $i+1 ?>.</td>
                      <td><?php echo $cate->categoryNm ?> <input type="hidden" name="categoryID<?php echo $i ?>" id="categoryID<?php echo $i ?>" value="<?php echo $cate->categoryID ?>" /></td>
                      <td><?php echo ($cate->description == null) ? "-" : $cate->description ?></td>
                      <td><?php echo date('d M Y H:i',strtotime($cate->last_update)) ?></td>
                      <td align="center"><input type="checkbox" disabled <?php echo $cate->validate_papi == 1 ? "checked" : "" ?> value="1" class="w-4 h-4 accent-sky-500" /></td>
                      <td align="center"><input type="checkbox" disabled <?php echo $cate->active == 1 ? "checked" : "" ?> value="1" class="w-4 h-4 accent-sky-500" /></td>
                      <td class="text-center space-y-1">
                        <button type="button" class="bg-yellow-500 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-yellow-600 btnUpdateCate" data-id='<?php echo $cate->categoryID ?>' ><span class="fa fa-pencil"></span> &nbsp;Edit</button> 
                        <button type="button" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-red-600 btnDeleteCate" data-id='<?php echo $cate->categoryID ?>' ><span class="fa fa-remove"></span> &nbsp;Hapus</button>
                      </td>
                    </tr>
                  <?php $i++; } ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Pertanyaan</h3>
            <input type="hidden" id="indexInsert" name="indexInsert" value="<?php echo sizeof($detail) ?>" />
            <div class="mb-4 text-right space-x-2">
              <a href="<?php echo base_url() ?>report/exportQuestion?examID=<?php echo $req ?>" target="_blank" class="inline-block bg-green-500 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:bg-green-600"><span class="fa fa-file-excel-o"></span> &nbsp;Export Question</a>
              <button type="button" class="bg-blue-500 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:bg-blue-600" id="btnImport"><span class="fa fa-upload"></span> &nbsp;Import Data</button>
              <a id="btnAdd" href="javascript:void(0)" class="inline-block bg-gradient-to-r from-[#53D0FF] to-[#01A7E6] text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:opacity-90">
                <span class="fa fa-plus"></span> &nbsp;Buat Pertanyaan
              </a>
            </div>
            <div class="overflow-x-auto">
              <table id="branchTable" class="table table-bordered table-hover w-full">
                <thead>
                  <tr>
                    <th width="27px" class="text-center">No.</th>
                    <th width="540px">Pertanyaan</th>
                    <th width="110px">Kategori</th>
                    <th width="100px">Jenis</th>
                    <th width="30px" class="text-center">Urutan</th>
                    <th width="40px" class="text-center">Test Qst?</th>
                    <th width="40px" class="text-center">Shuffle Ans?</th>
                    <th width="90px">Tgl Buat</th>
                    <th width="40px" class="text-center">Aktif?</th>
                    <th width="320px"></th>
                  </tr>   
                </thead>
                <tbody id="tbod">
                  <?php 
                  $i = 0;
                    foreach ($detail as $det) : ?>
                    <tr>
                      <td align="center"><?php echo $i+1 ?>.</td>
                      <td><?php echo $det->questionText ?> <input type="hidden" name="questionID<?php echo $i ?>" id="questionID<?php echo $i ?>" value="<?php echo $det->questionID ?>" /></td>
                      <td><?php echo ($det->categoryNm == null) ? "-" : $det->categoryNm ?></td>
                      <td><?php echo $det->typeNm ?></td>
                      <td align="center"><?php echo $det->questionSeq ?></td>
                      <td align="center"><input type="checkbox" disabled <?php echo $det->multipleAnswer == 1 ? "checked" : "" ?> value="1" class="w-4 h-4 accent-sky-500" /></td>
                      <td align="center"><input type="checkbox" disabled <?php echo $det->shuffleAnswer == 1 ? "checked" : "" ?> value="1" class="w-4 h-4 accent-sky-500" /></td>
                      <td><?php echo date('d M Y H:i',strtotime($det->last_update)) ?></td>
                      <td align="center"><input type="checkbox" disabled <?php echo $det->active == 1 ? "checked" : "" ?> value="1" class="w-4 h-4 accent-sky-500" /></td>
                      <td class="text-center space-x-1">
                        <button type="button" class="bg-yellow-500 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-yellow-600 btnUpdate" data-id='<?php echo $det->questionID ?>' ><span class="fa fa-pencil"></span> &nbsp;Edit</button> 
                        <button type="button" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-red-600 btnDelete" data-id='<?php echo $det->questionID ?>' ><span class="fa fa-remove"></span> &nbsp;Hapus</button>
                      </td>
                    </tr>
                  <?php 
                    $i++;
                  endforeach;
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php } ?>

    </div>
  </main>
  <?php include "includes/footer3.php" ?>
  <div class="bootstrap-stuff">
    <?php include "includes/exam/add_category_dialog.php"; ?>
    <?php include "includes/exam/add_exam_dialog.php"; ?>
    <?php include "includes/exam/add_answer_dialog.php"; ?>
    <?php include "includes/import-exam-dialog.php"; ?>
  </div>
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/exam.js"></script>
</body>
</html>

