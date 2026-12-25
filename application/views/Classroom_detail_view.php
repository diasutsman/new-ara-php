<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Ruang Kelas</title>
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

  <?php $this->load->view('includes/new_header'); ?>

  <input type="hidden" id="hid_src" name="hid_src" value="<?php echo $src ?>" />
  <input type="hidden" id="hid_class" name="hid_class" value="<?php echo $request->classID ?>" />

  <?php $sidebar_active = 'assessment_room'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url() ?>dist/img/bg-banner-all.png" class="w-full h-full object-cover object-center" onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-6 sm:p-8">
          <h2 class="text-white text-xl font-bold">Data Ruang Kelas</h2>
        </div>
      </div>

      <?php if (isset($request)) { ?>        
        <div class="detail-shell mb-6">
          <div class="detail-card">
            <div class="nav-tabs-custom">
              <ul class="nav nav-tabs mb-6">
                  <li class="active"><a href="#information" data-toggle="tab">Informasi Kelas</a></li>
                  <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                    <li><a href="#competency" data-toggle="tab">Kompetensi</a></li>
                    <li><a href="#category" data-toggle="tab">Categories</a></li>
                  <?php endif; ?>
                  <li><a href="#exam" data-toggle="tab">Assessment</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane active" id="information">
                  
                  <div class="mb-8">
                    <h3 class="section-title"><span class="fa fa-newspaper-o"></span>Informasi Ruang Assessment</h3>
                    <div class="table-responsive-wrap">
                    <table class="table table-bordered table-hover info-table">
                      <tbody>
                        <tr>
                          <td width="30%"><strong>Nama Kelas</strong></td>
                          <td><?php echo $request->classNm ?></td>
                        </tr>
                        <tr>
                          <td><strong>Tgl Pengambilan Test</strong></td>
                          <td><?php echo date('d F Y', strtotime($request->startDt)) ?></td>
                        </tr>
                        <tr>
                          <td><strong>Deskripsi</strong></td> 
                          <td><?php echo $request->info ?></td>
                        </tr>
                      </tbody>
                    </table>
                    </div>
                  </div>

                  <div>
                    <h3 class="section-title"><span class="fa fa-users"></span>Daftar Peserta Assessment</h3>
                    <input type="hidden" id="indexInsert" name="indexInsert" value="<?php echo sizeof($detail) ?>" />
                    <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                      <div class="action-bar">
                        <a href="#enroll-dialog" data-toggle="modal">
                          <button type="button" class="primary-action"><span class="fa fa-plus"></span>Enroll User</button>
                        </a>
                      </div>
                    <?php endif; ?>
                    <div class="table-responsive-wrap">
                      <table id="acceptedMenu" class="table table-bordered table-hover w-full">
                        <thead>
                          <tr>
                            <th width="30px" class="text-center">No.</th>
                            <th>Username</th>
                            <th>Nama Peserta</th>
                            <th width="140px">NIP</th>
                            <th width="120px">Position</th>
                            <th width="160px">Jabatan</th>
                            <th width="200px">Unit Kerja</th>
                            <th width="130px">Tgl Join</th>
                            <?php if ($this->session->userdata("position") == POSITION_ADMIN || $this->session->userdata("position") == POSITION_ASSESSOR) : ?>
                              <th width="90px" class="text-center">Aktif?</th>
                              <th width="120px"></th>
                            <?php endif; ?>
                          </tr>   
                        </thead>
                        <tbody id="tbod">
                          <?php 
                          $i = 0;
                            foreach ($detail as $det) : ?>
                            <tr>
                              <td align="center"><?php echo $i+1 ?>.</td>
                              <td><?php echo $det->username ?></td>
                              <td><?php echo $det->employee_name ?> <input type="hidden" name="detailID<?php echo $i ?>" id="detailID<?php echo $i ?>" value="<?php echo $det->detailID ?>" /></td>
                              <td><?php echo $det->nip ?></td>
                              <td><?php echo $det->position ?></td>
                              <td><?php echo $det->jabatan ?></td>
                              <td><?php echo $det->unker ?></td>
                              <td><?php echo date('d M Y H:i',strtotime($det->joinDt)) ?></td>
                              <?php if ($this->session->userdata("position") == POSITION_ADMIN || $this->session->userdata("position") == POSITION_ASSESSOR) : ?>
                                <td align="center"><input type="checkbox" disabled name="isExpired" id="isExpired" <?php echo $det->active == 1 ? "checked" : "" ?> value="1" class="w-4 h-4 accent-sky-500" /></td>
                                <td class="text-center">
                                  <div class="manage-wrap">
                                    <button class="btn-manage js-manage-btn flex items-center gap-1 h-7 px-3 bg-cyan-600 rounded-md text-white text-xs font-bold hover:bg-cyan-700 transition-all" type="button">
                                      Manage 
                                      <svg class="w-3.5 h-2" fill="currentColor" viewBox="0 0 14 8">
                                        <path d="M7 8L0 1h14z"></path>
                                      </svg>
                                    </button>
                                    <ul class="manage-menu">
                                      <li><a href="javascript:void(0)" data-id="<?php echo $det->userID ?>" class="btViewResult2">View Result</a></li>
                                      <li><a href="<?php echo base_url() ?>potential?userID=<?php echo $det->userID ?>&classID=<?php echo $req ?>" target="_blank" class="btInputAssessment">Input Assessment</a></li>
                                      <li><a href="javascript:void(0)" data-id="<?php echo $det->userID ?>" data-name="<?php echo $det->employee_name ?>" class="btViewSpecial">Special Report</a></li>
                                      <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                                        <li class="divider"></li>
                                        <li><a href="javascript:void(0)" name="deleteButton" id="deleteButton" onclick="deleteRow('<?php echo $det->detailID ?>','<?php echo $req ?>')" class="text-red-500">Remove</a></li>
                                      <?php endif; ?>
                                    </ul>
                                  </div>
                                </td>
                              <?php endif; ?>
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

                <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                  <div class="tab-pane" id="competency">
                    <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                      <div class="action-bar">
                        <a href="<?php echo base_url(); ?>Kompetensi/add_type_view?classID=<?php echo $req ?>">
                          <button type="button" class="primary-action"><span class="fa fa-plus"></span>Buat Kompetensi</button>
                        </a>
                      </div>
                    <?php endif; ?>
                    <div class="table-responsive-wrap">
                      <table id="competencyTable" class="table table-bordered table-hover w-full">
                        <thead>
                          <tr>
                            <th class="text-center" width="27px">No.</th>
                            <th width="180px">Nama Kompetensi</th>
                            <th>Deskripsi</th>
                            <th width="50px" class="text-center">Standar</th>
                            <th width="60px" class="text-center">Urutan</th>
                            <th width="80px" class="text-center">Show Ket?</th>
                            <th width="100px">Tgl Buat</th>
                            <th width="50px" class="text-center">Active?</th>
                            <th width="120px"></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          foreach ($kompetensi as $key =>$value) {
                            $i++;
                            ?>
                            <tr>
                              <td align="center"><?php echo $i ?>.</td>
                              <td><?php echo $value->kompetensiNm ?></td>
                              <td><?php echo $value->info ?></td>
                              <td align="center"><?php echo $value->standar ?></td>
                              <td align="center"><?php echo $value->kompetensiSeq ?></td>
                              <td align="center"><input type="checkbox" disabled <?php echo $value->showKet == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                              <td><?php echo date('d M Y H:i', strtotime($value->last_update)) ?></td>
                              <td align="center"><input type="checkbox" disabled <?php echo $value->active == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                              <td class="text-center">
                                <div class="flex items-center gap-1">
                                  <div x-data="{ open: false }" class="relative manage-dropdown">
                                    <button type="button"
                                      @click="open = !open; $nextTick(() => window.positionManageDropdown($el))"
                                      @click.outside="open = false"
                                      class="manage-btn flex items-center gap-1 h-7 px-3 bg-cyan-600 rounded-md text-white text-xs font-bold hover:bg-cyan-700 transition-all">
                                      Manage
                                      <svg class="w-3.5 h-2" fill="currentColor" viewBox="0 0 14 8">
                                        <path d="M7 8L0 1h14z" />
                                      </svg>
                                    </button>

                                    <div x-show="open"
                                      x-transition
                                      x-cloak
                                      style="display:none"
                                      class="manage-popup fixed w-44 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-[99999] text-left">
                                      <a href="javascript:void(0)" data-title="<?php echo $value->kompetensiNm ?>" data-id="<?php echo $value->kompetensiID ?>" class="btCopyKomp block px-4 py-2 text-sm text-zinc-600 hover:bg-red-50">Copy</a>
                                      <a href="<?php echo base_url(); ?>Kompetensi/update?d=<?php echo $value->kompetensiID ?>&classID=<?php echo $req ?>" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-red-50">Edit</a>
                                      <a href="javascript:void(0)" onclick="confirmation4('<?php echo $value->kompetensiID ?>','<?php echo $req ?>')" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Remove</a>
                                    </div>
                                  </div>
                                </div>             
                              </td>
                              </tr>
                              <?php
                            }
                            ?>
                          </tbody>
                        </table>
                    </div>
                  </div>

                  <div class="tab-pane" id="category">
                    <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                      <div class="action-bar">
                        <a href="<?php echo base_url(); ?>Category/add_type_view?classID=<?php echo $req ?>">
                          <button type="button" class="primary-action"><span class="fa fa-plus"></span>Buat Kategori</button>
                        </a>
                      </div>
                    <?php endif; ?>
                    <div class="table-responsive-wrap">
                      <table id="branchTable" class="table table-bordered table-hover w-full">
                        <thead>
                          <tr>
                            <th class="text-center" width="27px">No.</th>
                            <th width="190px">Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="110px">Kamus Penilaian</th>
                            <th width="110px">Rule Engine</th>
                            <th width="95px">Group</th>
                            <th width="100px">Tgl Buat</th>
                            <th width="50px" class="text-center">Active?</th>
                            <th width="120px"></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          foreach ($category as $key =>$value) {
                            $i++;
                            ?>
                            <tr>
                              <td align="center"><?php echo $i ?>.</td>
                              <td><?php echo $value->categoryNm ?></td>
                              <td><?php echo $value->description ?></td>
                              <td><?php echo $value->dict_categoryNm ?></td>
                              <td><?php echo $value->ruleNm ?></td>
                              <td><?php echo $value->typeGroup ?></td>
                              <td><?php echo date('d M Y H:i', strtotime($value->last_update)) ?></td>
                              <td align="center"><input type="checkbox" disabled <?php echo $value->active == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                              <td class="text-center">
                                <div class="manage-wrap">
                                  <button
                                    type="button"
                                    class="btn-manage js-manage-btn flex items-center gap-1 h-7 px-3 bg-cyan-600 rounded-md text-white text-xs font-bold hover:bg-cyan-700 transition-all">
                                    Manage
                                    <svg class="w-3.5 h-2" fill="currentColor" viewBox="0 0 14 8">
                                      <path d="M7 8L0 1h14z"></path>
                                    </svg>
                                  </button>

                                  <ul class="manage-menu">
                                    <li>
                                      <a href="javascript:void(0)"
                                         class="btCopyCate"
                                         data-title="<?php echo html_escape($value->categoryNm) ?>"
                                         data-id="<?php echo $value->categoryID ?>">
                                        Copy
                                      </a>
                                    </li>
                                    <li>
                                      <a href="<?php echo base_url(); ?>Category/update?d=<?php echo $value->categoryID ?>&classID=<?php echo $req ?>">
                                        Edit
                                      </a>
                                    </li>
                                    <li class="divider"></li>
                                    <li>
                                      <a href="javascript:void(0)"
                                         onclick="confirmation3('<?php echo $value->categoryID ?>','<?php echo $req ?>')"
                                         class="text-red-500">
                                        Remove
                                      </a>
                                    </li>
                                  </ul>
                                </div>
                              </td>
                              </tr>
                              <?php
                            }
                            ?>
                          </tbody>
                        </table>
                    </div>
                  </div>
                <?php endif; ?>

                <div class="tab-pane" id="exam">
                  <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                    <div class="action-bar">
                      <a href="<?php echo base_url(); ?>Assessment/add_request_view?classID=<?php echo $req ?>">
                        <button type="button" class="primary-action"><span class="fa fa-plus"></span>Buat Assessment</button>
                      </a>
                    </div>
                  <?php endif; ?>
                  <div class="table-responsive-wrap">
                    <table id="ProductTable" class="table table-bordered table-hover w-full">
                      <thead>
                        <tr>
                          <th class="text-center" width="27px">No.</th>
                          <th>Judul Assessment</th>
                          <th width="115px">Kategori</th>
                          <th width="90px">Waktu</th>
                          <th width="60px">Durasi</th>
                          <th width="60px">Grace</th>
                          <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                            <th width="40px" class="text-center">Mandatory?</th>
                            <th width="40px" class="text-center">Shuffle?</th>
                          <?php endif; ?>
                          <th width="40px" class="text-center">Stop Gap?/<br/>Proceed?</th>
                          <th width="55px" class="text-center">Jml Soal</th>
                          <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                            <th width="25px" class="text-center">Seq</th>
                          <?php endif; ?>
                          <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                            <th width="30px" class="text-center">Active?</th>
                          <?php endif; ?>
                          <th width="80px"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 0;
                        foreach ($exam as $key =>$value) {
                          $i++;
                          ?>
                          <tr>
                            <td align="center"><?php echo $i ?>.</td>
                            <td><?php echo $value->examTitle ?></td>
                            <td><?php echo $value->categoryNm == null ? "-" : $value->categoryNm ?></td>
                            <td><?php echo ($value->startDt != null) ? date('d M Y H:i', strtotime($value->startDt)) : "-" ?> <b>s/d</b> <?php echo ($value->endDt != null) ? "<br/>".date('d M Y H:i', strtotime($value->endDt)) : "-" ?></td>
                            <td><?php echo $value->duration ?> <?php echo $value->durationNm ?></td>
                            <td><?php echo $value->graceDuration ?> <?php echo $value->graceDurationNm ?></td>
                            <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                              <td align="center"><input type="checkbox" disabled <?php echo $value->mandatory == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                              <td align="center"><input type="checkbox" disabled <?php echo $value->shuffle == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                            <?php endif; ?>
                            <td align="center">
                              <input type="checkbox" disabled <?php echo $value->stopGap == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /><br/>
                              <input type="checkbox" disabled <?php echo $value->proceed == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" />
                            </td>
                            <td align="center"><?php echo $value->jml_soal ?> soal</td>
                            <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                              <td align="center"><?php echo $value->examSeq ?></td>
                            <?php endif; ?>
                            <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                              <td align="center"><input type="checkbox" disabled <?php echo $value->active == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                            <?php endif; ?>
                            <td class="text-center">

                              <?php if ($this->session->userdata("position") == POSITION_PESERTA) { ?>
                                <?php if (($value->retake == 1 && $value->jml_response > 0) || $value->jml_response == 0) { ?>
                                  <a href="<?php echo base_url(); ?>Exam/Test?d=<?php echo $value->examID ?>" class="table-action-primary mb-1">Take Exam</a>
                                <?php } else { ?>
                                  <button class="table-action-muted mb-1" disabled>-Taken-</button>
                                <?php } ?>
                              <?php } else { ?>
                                  <a href="<?php echo base_url(); ?>Exam/Test?d=<?php echo $value->examID ?>" class="table-action-primary mb-1">Simulation</a>
                              <?php } ?>

                              <?php if ($this->session->userdata("position") == POSITION_ADMIN || $this->session->userdata("position") == POSITION_ASSESSOR) : ?>
                                <div class="manage-wrap">
                                  <button class="btn-manage js-manage-btn flex items-center gap-1 h-7 px-3 bg-cyan-600 rounded-md text-white text-xs font-bold hover:bg-cyan-700 transition-all" type="button">
                                    Manage 
                                    <svg class="w-3.5 h-2" fill="currentColor" viewBox="0 0 14 8">
                                        <path d="M7 8L0 1h14z"></path>
                                      </svg>
                                  </button>
                                  <ul class="manage-menu">
                                    <li><a href="javascript:void(0)" data-id="<?php echo $value->examID ?>" class="btViewResult">View Result</a></li>

                                    <li><a href="<?php echo base_url() ?>Report/exportResult?examID=<?php echo $value->examID ?>"  class="btViewExcel" target="_blank">View Excel (Code)</a></li>
                                    <li><a href="<?php echo base_url() ?>Report/exportResult2?examID=<?php echo $value->examID ?>"  class="btViewExcel" target="_blank">View Excel (Value)</a></li>
                                    <li><a href="<?php echo base_url() ?>Report/exportResult4?examID=<?php echo $value->examID ?>"  class="btViewExcel" target="_blank">View Excel (Value Int)</a></li>
                                    <?php if ($value->checkable == 1) { ?>
                                      <li><a href="<?php echo base_url() ?>Report/exportResult3?examID=<?php echo $value->examID ?>"  class="btViewExcel" target="_blank">View Excel (Check)</a></li>
                                    <?php } ?>
                                    <?php if ($this->session->userdata("position") == POSITION_ADMIN) : ?>
                                      <li class="divider"></li>
                                      <li><a href="<?php echo base_url(); ?>Exam/View?d=<?php echo $value->examID ?>">View</a></li>
                                      <li><a href="javascript:void(0)" class="btCopyExam" data-title="<?php echo $value->examTitle ?>" data-id="<?php echo $value->examID ?>">Copy</a></li>
                                      <li><a href="javascript:void(0)" class="btCrossCopyExam" data-title="<?php echo $value->examTitle ?>" data-id="<?php echo $value->examID ?>">Cross Copy</a></li>
                                      <li><a href="<?php echo base_url(); ?>Assessment/edit_request_view?d=<?php echo $value->examID ?>&classID=<?php echo $req ?>">Edit</a></li>
                                      <li class="divider"></li>
                                      <li><a href="javascript:void(0)" name="deleteButton" id="deleteButton" onclick="confirmation2('<?php echo $value->examID ?>','<?php echo $req ?>')" class="text-red-500">Remove</a></li>
                                    <?php endif; ?>
                                  </ul>
                                </div>
                              <?php endif; ?>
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
          </div>
        </div>
      <?php } ?>

    </div>
  </main>

  <div class="bootstrap-stuff">
    <?php include "includes/popup_enroll.php"; ?>
    <?php include "includes/popup_video.php"; ?>
    <?php include "includes/class/popup_class.php"; ?>
    <?php include "includes/class/popup_class2.php"; ?>
    <?php include "includes/class/popup_category.php"; ?>
    <?php include "includes/class/popup_kompetensi.php"; ?>
    <?php include "includes/class/popup_result.php"; ?>
    <?php include "includes/class/popup_report.php"; ?>
    <?php include "includes/class/popup_special.php"; ?>
  </div>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/classroom.js?t=<?php echo time() ?>"></script>

  <script>
    /* Dipakai oleh dropdown Alpine pada tab Kompetensi. */
    window.positionManageDropdown = function (button) {
      setTimeout(function () {
        var wrapper = button.closest('.manage-dropdown');
        var popup = wrapper ? wrapper.querySelector('.manage-popup') : null;

        if (!popup) return;

        var rect = button.getBoundingClientRect();
        var popupWidth = popup.offsetWidth || 176;
        var popupHeight = popup.offsetHeight || 130;
        var margin = 10;
        var gap = 6;
        var left = rect.right - popupWidth;
        var top = rect.bottom + gap;

        if (left < margin) left = margin;
        if (left + popupWidth > window.innerWidth - margin) {
          left = window.innerWidth - popupWidth - margin;
        }

        if (top + popupHeight > window.innerHeight - margin) {
          top = rect.top - popupHeight - gap;
        }

        if (top < margin) top = margin;

        popup.style.position = 'fixed';
        popup.style.left = Math.round(left) + 'px';
        popup.style.top = Math.round(top) + 'px';
        popup.style.zIndex = '999999';
      }, 10);
    };

    $(function () {
      var pageSelector = '.classroom-detail-page';

      /* Handler tab manual agar stabil dengan Bootstrap/Tailwind. */
      $(document)
        .off('click.classroomTabs', pageSelector + ' .nav-tabs a')
        .on('click.classroomTabs', pageSelector + ' .nav-tabs a', function (e) {
          e.preventDefault();

          var target = $(this).attr('href');
          if (!target || target.charAt(0) !== '#') return;

          $(pageSelector + ' .nav-tabs li').removeClass('active');
          $(this).parent('li').addClass('active');

          $(pageSelector + ' .tab-pane').removeClass('active in').hide();
          $(target).addClass('active in').show();

          $(pageSelector + ' .manage-menu').hide();
        });

      $(pageSelector + ' .tab-pane').hide();
      $(pageSelector + ' .tab-pane.active').show();

      /* Pastikan hanya satu handler Manage jQuery yang aktif. */
      $(document).off('.manageDropdown');

      $(document).on('click.manageDropdown', '.js-manage-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var $button = $(this);
        var $menu = $button.closest('.manage-wrap').children('.manage-menu');

        $(pageSelector + ' .manage-menu').not($menu).hide();

        if ($menu.is(':visible')) {
          $menu.hide();
          return;
        }

        /* Render sementara agar ukuran menu bisa dihitung. */
        $menu.css({
          display: 'block',
          visibility: 'hidden',
          position: 'fixed',
          top: 0,
          left: 0,
          maxHeight: 'none',
          overflowY: 'visible',
          zIndex: 999999
        });

        var rect = this.getBoundingClientRect();
        var menuWidth = $menu.outerWidth() || 210;
        var menuHeight = $menu.outerHeight() || 120;
        var viewportWidth = window.innerWidth;
        var viewportHeight = window.innerHeight;
        var margin = 10;
        var gap = 6;
        var left = rect.right - menuWidth;
        var availableBelow = viewportHeight - rect.bottom - gap - margin;
        var availableAbove = rect.top - gap - margin;
        var openBelow = availableBelow >= menuHeight || availableBelow >= availableAbove;
        var maxHeight = openBelow ? availableBelow : availableAbove;
        var top;

        if (left < margin) left = margin;
        if (left + menuWidth > viewportWidth - margin) {
          left = viewportWidth - menuWidth - margin;
        }

        if (openBelow) {
          top = rect.bottom + gap;
        } else {
          top = rect.top - Math.min(menuHeight, Math.max(maxHeight, 120)) - gap;
        }

        if (top < margin) top = margin;

        $menu.css({
          display: 'block',
          visibility: 'visible',
          top: Math.round(top) + 'px',
          left: Math.round(left) + 'px',
          maxHeight: Math.max(120, maxHeight) + 'px',
          overflowY: menuHeight > maxHeight ? 'auto' : 'visible'
        });
      });

      $(document).on('click.manageDropdown', pageSelector + ' .manage-menu', function (e) {
        e.stopPropagation();
      });

      $(document).on('click.manageDropdown', pageSelector + ' .manage-menu a', function () {
        $(this).closest('.manage-menu').hide();
      });

      $(document).on('click.manageDropdown', function () {
        $(pageSelector + ' .manage-menu').hide();
      });

      $(window).on('resize.manageDropdown scroll.manageDropdown', function () {
        $(pageSelector + ' .manage-menu').hide();
      });

      $(pageSelector + ' .table-responsive-wrap')
        .off('scroll.manageDropdown')
        .on('scroll.manageDropdown', function () {
          $(pageSelector + ' .manage-menu').hide();
        });
    });
  </script>

  <?php include "includes/footer3.php" ?>
</body>
</html>
