<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Print Result Assessment (Actual)</title>
  <?php include "includes/include_js_css.php"; ?>
</head>
<body class="bd-project hold-transition skin-purple sidebar-mini">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->

  <!-- Header Navbar: style can be found in header.less -->
  <?php // require("includes/header.php") ?>
  <body>
    <?php require("includes/hidden.php") ?>
    <!-- Left side column. contains the logo and sidebar -->
    <?php // require("includes/navigation.php") ?>

    <?php if (isset($request)) { ?>        
    <section class="content">
      <input type="hidden" id="hid_id" name="hid_id" value="<?php echo $req ?>" />
      <div class="row">
        <div class="col-xs-12">

          <div class="col-md-12" style="padding:0;margin:0">
            <div class="box">
              <div class="box-header">
                <h3 class="box-title" style="width:100%">
                  <span class="fa fa-pencil"></span> &nbsp;Preview Jawaban Anda
                </h3>
              </div>
              <div class="box-body">
                <?php // if ($taken == null) { ?>

                 <?php 
                    // Calculate Page
                    $request->questionShownNum = 9999;
                    $page = sizeof($detail) / $request->questionShownNum;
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
                                                    $pageDet[$det->questionID] = $s+1;
                                                    if ($request->grouping == 1) {
                                                      $cateDet[$det->categoryID] = $s+1;
                                                    }
                                                ?>
                                                <tr>
                                                  <td class="<?php echo ($det->validate_papi == 1 && $i % 4 != 0) ? 'v_none' : '' ?> <?php echo trim(strip_tags($det->questionText)) == '-' ? 'pad-top' : '' ?>" width="30px" id="<?php echo ($request->grouping == 1) ? "group_".$det->categoryID : "question_".$det->questionID ?>" align="center" rowspan="<?php 
                                                    if ($det->validate_papi == 1)
                                                        echo 1;
                                                    else if ($det->questionTypeID == 1)
                                                        echo ceil(sizeof($det->answers) / $num_ans) + 1;
                                                    else if ($det->questionTypeID == 6)
                                                        echo 5;
                                                    else
                                                        echo 2; 
                                                  ?>"><?php echo $no ?>.</td>
                                                  <td style="padding-bottom: 0px" class="<?php echo trim(strip_tags($det->questionText)) == '-' ? 'd_none' : '' ?>" colspan="<?php 
                                              if ($det->questionTypeID == 6)
                                                echo 3;
                                              else if (is_array($det->answers)) 
                                                echo ((sizeof($det->answers)-1) * 2 < 4) ? 4 : (sizeof($det->answers)-1) * 2;
                                              else 
                                                echo 1;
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
                                            
                                                  <label><input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-value="<?php echo $ans->scoreVal ?>" data-group="<?php echo $det->categoryID ?>" data-validate="<?php echo $det->validate_papi ?>" class="answers" disabled data-input="check" name="quest<?php echo $det->questionID ?>" <?php 
                                                      if (isset($answers[$det->questionID]))
                                                      {
                                                        foreach ($answers[$det->questionID] as $resp) {
                                                            if ($resp->answers == $ans->answerID) {
                                                              echo "checked";
                                                              break;
                                                            }
                                                        }
                                                      }
                                                  ?>  /> <?php echo $ans->answerText ?></label> &nbsp;&nbsp;&nbsp;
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
                                            <?php if ($request->linkPrevResult == 1) { ?>
                                                <a href="javascript:void(0)" data-id="<?php echo $this->session->userdata('userID') ?>" id="btViewResultOpen"><span class="fa fa-eye"></span> &nbsp;Lihat Jawaban Sebelumnya</a>
                                                <br/><br/>
                                            <?php } ?>

                                            <input type="hidden" name="questionID<?php echo $i ?>" id="questionID<?php echo $i ?>" value="<?php echo $det->questionID ?>" />

                                          </td>
                                                  <td align="right" colspan="<?php echo trim(strip_tags($det->questionText)) == '-' ? 8 : 2 ?>">
                                                    <strong>
                                                    <?php 
                                                        if ($det->jml_right > 0)
                                                        {  
                                                            if (isset($answers[$det->questionID]))
                                                            {
                                                              $flag = true;
                                                              $jml_benar = 0;
                                                              foreach ($answers[$det->questionID] as $resp) {
                                                                  if ($resp->isRightAnswer == 1 && $resp->responseID != null) {
                                                                    $jml_benar++;
                                                                  }
                                                              }

                                                              if ($jml_benar != $det->jml_right) {
                                                                $flag = false;
                                                              }

                                                              if ($flag) {
                                                                echo "<span class='green'><span class='fa fa-check'></span> &nbsp;Correct Answer!</span>";
                                                                $responseDet[$det->questionID] = "<span class='green'><span class='fa fa-check'></span> &nbsp;Correct Answer!</span>";
                                                                $jml_correct++;
                                                              }
                                                              else {
                                                                echo "<span class='red'><span class='fa fa-remove'></span> &nbsp;Wrong Answer!</span>";
                                                                $responseDet[$det->questionID] = "<span class='red'><span class='fa fa-remove'></span> &nbsp;Wrong Answer!</span>";
                                                                $jml_wrong++;
                                                              }
                                                            } else {
                                                              echo "<span class='red'><span class='fa fa-remove'></span> &nbsp;Wrong Answer!</span>";
                                                              $responseDet[$det->questionID] = "<span class='red'><span class='fa fa-remove'></span> &nbsp;Wrong Answer!</span>";
                                                              $jml_wrong++;
                                                            }
                                                        }
                                                          ?>
                                                    </strong>
                                                  </td>
                                                </tr>
                                                <?php if ($det->questionTypeID == 1 && $det->validate_papi == 0) 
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

                                                            if ($ansidx % $num_ans  == 0) {
                                                                if ($ansidx != 0)
                                                                  echo "<td></td></tr><tr><td style='padding-bottom:16px'></td></tr>";
                                                                echo "<tr>";
                                                            }
                                                                
                                                ?>
                                                    
                                                        <td width="30px" class="cell" data-value="<?php echo $ans->answerID ?>">

                                                          <input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" class="answers" disabled name="quest<?php echo $det->questionID ?>" <?php 
                                                              if (isset($answers[$det->questionID]))
                                                              {

                                                                foreach ($answers[$det->questionID] as $resp) {
                                                                    if ($resp->answers == $ans->answerID) {
                                                                      echo "checked";
                                                                      break;
                                                                    }
                                                                }
                                                              }
                                                          ?>  />
                                                        </td>
                                                        <td width="200px" class="cell" data-value="<?php echo $ans->answerID ?>"><?php echo $ans->answerText ?></td>
                                                <?php   
                                                          $ansidx++;
                                                        } 
                                                        if ($ansidx % $num_ans  == 0) {
                                                            if ($ansidx != 0)
                                                              echo "<td></td></tr><tr><td style='padding-bottom:16px'></td></tr>";
                                                        }
                                                        ?>
                                                
                                                <?php } else if ($det->questionTypeID == 2) { ?>
                                                <tr>
                                                    <td><input type="text" disabled data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="answers form-control" placeholder="Input jawaban disini.." value="<?php 
                                                              if (isset($answers[$det->questionID]))
                                                                echo $answers[$det->questionID][0]->answers;
                                                          ?>" /></td>
                                                </tr>
                                                <tr><td style='padding-bottom:16px'></td></tr>
                                                <?php } else if ($det->questionTypeID == 3) { ?>
                                                <tr>
                                                    <td>
                                                        <strong>Jawaban Anda : </strong>
                                                        <br/><br/>
                                                        <?php 
                                                              if (isset($answers[$det->questionID]))
                                                                echo $answers[$det->questionID][0]->answers;
                                                          ?></td>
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
                                                              <?php foreach ($values as $val) : ?>
                                                                <?php 
                                                                if (isset($answers[$det->questionID]))
                                                                {
                                                                  foreach ($answers[$det->questionID] as $resp) {
                                                                    if ($resp->answers == $val && $resp->answerID == $ans->answerID) {
                                                                      echo $val;
                                                                      break;
                                                                    }
                                                                  }
                                                                }
                                                                ?>
                                                              <?php endforeach; ?>
                                                            </td>
                                                            <td><?php echo $ans->answerText ?></td>
                                                            <td>
                                                                  <?php 
                                                                        if (isset($answers[$det->questionID]))
                                                                        {
                                                                          foreach ($answers[$det->questionID] as $resp) {
                                                                              if ($resp->answerID == $ans->answerID) {
                                                                                echo $resp->reasons;
                                                                                break;
                                                                              }
                                                                          }
                                                                        }
                                                                    ?>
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
                                                    <td><?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->nama;
                                                    ?></td>
                                                </tr>
                                                 <tr>
                                                    <td>Tanggal</td>
                                                    <td><?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->tanggal;
                                                    ?></td>
                                                </tr>
                                                 <tr>
                                                    <td>Respon Dokumen</td>
                                                    <td><?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->respon;
                                                    ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->answers;
                                                    ?></td>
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
                          <div style="clear: both"></div>
                        </div>
                      </div>
                    </section>
                    <?php } ?>
                    <div class="d_none" id="div_json" name="div_json"><?php echo $result ?></div>
                  </body>
                  </html>
                  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/preview.js"></script>
