<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Permintaan Personalisasi</title>
  
  <link rel="stylesheet" href="<?= base_url() ?>bootstrap/css/bootstrap-2.css">
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .table-bordered { border-radius: 12px; overflow: hidden; border-collapse: separate; border-spacing: 0; }
    .table-bordered th, .table-bordered td { border: 1px solid #e5e7eb; }
    .table-bordered th { background-color: #f8fafc; font-weight: 600; color: #475569; }
    .progress { border-radius: 10px; }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <?php $this->load->view('includes/new_header'); ?>
  <?php include "includes/hidden.php"; ?>

  <?php $sidebar_active = 'dashboard'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url() ?>dist/img/bg-banner-all.png" class="w-full h-full object-cover object-center" onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">Data Permintaan</h2>
        </div>
      </div>

      <div id="json" style="display: none"><?php echo (!isset($detail)) ? "" : json_encode($detail) ?></div>
      <div id="mtype" style="display: none"><?php echo json_encode($machine) ?></div>

      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100 mb-6">
          <h3 class="text-lg font-bold text-gray-800 mb-6 text-center">Grafik Permintaan KTP-El Reader</h3>
          
          <div class="row">
            <form id="productView" action="<?php echo base_url(); ?>dashboard/detail" method="GET">
              <div class="pull-right" style="margin-top:10px;margin-right:18px;">
              <input type="hidden" id="id" name="id" value="<?php echo $id ?>" />
              <input type="text" class="date w-32 h-10 bg-gray-200 rounded-xl px-4 text-xs font-bold outline-none" value="<?php echo $sd ?>" readonly name="sd" id="startDt" placeholder="Start Date" />&nbsp; <strong>s/d</strong> &nbsp; 
              <input type="text" class="date w-32 h-10 bg-gray-200 rounded-xl px-4 text-xs font-bold outline-none" value="<?php echo $ed ?>" readonly name="ed" id="endDt" placeholder="End Date" />
              <div class="btn-group ml-2">
                <div class="form-group mb-0 inline-block">
                  <select name="t" id="t" class="h-10 bg-gray-200 rounded-xl px-4 text-xs font-bold outline-none cursor-pointer">
                    <option <?php echo ($param == "day") ? "selected" : ""; ?> value="day">Day</option>
                    <option <?php echo ($param == "month") ? "selected" : ""; ?> value="month">Month</option>
                    <option <?php echo ($param == "year") ? "selected" : ""; ?> value="year">Year</option>
                  </select>
                </div>
              </div>
              <button type="button" id="btfilter" name="btfilter" onclick="doit()" class="ml-2 bg-gradient-to-r from-cyan-300 to-sky-500 text-white px-4 py-2 rounded-xl text-xs font-bold hover:opacity-90 transition-opacity">Filter</button>
              </div>
            </form>

            <div class="col-md-8 mt-6">
              <p class="text-center text-sm font-bold text-gray-600 mb-4">
                <span id="dayText"><?php if ($this->input->get("t")!==null) {
                  echo ucfirst($this->input->get("t"));
                }  ?></span>
              </p>
              <div class="chart">
                <!-- Sales Chart Canvas -->
                <div id="chartsa" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
              </div>
            </div>

            <div class="col-md-4 mt-6">
              <p class="text-center text-sm font-bold text-gray-600 mb-4">
                Current Completion
              </p>

              <div class="progress-group mb-4">
                <div class="flex justify-between items-center mb-1 text-sm font-semibold">
                  <span class="text-gray-600">Total Requests</span>
                  <span class="text-gray-800"><b><?php echo number_format($cert_count) ?></b>/<?php echo number_format($cert_count) ?></span>
                </div>
                <div class="progress sm bg-gray-200 h-2">
                  <?php 
                  $total= ($cert_count > 0) ? $cert_count / $cert_count * 100 : 0; 
                  if ($total>=100) $total='100'; else if ($total < 0) $total = '0'; 
                  ?>
                  <div class="progress-bar bg-sky-400" style="width: <?php echo $total ?>%"></div>
                </div>
              </div>

              <div class="progress-group mb-4">
                <div class="flex justify-between items-center mb-1 text-sm font-semibold">
                  <span class="text-gray-600">New Requests</span>
                  <span class="text-gray-800"><b><?php echo number_format($cert_new) ?></b>/<?php echo number_format($cert_count) ?></span>
                </div>
                <div class="progress sm bg-gray-200 h-2">
                  <?php 
                  $total= ($cert_count > 0) ? ($cert_new/$cert_count)*100 : 0;
                  if ($total>=100) $total='100'; else if ($total < 0) $total = '0'; 
                  ?>
                  <div class="progress-bar bg-yellow-400" style="width: <?php echo $total ?>%"></div>
                </div>
              </div>

              <div class="progress-group mb-4">
                <div class="flex justify-between items-center mb-1 text-sm font-semibold">
                  <span class="text-gray-600">On Progress Requests</span>
                  <span class="text-gray-800"><b><?php echo number_format($cert_pending) ?></b>/<?php echo number_format($cert_count) ?></span>
                </div>
                <div class="progress sm bg-gray-200 h-2">
                  <?php 
                  $total= ($cert_count > 0) ? ($cert_pending/$cert_count)*100 : 0;
                  if ($total>=100) $total='100'; else if ($total < 0) $total = '0'; 
                  ?>
                  <div class="progress-bar bg-blue-500" style="width: <?php echo $total ?>%"></div>
                </div>
              </div>

            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
          <h3 class="text-lg font-bold text-gray-800 mb-6">Data Detail Statistik (Semua)</h3>
          <div class="overflow-x-auto">
            <table class="table table-bordered table-hover w-full">
              <thead>
                <tr>
                  <th>Lembaga Pengguna</th>
                  <th>Tgl Requests</th>
                  <th class="text-center">Judul Permintaan</th>
                  <th>Request No</th>
                  <th class="text-center">Jml Mesin</th>
                  <th class="text-center">Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (count($unfinish_certif)==0) {
                ?>
                    <tr>
                      <td colspan="6" align="center" class="text-gray-500 py-4">[Tidak ada data]</td>
                    </tr>
                <?php
                }
                else{
                  foreach ($unfinish_certif as $value) {
                    ?>
                    <tr>
                      <td><?php echo $value->businessNm; ?></td>
                      <td><?php echo date('d M Y H:i', strtotime($value->request_date)); ?></td>
                      <td class="text-center"><?php echo $value->request_title; ?></td>
                      <td><?php echo $value->request_no; ?></td>
                      <td align="center"><?php echo $value->jml_mesin; ?></td>
                      <td align="center">
                        <?php 
                          switch ($value->stats) {
                            case 'A': echo '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold">Accepted</span>'; break;
                            case 'P': echo '<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-bold">On Progress</span>'; break;
                            case 'R': echo '<span class="px-2 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-bold">Rejected</span>'; break;
                            default:  echo '<span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-xs font-bold">New</span>'; break;
                          }
                        ?>
                      </td>
                    </tr>
                    <?php
                  }
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </main>

  <?php include "includes/popup_perso.php"; ?>
  
  <script type="text/javascript" src="<?php echo base_url();?>dist/js/detail_dashboard.js"></script>
</body>
</html>