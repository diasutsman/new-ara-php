<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Assessment</title>
  <?php include "includes/include_js_css.php"; ?>
  
  
  <!-- <link rel="stylesheet" href="<?= base_url() ?>bootstrap/css/bootstrap-2.css">
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script> -->

  <style>
    .table tr td { padding: 9px 0px } 
    .table-bordered { border-radius: 12px; overflow: hidden; border-collapse: separate; border-spacing: 0; }
    .table-bordered th, .table-bordered td { border: 0px solid #e5e7eb; }
    .table-bordered th { background-color: #f8fafc; font-weight: 600; color: #475569; }
    .competency-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .competency-item {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      padding: 14px;
      box-shadow: 0 5px 16px rgba(15, 23, 42, .04);
    }

    .competency-top {
      display: flex;
      gap: 14px;
      align-items: flex-start;
    }

    .competency-info {
      flex: 1;
      min-width: 0;
    }

    .competency-title {
      font-size: 13px;
      font-weight: 800;
      color: #111827;
      margin-bottom: 4px;
    }

    .competency-desc {
      font-size: 11px;
      color: #6b7280;
      line-height: 1.45;
    }

    .score-row {
      display: flex;
      gap: 8px;
      min-width: 330px;
    }

    .score-mini {
      width: 105px;
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 8px 10px;
    }

    .score-mini label {
      display: block;
      font-size: 10px;
      font-weight: 800;
      color: #6b7280;
      margin-bottom: 4px;
      text-transform: uppercase;
    }

    .score-mini .score-val {
      font-size: 17px;
      font-weight: 900;
      color: #111827;
      line-height: 30px;
    }

    .score-mini .gap-plus {
      color: #059669;
    }

    .score-mini .gap-minus {
      color: #dc2626;
    }

    .score-mini input {
      height: 30px !important;
      border: 0 !important;
      background: transparent !important;
      box-shadow: none !important;
      padding: 0 !important;
      font-size: 17px !important;
      font-weight: 900 !important;
      color: #111827 !important;
      width: 100% !important;
    }

    .score-mini input:focus {
      outline: none !important;
      box-shadow: none !important;
    }

    .competency-note {
      margin-top: 10px;
    }

    .competency-note textarea {
      width: 100% !important;
      border: 1px solid #e5e7eb !important;
      border-radius: 12px !important;
      background: #f9fafb !important;
      box-shadow: none !important;
      font-size: 11px !important;
      padding: 9px 11px !important;
      resize: vertical;
    }

    @media (max-width: 900px) {
      .competency-top {
        flex-direction: column;
      }

      .score-row {
        width: 100%;
        min-width: 0;
      }

      .score-mini {
        flex: 1;
        width: auto;
      }
    }
  </style>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'classroom'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

      <!-- Banner -->
      <div class="relative rounded-[20px] overflow-hidden mb-6
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-5 sm:p-8">
          <h2 class="text-white text-xl font-bold">Data Assessment</h2>
        </div>
      </div>

      <form method="POST" action="<?php echo base_url() ?>Potential/save" enctype="multipart/form-data">
        <input type="hidden" id="userID" name="userID" value="<?php echo $userID ?>" />
        <input type="hidden" id="classID" name="classID" value="<?php echo $classID ?>" />

        <!-- Main Card -->
        <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6 mb-6">
          <div class="bg-white rounded-2xl p-4 sm:p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4"><span class="fa fa-user"></span> &nbsp;Profil Peserta</h3>
            <div class="overflow-x-auto">
              <table class="table table-hover w-full mb-6">
                <tbody>
                          <tr>
                            <td width="50%">Nama Peserta : <br/>
                              <strong><?php echo $user->employee_name ?></strong>
                            </td>
                            <td width="50%">Posisi : <br/>
                              <strong><?php echo ucfirst($user->Position) ?></strong>
                            </td>
                          </tr>
                          <tr>
                            <td>Username: <br/>
                              <strong><?php echo $user->username ?></strong>
                            </td>
                            <?php if ($user->Position == 'Peserta') : ?>
                              <td>Tgl Lahir: <br/>
                                <strong><?php echo ($user->birthDt == null) ? "" : date('Y-m-d', strtotime($user->birthDt)) ?></strong>
                              </td>
                            <?php endif; ?>
                          </tr>
                          <?php if ($user->Position == 'Peserta') : ?>
                            <tr>
                              <td>NIP: <br/>
                                <strong><?php echo $user->nip ?></strong></td>
                                <td>Jenis Kelamin: <br/>
                                  <strong><?php echo ($user->gender == "M") ? "Male" : "Female" ?></strong>
                                </td>
                              </tr>
                              <tr>
                                <td>Jabatan: <br/>
                                  <strong><?php echo ($user->jabatan == "") ? "-" : $user->jabatan ?></strong></td>
                                  <td>Unit Kerja: <br/>
                                    <strong><?php echo ($user->unker == "") ? "-" : $user->unker ?></strong></td>
                                  </tr>
                                <?php endif; ?>
                </tbody>
              </table>
            </div>

            <h3 class="text-lg font-bold text-gray-800 mb-4"><span class="fa fa-edit"></span> &nbsp;Input Assessment Pribadi</h3>

            <div class="overflow-x-auto">
              <div class="competency-list">
                <?php foreach($kompetensi as $value) : ?>
                  <?php
                    $currentVal = isset($data[$value->kompetensiID]) ? $data[$value->kompetensiID]->val : 0;
                    $gapVal = $currentVal - $value->standar;
                    $gapClass = $gapVal >= 0 ? 'gap-plus' : 'gap-minus';
                  ?>

                  <div class="competency-item">
                    <div class="competency-top">
                      <div class="competency-info">
                        <div class="competency-title">
                          <?php echo $value->kompetensiNm ?>
                        </div>

                        <div class="competency-desc">
                          <?php echo $value->info ?>
                        </div>

                        <input type="hidden"
                          id="id_<?php echo $value->kompetensiID ?>"
                          name="id_<?php echo $value->kompetensiID ?>"
                          value="<?php echo $value->kompetensiID ?>" />
                      </div>

                      <div class="score-row">
                        <div class="score-mini">
                          <label>Standar</label>
                          <div class="score-val standar" data-id="<?php echo $value->kompetensiID ?>">
                            <?php echo $value->standar ?>
                          </div>
                        </div>

                        <div class="score-mini">
                          <label>Pribadi</label>
                          <input type="number"
                            class="form-control txtPribadi"
                            id="field_<?php echo $value->kompetensiID ?>"
                            name="field_<?php echo $value->kompetensiID ?>"
                            value="<?php echo $currentVal ?>"
                            data-id="<?php echo $value->kompetensiID ?>"
                            placeholder="0" />
                        </div>

                        <div class="score-mini">
                          <label>Gap</label>
                          <div class="score-val gap <?php echo $gapClass ?>"
                            data-id="<?php echo $value->kompetensiID ?>">
                            <?php echo $gapVal ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <?php if ($value->showKet == 1) : ?>
                      <div class="competency-note">
                        <textarea class="form-control"
                          id="desc_<?php echo $value->kompetensiID ?>"
                          name="desc_<?php echo $value->kompetensiID ?>"
                          rows="2"
                          placeholder="Keterangan..."><?php echo isset($data[$value->kompetensiID]) ? $data[$value->kompetensiID]->description : '' ?></textarea>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <button type="submit" class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-sm font-bold hover:opacity-90 transition-opacity">Submit Data Assessment</button>
            
          </div>
        </div>
      </form>
    </div>
  </main>
  
  <?php include "includes/footer3.php" ?>
  <script type="text/javascript" src="<?php echo base_url() ?>dist/js/potential.js"></script>

</body>
</html>
