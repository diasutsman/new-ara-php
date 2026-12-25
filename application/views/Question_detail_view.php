<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Ruang Kelas</title>
  
  <link rel="stylesheet" href="<?= base_url() ?>bootstrap/css/bootstrap-2.css">
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .table-bordered { border-radius: 12px; overflow: hidden; border-collapse: separate; border-spacing: 0; }
    .table-bordered th, .table-bordered td { border: 1px solid #e5e7eb; }
    .table-bordered th { background-color: #f8fafc; font-weight: 600; color: #475569; }
    .nav-tabs-custom { box-shadow: none; border-radius: 12px; }
    .nav-tabs { border-bottom: 2px solid #e5e7eb; }
    .nav-tabs > li > a { border: none !important; color: #64748b; font-weight: 600; padding: 12px 20px; }
    .nav-tabs > li.active > a { color: #0ea5e9; border-bottom: 2px solid #0ea5e9 !important; background: transparent; }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'classroom'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url() ?>dist/img/bg-banner-all.png" class="w-full h-full object-cover object-center" onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">Data Ruang Kelas</h2>
        </div>
      </div>

      <?php if (isset($request)) { ?>        
        <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6">
          <div class="bg-white rounded-2xl p-4 sm:p-6">
            <div class="nav-tabs-custom">
              <ul class="nav nav-tabs mb-6">
                  <li class="active"><a href="#info" data-toggle="tab">Informasi Kelas</a></li>
                  <li><a href="#exam" data-toggle="tab">Assessment</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane active" id="info">
                  
                  <!-- Info Table -->
                  <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Ruang Kelas</h3>
                    <div class="ara-table-scroll-x">
                    <table class="table table-bordered table-hover">
                      <tbody>
                        <tr>
                          <td width="30%"><strong>Nama Kelas</strong></td>
                          <td><?php echo $request->classNm ?></td>
                        </tr>
                        <tr>
                          <td><strong>Tgl Mulai</strong></td>
                          <td><?php echo date('d M Y H:i', strtotime($request->startDt)) ?></td>
                        </tr>
                        <tr>
                          <td><strong>Tgl Selesai</strong></td>
                          <td><?php echo date('d M Y H:i', strtotime($request->endDt)) ?></td>
                        </tr>
                        <tr>
                          <td><strong>Private?</strong></td>
                          <td><?php echo ($request->isPrivate == 1) ? "Yes" : "No" ?></td>
                        </tr>
                        <tr>
                          <td><strong>Aktif?</strong></td>
                          <td><?php echo ($request->active == 1) ? "Yes" : "No" ?></td>
                        </tr>
                        <tr>
                          <td><strong>Use Password?</strong></td>
                          <td><?php echo ($request->usePassword == 1) ? "Yes" : "No" ?></td>
                        </tr>
                        <tr>
                          <td><strong>Deskripsi</strong></td> 
                          <td><?php echo $request->info ?></td>
                        </tr>
                      </tbody>
                    </table>
                    </div>
                  </div>

                  <!-- Participant Table -->
                  <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Peserta Kelas</h3>
                    <input type="hidden" id="indexInsert" name="indexInsert" value="<?php echo sizeof($detail) ?>" />
                    <div class="mb-4 text-right">
                      <a href="#enroll-dialog" data-toggle="modal">
                        <button type="button" class="bg-gradient-to-r from-[#53D0FF] to-[#01A7E6] text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:opacity-90"><span class="fa fa-plus"></span> &nbsp;Enroll User</button>
                      </a>
                    </div>
                    <div class="overflow-x-auto">
                      <table id="acceptedMenu" class="table table-bordered table-hover w-full">
                        <thead>
                          <tr>
                            <th width="30px" class="text-center">No.</th>
                            <th>Nama Peserta</th>
                            <th width="110px">Role</th>
                            <th width="130px">Tgl Join</th>
                            <th width="90px" class="text-center">Aktif?</th>
                            <th width="130px"></th>
                          </tr>   
                        </thead>
                        <tbody id="tbod">
                          <?php 
                          $i = 0;
                          if (sizeof($detail) > 0) 
                          {
                            foreach ($detail as $det) : ?>
                            <tr>
                              <td align="center"><?php echo $i+1 ?>.</td>
                              <td><?php echo $det->employee_name ?> <input type="hidden" name="detailID<?php echo $i ?>" id="detailID<?php echo $i ?>" value="<?php echo $det->detailID ?>" /></td>
                              <td><?php echo $det->position ?></td>
                              <td><?php echo date('d M Y H:i',strtotime($det->joinDt)) ?></td>
                              <td align="center"><input type="checkbox" disabled name="isExpired" id="isExpired" <?php echo $det->active == 1 ? "checked" : "" ?> value="1" class="w-4 h-4 accent-sky-500" /></td>
                              <td class="text-center"><button type="button" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-red-600" onclick="deleteRow('<?php echo $det->detailID ?>')" ><span class="fa fa-remove"></span> &nbsp;Hapus</button></td>
                            </tr>
                          <?php $i++; endforeach; 
                        } else {?>
                        <tr>
                          <td colspan="6" align="center"><span class="fa fa-exclamation-circle"></span> &nbsp;Tidak ada peserta ditemukan!</td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                    </div>
                  </div>

                </div>
                
                <div class="tab-pane" id="exam">
                  <div class="mb-4 text-right">
                    <a href="<?php echo base_url(); ?>Exam/add_request_view?classID=<?php echo $req ?>">
                      <button type="button" class="bg-gradient-to-r from-[#53D0FF] to-[#01A7E6] text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md hover:opacity-90"><span class="fa fa-plus"></span> &nbsp;Add Assessment</button>
                    </a>
                  </div>
                  <div class="overflow-x-auto">
                    <table id="ProductTable" class="table table-bordered table-hover w-full">
                      <thead>
                        <tr>
                          <th class="text-center" width="27px">No.</th>
                          <th width="130px">Judul Exam</th>
                          <th width="140px">Deskripsi</th>
                          <th width="100px">Waktu Mulai</th>
                          <th width="100px">Waktu Selesai</th>
                          <th width="90px">Durasi</th>
                          <th width="80px" class="text-center">Shuffle?</th>
                          <th width="90px" class="text-center">Jumlah Soal</th>
                          <th width="110px" class="text-center">Use Pwd?</th>
                          <th width="70px" class="text-center">Active?</th>
                          <th width="140px"></th>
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
                            <td><?php echo $value->description ?></td>
                            <td><?php echo date('d M Y H:i', strtotime($value->startDt)) ?></td>
                            <td><?php echo date('d M Y H:i', strtotime($value->endDt)) ?></td>
                            <td><?php echo $value->duration ?> <?php echo $value->durationNm ?></td>
                            <td align="center"><input type="checkbox" disabled <?php echo $value->shuffle == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                            <td align="center"><?php echo $value->jml_soal ?> soal</td>
                            <td align="center"><input type="checkbox" disabled <?php echo $value->usePassword == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                            <td align="center"><input type="checkbox" disabled <?php echo $value->active == 1 ? "checked" : ""; ?> class="w-4 h-4 accent-sky-500" /></td>
                            <td class="text-center space-y-1">
                              <a href="<?php echo base_url(); ?>Exam/edit_request_view?d=<?php echo $value->examID ?>&classID=<?php echo $req ?>" class="inline-block bg-yellow-500 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-yellow-600">Edit</a>
                              <button onclick="confirmation2('<?php echo $value->examID ?>')" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-red-600">Remove</button>                    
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

  <?php include "includes/popup_enroll.php"; ?>
  
  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/project.js"></script>
  <script type="text/javascript">
    function deleteRow(id)
    {
      var conf = confirm("Apa anda yakin ingin mengeluarkan peserta ini ?");
      if (conf)
      {
          window.location = base_url + "Classroom/remove_enroll?detailID="+id+"&classID=<?php echo $req ?>";
      }
    }

    function confirmation2(id)
    {
      var conf = confirm("Apa anda yakin ingin menghapus assessment ini ?");
      if (conf)
      {
          window.location = base_url + "Exam/delete?examID="+id+"&classID=<?php echo $req ?>";
      }
    }
  </script>
</body>
</html>