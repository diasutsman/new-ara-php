<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Report Assessment (Actual)</title>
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
  <?php include "includes/include_js_css.php"; ?>
</head>
<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8 ">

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
        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">Data Result Assessment</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6">
          <h3 class="font-bold text-lg mb-4 text-zinc-700"><span class="fa fa-exclamation-circle"></span> &nbsp;Informasi Singkat Terkait Assessment</h3>
                            <div class="ara-table-scroll-x">
                            <table id="userTable" class="table table-bordered table-hover">
                              <thead>
                                <tr>
                                  <td width="25%"><strong>Nama Peserta</strong></td>
                                  <td><?php echo $user->employee_name ?> <strong>(<?php echo $user->username ?>)</strong></td>
                                </tr>
                                <tr>
                                  <td><strong>Kategori Assessment</strong></td>
                                  <td><?php echo $category->categoryNm ?></td>
                                </tr>
                                <tr>
                                  <td><strong>Kamus Penilaian</strong></td>
                                  <td><?php echo ($dict_cate != null) ? $dict_cate->categoryNm : "-" ?></td>
                                </tr>
                              </thead>
                            </table>
                            </div>
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-md-12">
                            <div class="nav-tabs-custom">
                              <ul class="nav nav-tabs">
                                  <li class="active"><a href="#report" data-toggle="tab">Laporan Hasil Assessment</a></li>
                              </ul>

                              <div class="tab-content">
                                <div class="tab-pane active" id="report">
                                  <div class="ara-table-scroll-x">
                                  <table id="ProductTable" class="table table-striped table-bordered">
                                    <thead>
                                      <th width="30px">No.</th>
                                      <th>Nama Assessment</th>
                                      <th width="110px">Total Soal</th>
                                      <th width="110px">Jumlah Salah</th>
                                      <th width="110px">Jumlah Benar</th>
                                    </thead>
                                    <tbody>
                                      <?php
                                          $no = 1; 
                                          $total_correct = 0;
                                          foreach ($examList as $exam) { ?>
                                        <tr>
                                          <td align="center"><?php echo $no ?>.</td>
                                          <td><?php echo $exam->examTitle ?></td>
                                          <td align="center"><?php echo $exam->total ?></td>
                                          <td align="center"><?php echo $exam->wrong ?></td>
                                          <td align="center"><?php echo $exam->correct ?></td>
                                        </tr>
                                      <?php
                                            $total_correct += $exam->correct;
                                            $no++; 
                                          } ?>
                                    </tbody>
                                    <tfoot>
                                      <tr>
                                        <th colspan="4">TOTAL</th>
                                        <th class="text-center"><?php echo $total_correct ?></th>
                                      </tr>
                                    </tfoot>
                                  </table>
                                  </div>

                                  <div class="col-md-12">
                                    <legend>
                                      <span class="fa fa-book"></span> &nbsp;Terjemahan Kamus Penilaian
                                    </legend>
                                    <table class="table">
                                      <tr>
                                        <td style="font-size: 15pt"><strong>Total Nilai</strong></td>
                                        <td style="font-size: 15pt"><?php echo $total_correct ?></td>
                                      </tr>
                                      <tr>
                                        <td style="font-size: 18pt"><strong>Deskripsi Konversi</strong></td>
                                        <td style="font-size: 18pt">
                                          <?php 
                                              $obj = null;
                                              foreach($dictionary as $d) : 
                                                if ($d->overall_res == $total_correct) {
                                                  $obj = $d;
                                                  echo $d->description1;
                                                } 
                                              endforeach; ?>
                                        </td>
                                      </tr>

                                      <?php if ($obj->description2 != "") : ?>
                                      <tr>
                                        <td style="font-size: 18pt"><strong>Deskripsi Konversi 2</strong></td>
                                        <td style="font-size: 18pt">
                                          <?php echo $obj->description2 ?>
                                        </td>
                                      </tr>
                                      <?php endif; ?>
                                    </table>
                                  </div>
                                  <div class="clear"></div>
                                </div>
                            </div>

                  </div>

        </div>
      </div>
    </div>
  </main>
  <div class="d_none" id="div_json" name="div_json"><?php echo $result ?></div>
  <?php include "includes/exam/add_category_dialog.php"; ?>
  <?php include "includes/exam/add_exam_dialog.php"; ?>
  <?php include "includes/exam/add_answer_dialog.php"; ?>
</body>
</html>
<script type="text/javascript" src="<?php echo base_url(); ?>dist/js/result.js"></script>
