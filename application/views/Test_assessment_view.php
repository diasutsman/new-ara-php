<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Take Assessment</title>
  <?php include "includes/include_js_css.php"; ?>

  <style>
    .assessment-page .assessment-shell { background:#f4f4f5; border-radius:20px; padding:24px; }
    .assessment-page .assessment-card { background:#fff; border:1px solid #eef2f7; border-radius:18px; box-shadow:0 10px 30px rgba(15,23,42,.05); overflow:hidden; }
    .assessment-page .assessment-card-header { display:flex; align-items:center; gap:10px; padding:18px 22px; border-bottom:1px solid #e5e7eb; background:linear-gradient(90deg,#f8fafc 0%,#eef9ff 100%); }
    .assessment-page .assessment-card-header .fa { width:34px;height:34px;border-radius:10px;background:#e0f2fe;color:#0284c7;display:inline-flex;align-items:center;justify-content:center; }
    .assessment-page .assessment-title { margin:0; font-size:15px; font-weight:900; color:#27272a; }
    .assessment-page .assessment-card-body { padding:20px 22px; }
    .assessment-page .assessment-grid { display:grid; grid-template-columns:minmax(0,1fr) 320px; gap:18px; align-items:start; }
    .assessment-page .info-table { width:100%; border-collapse:separate; border-spacing:0; margin:0; }
    .assessment-page .info-table td { border:1px solid #e5e7eb; padding:13px 15px; font-size:12px; line-height:1.6; color:#3f3f46; }
    .assessment-page .info-table td:first-child { width:220px; background:#f8fafc; color:#52525b; font-weight:900; }
    .assessment-page .progress2 { position:relative; display:flex; gap:8px; overflow-x:auto; padding:8px 4px 18px; margin-bottom:16px; }
    .assessment-page .progress-track { position:absolute; left:16px; right:16px; top:25px; height:3px; background:#e5e7eb; border-radius:999px; z-index:0; }
    .assessment-page .progress-step { position:relative; z-index:1; min-width:120px; background:#fff; border:1px solid #e5e7eb; border-radius:999px; color:#71717a; font-size:11px; font-weight:900; text-align:center; padding:10px 14px; box-shadow:0 4px 12px rgba(15,23,42,.04); white-space:nowrap; }
    .assessment-page .progress-step.is-active { background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%); color:#fff; border-color:#01A7E6; box-shadow:0 5px 14px rgba(1,167,230,.24); }
    .assessment-page .progress-step.is-complete { background:linear-gradient(90deg,#C4FFE1 0%,#B8FBB4 100%); color:#2E8B57; border-color:#B8FBB4; }
    .assessment-page .question-card { margin-bottom:14px; }
    .assessment-page .question-wrapper { overflow-x:auto; }
    .assessment-page .question-page { width:100%; border-collapse:separate; border-spacing:0 8px; margin:0; }
    .assessment-page .question-page tr { background:#fff; }
    .assessment-page .question-page td { border:0 !important; padding:8px 10px !important; font-size:12px; color:#3f3f46; vertical-align:top !important; }
    .assessment-page .question-page > tbody > tr:first-child td:first-child,
    .assessment-page .question-page td[id^="question_"] { background:#00aef0; color:#fff; border-radius:12px; font-weight:900; min-width:40px; vertical-align:middle !important; }
    .assessment-page .cell-ans { background:#f8fafc; border:1px solid #e5e7eb !important; border-radius:12px; cursor:pointer; transition:all .18s ease; }
    .assessment-page .cell-ans:hover { background:#eef9ff; border-color:#bae6fd !important; }
    .assessment-page input[type="radio"], .assessment-page input[type="checkbox"] { width:16px; height:16px; accent-color:#00aef0; }
    .assessment-page .form-control, .assessment-page input[type="text"], .assessment-page input[type="number"], .assessment-page textarea, .assessment-page select { border:1px solid #e5e7eb !important; border-radius:12px !important; box-shadow:none !important; background:#f9fafb !important; font-size:12px !important; padding:9px 12px !important; color:#111827 !important; }
    .assessment-page .form-control:focus, .assessment-page textarea:focus, .assessment-page select:focus { border-color:#00aef0 !important; box-shadow:0 0 0 3px rgba(0,174,240,.15) !important; outline:none !important; }
    .assessment-page .action-footer { display:flex; gap:10px; justify-content:space-between; flex-wrap:wrap; padding:16px 22px; border-top:1px solid #e5e7eb; background:#fff; }
    .assessment-page .action-right { display:flex; gap:10px; flex-wrap:wrap; margin-left:auto; }
    .assessment-page .btn-modern { border:0 !important; border-radius:10px !important; min-height:38px; padding:9px 15px !important; font-size:12px !important; font-weight:900 !important; display:inline-flex; align-items:center; gap:6px; text-decoration:none !important; }
    .assessment-page .btn-modern-primary { background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%) !important; color:#fff !important; box-shadow:0 4px 10px rgba(1,167,230,.22); }
    .assessment-page .btn-modern-muted { background:#f4f4f5 !important; color:#52525b !important; }
    .assessment-page .navigator-card { position:sticky; top:126px; }
    .assessment-page .question-nav-scroll { max-height:calc(100vh - 260px); overflow-y:auto; overflow-x:hidden; padding:0 2px; }
    .assessment-page .nav-question-table { width:100%; border-collapse:separate; border-spacing:0 7px; margin:0; }
    .assessment-page .nav-question-table thead th { background:#f8fafc; color:#64748b; font-size:11px; font-weight:900; padding:10px; border:0; }
    .assessment-page .nav-question-table tbody tr { background:#fff; border-radius:12px; box-shadow:0 3px 10px rgba(15,23,42,.04); }
    .assessment-page .nav-question-table td { border:1px solid #eef2f7; padding:9px 10px; font-size:12px; vertical-align:middle !important; }
    .assessment-page .nav-question-table a { color:#0284c7; font-weight:800; }
    @media(max-width:1100px){ .assessment-page .assessment-grid{ grid-template-columns:1fr; } .assessment-page .navigator-card{ position:relative; top:auto; } }


    /* New horizontal timeline */
    .assessment-page .assessment-timeline-card {
      background:#ffffff;
      border:1px solid #eef2f7;
      border-radius:18px;
      padding:22px 26px;
      margin-bottom:24px;
      box-shadow:0 10px 28px rgba(15,23,42,.05);
      overflow:hidden;
    }
    .assessment-page .timeline-scroll::-webkit-scrollbar { height:6px; }
    .assessment-page .timeline-scroll::-webkit-scrollbar-track { background:#f1f5f9; border-radius:999px; }
    .assessment-page .timeline-scroll::-webkit-scrollbar-thumb { background:#7dd3fc; border-radius:999px; }
    .assessment-page .timeline-nav-btn {
      position:absolute;
      top:22px;
      z-index:20;
      width:30px;
      height:30px;
      border-radius:999px;
      border:0;
      display:flex;
      align-items:center;
      justify-content:center;
      color:#fff;
      cursor:pointer;
      transition:all .2s ease;
    }
    .assessment-page .timeline-nav-btn:hover { transform:scale(1.06); }
    .assessment-page .timeline-nav-left { left:0; background:#38bdf8; }
    .assessment-page .timeline-nav-right { right:0; background:#111827; }
    .assessment-page .timeline-line {
      border-top:2px solid #e5e7eb;
      position:absolute;
      top:22px;
      left:52px;
      right:52px;
      z-index:1;
    }
    .assessment-page .timeline-track {
      display:flex;
      gap:90px;
      overflow-x:auto;
      padding:0 42px 14px;
      position:relative;
      scroll-behavior:smooth;
    }
    .assessment-page .timeline-item {
      display:flex;
      flex-direction:column;
      align-items:center;
      flex-shrink:0;
      min-width:44px;
    }
    .assessment-page .timeline-dot {
      width:44px;
      height:44px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      position:relative;
      z-index:5;
    }
    .assessment-page .timeline-dot.done { background:#0891b2; border:2px solid #38bdf8; }
    .assessment-page .timeline-dot.active { background:#0ea5e9; border:2px solid #7dd3fc; box-shadow:0 0 0 5px rgba(14,165,233,.16); }
    .assessment-page .timeline-dot.locked { background:#e5e7eb; border:2px solid #a1a1aa; }
    .assessment-page .timeline-name {
      color:#737373;
      font-size:11px;
      font-weight:800;
      margin-top:8px;
      text-align:center;
      white-space:nowrap;
      max-width:130px;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .assessment-page .timeline-badge {
      height:18px;
      padding:0 8px;
      border-radius:6px;
      margin-top:5px;
      display:inline-flex;
      align-items:center;
      gap:4px;
      color:#fff;
      font-size:10px;
      font-weight:800;
    }
    .assessment-page .timeline-badge.done { background:#15803d; }
    .assessment-page .timeline-badge.active { background:#0284c7; }
    .assessment-page .timeline-badge.locked { background:#a1a1aa; }

    /* Fix assessment two-column layout */
    .assessment-page .question-card {
      min-width: 0;
      overflow: hidden;
    }
    .assessment-page .question-wrapper {
      min-width: 0;
    }
    .assessment-page .navigator-card {
      width: 100%;
      align-self: start;
    }
    .assessment-page .nav-question-table th,
    .assessment-page .nav-question-table td {
      white-space: normal;
    }

    .nav-question-table .filled {
      appearance: none;
      -webkit-appearance: none;
      width: 18px;
      height: 18px;
      border-radius: 50%;
      border: 2px solid #cbd5e1;
      background: #f8fafc;
      cursor: default;
      position: relative;
      transition: all .2s ease;
    }

    .nav-question-table .filled:checked {
      background: #10b981;
      border-color: #10b981;
    }

    .nav-question-table .filled:checked::after {
      content: "";
      position: absolute;
      left: 4px;
      top: 1px;
      width: 5px;
      height: 9px;
      border: solid white;
      border-width: 0 2px 2px 0;
      transform: rotate(45deg);
    }

    .nav-question-table .filled:disabled {
      opacity: 1;
    }
  </style>

</head>

<body class="assessment-page bg-white antialiased" x-data="{ sidebarOpen: false }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php require("includes/hidden.php") ?>
  <?php $sidebar_active = 'assessment_room'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pt-[110px] pb-20 min-h-screen transition-all duration-300" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-6 lg:p-8">
      <div class="relative rounded-[20px] overflow-hidden mb-6 bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?= base_url() ?>dist/img/bg-banner-all.png" class="w-full h-full object-cover object-center" onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-8">
          <h2 class="text-white text-xl font-bold">Take Assessment</h2>
          <p class="text-white/90 text-xs font-semibold mt-1">Data Assessment & Contoh Pertanyaan</p>
        </div>
      </div>

      <?php if (isset($request)) { ?>
        <input type="hidden" id="hid_id" name="hid_id" value="<?php echo $req ?>" />
        <input type="hidden" id="hid_checkable" name="hid_checkable" value="<?php echo $request->checkable ?>" />

        <div class="assessment-shell">
          <div class="assessment-timeline-card">
            <?php if (count($exams) > 0): ?>
              <div class="relative">
                <button type="button"
                  onclick="document.getElementById('timelineTrack').scrollBy({left:-220,behavior:'smooth'})"
                  class="timeline-nav-btn timeline-nav-left">
                  <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11 2L5 8l6 6" />
                  </svg>
                </button>

                <div class="timeline-line"></div>

                <div id="timelineTrack" class="timeline-scroll timeline-track">
                  <?php
                    $jum = 0;
                    $idx = 0;
                    foreach ($exams as $exam):
                      $isDone = $exam->jml_user > 0;
                      $isActive = (!$isDone && ($jum > 0 || $idx == 0));
                      $stateClass = $isDone ? 'done' : ($isActive ? 'active' : 'locked');
                      $badgeText = $isDone ? 'Done' : ($isActive ? 'Open' : 'Locked');
                      $jum = $exam->jml_user;
                      $idx++;
                  ?>
                    <div id="exam_<?php echo $exam->examID ?>" class="timeline-item">
                      <div class="timeline-dot <?php echo $stateClass; ?>">
                        <?php if ($isDone): ?>
                          <svg width="20" height="20" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                          </svg>
                        <?php elseif ($isActive): ?>
                          <svg width="20" height="20" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l4 2" />
                          </svg>
                        <?php else: ?>
                          <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm3-10V7a3 3 0 016 0v4" />
                          </svg>
                        <?php endif; ?>
                      </div>

                      <div class="timeline-name" title="<?php echo $exam->examTitle ?>">
                        <?php echo $exam->examTitle ?>
                      </div>

                      <div class="timeline-badge <?php echo $stateClass; ?>">
                        <?php if ($isDone): ?>
                          <svg width="10" height="10" fill="currentColor" viewBox="0 0 10 8">
                            <path d="M3.5 6.5L1.5 4.5l.7-.7 1.3 1.3 3.3-3.3.7.7z" />
                          </svg>
                        <?php else: ?>
                          <span style="width:6px;height:6px;background:#fff;border-radius:50%;display:inline-block;opacity:.9;"></span>
                        <?php endif; ?>
                        <?php echo $badgeText; ?>
                      </div>
                    </div>
                  <?php endforeach; ?>

                  <div class="timeline-item">
                    <div class="timeline-dot locked">
                      <svg width="19" height="19" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <div class="timeline-name">Selesai</div>
                    <div class="timeline-badge locked">Finish</div>
                  </div>
                </div>

                <button type="button"
                  onclick="document.getElementById('timelineTrack').scrollBy({left:220,behavior:'smooth'})"
                  class="timeline-nav-btn timeline-nav-right">
                  <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M5 2l6 6-6 6" />
                  </svg>
                </button>
              </div>
            <?php else: ?>
              <div class="text-center py-8 text-neutral-400 text-sm">Belum ada exam di classroom ini</div>
            <?php endif; ?>
          </div>

          <div class="assessment-card mb-5">
            <div class="assessment-card-header">
              <span class="fa fa-exclamation-circle"></span>
              <h3 class="assessment-title">Informasi Singkat Terkait Assessment</h3>
            </div>
            <div class="assessment-card-body">
              <table id="userTable" class="info-table">
                <tbody>
                  <?php if ($request->showTime == 1) { ?>
                    <tr>
                      <td><strong>Durasi Pengerjaan</strong></td>
                      <td>
                        <?php 
                          if ($request->duration <= 0) {
                            echo "Tidak ada batas waktu.";
                          } else {
                            echo $request->duration." ".$request->durationNm;
                          }
                        ?>
                      </td>
                    </tr>
                  <?php } ?>
                  <tr>
                    <td><strong>Panduan Pengerjaan</strong></td>
                    <td><?php echo $request->description ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="assessment-grid">
            <div class="assessment-card question-card">
              <div class="assessment-card-header">
                <span class="fa fa-pencil"></span>
                <h3 class="assessment-title">Lihat Contoh Pertanyaan Berikut</h3>
              </div>
              <div class="assessment-card-body question-wrapper">
                                <?php // if ($taken == null) { ?>

                                <?php 
                                  // Calculate Page
                                  $page = ceil(sizeof($detail) / $request->questionShownNum);
                                  $pageDet = array();
                                  $takenDet = array();
                                  $i = 0;
                                  $num_ans = 6;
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
                                            if ($request->shuffle == 1)
                                            {
                                              do {
                                                $qIndex = rand(1,sizeof($detail)) - 1;
                                              } while (in_array($qIndex, $takenDet));
                                              array_push($takenDet, $qIndex);
                                            } else 
                                                $qIndex = $d;

                                            $det = $detail[$qIndex];
                                            $pageDet[$det->questionID] = $s+1;
                                        ?>
                                        <tr>
                                          <td class="<?php echo trim(strip_tags($det->questionText)) == '-' ? 'pad-top' : '' ?>" width="30px" id="question_<?php echo $det->questionID ?>" align="center" rowspan="<?php 
                                            if ($det->questionTypeID == 1)
                                                echo ceil(sizeof($det->answers) / $num_ans) + 1;
                                            else if ($det->questionTypeID == 6)
                                                echo 5;
                                            else
                                                echo 2; 
                                          ?>"><?php echo $i+1 ?>.</td>
                                          <td class="<?php echo trim(strip_tags($det->questionText)) == '-' ? 'd_none' : '' ?>"  colspan="<?php 
                                              if ($det->questionTypeID == 6)
                                                echo 3;
                                              else 
                                                echo ((sizeof($det->answers)-1) * 2 < 4) ? 4 : (sizeof($det->answers)-1) * 2;
                                            ?>"><?php echo $det->questionText; ?> <input type="hidden" name="questionID<?php echo $i ?>" id="questionID<?php echo $i ?>" value="<?php echo $det->questionID ?>" /></td>
                                          <td align="right" colspan="10"><div style="width: 120px">
                                            <strong class="lbl" data-id="<?php echo $det->questionID ?>"></strong>
                                          </div>
                                          </td>
                                        </tr>

                                        <?php if ($det->questionTypeID == 1) 
                                              { 
                                                $taken = array();
                                                $ansidx = 0;
                                                $num_ans = sizeof($det->answers);
                                                $num_ans = ($num_ans == 0) ? 1 : $num_ans;
                                                for ($j=0;$j<sizeof($det->answers);$j++) 
                                                {
                                                    // Random until right
                                                    if ($det->shuffleAnswer == 1)
                                                    {
                                                        do {
                                                          $index = rand(1,sizeof($det->answers)) - 1;
                                                        } while (in_array($index, $taken));
                                                        array_push($taken, $index);
                                                    } else 
                                                        $index = $j;
                                                    $ans = $det->answers[$index];

                                                    if ($ansidx % $num_ans  == 0) {
                                                        if ($ansidx != 0)
                                                          echo "<td></td></tr><tr><td style='padding-bottom:16px'></td></tr>";
                                                        echo "<tr>";
                                                    }

                                                    if ($det->isVertical == 1) 
                                                      echo "<tr><td></td>";
                                                        
                                        ?>
                                            
                                                <td width="30px" class='cell' data-value="<?php echo $ans->answerID ?>">
                                                  <?php if ($det->countSeq == 1 && $det->jml_right > 1) { ?>
                                                    <input type="number" min="0" max="<?php echo sizeof($det->answers) ?>" style="width:50px;color:black" data-id="<?php echo $det->questionID ?>" data-count="<?php echo $det->countSeq ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers readonly" data-input="text" name="quest<?php echo $det->questionID ?>"   />
                                                  <?php } else { ?>
                                                    <input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-ans="<?php echo $ans->answerID ?>" data-count="<?php echo $det->countSeq ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" class="answers" data-input="check" name="quest<?php echo $det->questionID ?>" />
                                                  <?php } ?>
                                                </td>
                                                <td width="<?php echo ($det->isVertical == 1) ? "100%" : "200px" ?>" style="position:relative" class="cell-ans cell" data-id="<?php echo $det->questionID ?>" data-value="<?php echo $ans->answerID ?>">
                                                  <?php if ($det->countSeq == 1 && $ans->seq > 0) { ?>
                                                    <span class="label lbldrag label-danger d_none" style="position:absolute;right:5px;top:-1px"><?php echo $ans->seq ?></span>
                                                  <?php } ?>
                                                  <?php echo $ans->answerText ?>

                                                </td>
                                        <?php   
                                                  if ($det->isVertical == 1) 
                                                      echo "</tr>";
                                                  $ansidx++;
                                                } 
                                                 if ($ansidx % $num_ans  == 0) {
                                                        if ($ansidx != 0)
                                                          echo "<td></td></tr><tr><td style='padding-bottom:16px'></td></tr>";
                                                    }

                                                ?>
                                        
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
                                                // if ($ansidx % $num_ans  == 0) {
                                                //     if ($ansidx != 0)
                                                //       echo "<td></td></tr><tr><td style='padding-bottom:6px'></td></tr>";
                                                //     echo "<tr>";
                                                // }
                                            ?>
                                            <td class="cell" data-value="<?php echo $ans->answerID ?>">
                                              <input type="<?php echo ($det->isNumeric == 1) ? 'number' : 'text' ?>" style="width:80%;display:inline" data-id="<?php echo $det->questionID ?>" name="quest<?php echo $det->questionID ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" class="answers form-control" data-input="text" placeholder="Input jawaban <?php echo $j+1 ?> disini.." value="<?php 
                                                                if (isset($answers[$det->questionID]))
                                                                {
                                                                  foreach ($answers[$det->questionID] as $resp) {
                                                                      if ($resp->answerID == $ans->answerID) {
                                                                        echo $resp->answers;
                                                                        break;
                                                                      }
                                                                  }
                                                                }
                                                          ?>" />
                                              <span class="res" data-value="<?php echo $ans->answerID ?>"></span> 
                                            </td>
                                          <?php } 
                                            } else {
                                          ?>
                                            <td colspan="5"><input type="<?php echo ($det->isNumeric == 1) ? 'number' : 'text' ?>" data-id="<?php echo $det->questionID ?>" data-ans="" data-type="<?php echo $det->questionTypeID ?>" class="answers form-control" data-input="text" placeholder="Input jawaban disini.." /></td>
                                          <?php } ?>
                                            <!-- <td><input type="text" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="answers form-control" data-input="text" placeholder="Input jawaban disini.." /></td> -->
                                        </tr>
                                        <tr><td style='padding-bottom:16px'></td></tr>
                                        <?php } else if ($det->questionTypeID == 3) { ?>
                                        <tr>
                                            <td><textarea class="answers form-control" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input jawaban disini.." rows="8"></textarea></td>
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
                                                    for ($j=0;$j<sizeof($det->answers);$j++) 
                                                    {
                                                        // Random until right
                                                        if ($det->shuffleAnswer == 1)
                                                        {
                                                            do {
                                                              $index = rand(1,sizeof($det->answers)) - 1;
                                                            } while (in_array($index, $taken));
                                                            array_push($taken, $index);
                                                        } else 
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
                                                      <select class="answers form-control" id="cbUrutan" name="cbUrutan" data-id="<?php echo $det->questionID ?>" data-answer="<?php echo $ans->answerID ?>" data-input="dropdown" data-type="<?php echo $det->questionTypeID ?>">
                                                        <option value=""></option>
                                                        <?php foreach ($values as $val) : ?>
                                                          <option value="<?php echo $val ?>"><?php echo $val ?></option>
                                                        <?php endforeach; ?>
                                                      </select>
                                                    </td>
                                                    <td><?php echo $ans->answerText ?></td>
                                                    <td>
                                                      <textarea class="reasons form-control" id="reason_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input alasan disini.." rows="4"></textarea>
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
                                                    for ($j=0;$j<sizeof($det->answers);$j++) 
                                                    {
                                                        // Random until right
                                                        if ($det->shuffleAnswer == 1)
                                                        {
                                                            do {
                                                              $index = rand(1,sizeof($det->answers)) - 1;
                                                            } while (in_array($index, $taken));
                                                            array_push($taken, $index);
                                                        } else 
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
                                                      <select class="answers form-control" id="cbUrutan" name="cbUrutan" data-id="<?php echo $det->questionID ?>" data-answer="<?php echo $ans->answerID ?>" data-input="dropdown" data-type="<?php echo $det->questionTypeID ?>">
                                                        <option value=""></option>
                                                        <?php foreach ($values as $val) : ?>
                                                          <option value="<?php echo $val ?>"><?php echo $val ?></option>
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
                                                      <textarea class="reasons form-control" id="reason_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input alasan disini.." rows="4"></textarea>
                                                    </td>
                                                  </tr>
                                                  <?php 
                                                      }
                                                  ?>
                                                </tbody>
                                              </table>

                                              
                                            </td>
                                        </tr>
                                        <?php } ?>
                                      <?php 
                                          $i++;
                                        } 
                                    } else {?>
                                    <tr>
                                      <td colspan="11" align="center"><span class="fa fa-exclamation-circle"></span> &nbsp;Tidak ada pertanyaan ditemukan!</td>
                                    </tr>
                                    <?php } ?>
                                </table>
                                <?php } ?>
                                <?php // } else { ?>
                                 <!--  <table class="table table-hover">
                                    <tr>
                                      <td colspan="11" align="center"><span class="fa fa-exclamation-circle"></span> &nbsp;Asessment telah selesai di-submit oleh anda !</td>
                                    </tr>
                                </table> -->
                                <?php // } ?>
              </div>
              <div class="action-footer">
                <button type="button" id="btnBack" class="btn-modern btn-modern-muted"><span class="fa fa-arrow-left"></span><strong>Kembali</strong></button>
                <div class="action-right">
                  <?php if ($page > 1) : ?>
                    <button type="button" id="btnNext" class="btn-modern btn-modern-primary"><strong>Selanjutnya</strong><span class="fa fa-arrow-right"></span></button>
                  <?php endif; ?>
                  <button type="button" id="btnStart" class="btn-modern btn-modern-primary"><strong>Mulai</strong><span class="fa fa-play"></span></button>
                  <button type="button" id="btnCheck" class="btn-modern btn-modern-muted"><strong>Cek Jawaban</strong><span class="fa fa-search"></span></button>
                </div>
              </div>
            </div>

            <div class="assessment-card navigator-card">
              <div class="assessment-card-header">
                <span class="fa fa-map"></span>
                <h3 class="assessment-title">Daftar Isi</h3>
              </div>
              <div class="assessment-card-body question-nav-scroll">
                <table class="nav-question-table">
                  <thead>
                    <tr>
                      <th width="40px">No.</th>
                      <th>Question</th>
                      <th width="60px">Filled?</th>
                      <th width="90px">Check</th>
                    </tr>
                  </thead>
                  <tbody>
                                      <?php 
                                          $no = 1;
                                          foreach($detail as $det) : ?>
                                        <tr>
                                          <td align="center"><?php echo $no ?></td>
                                          <td>
                                            <a href="javascript:void(0)" class="pageLink" data-page="<?php echo $pageDet[$det->questionID] ?>" data-id="<?php echo $det->questionID ?>">
                                            <?php if ($det->questionCaption == "") { ?>
                                              Question #<?php echo $no ?>
                                            <?php } else { 
                                              echo $det->questionCaption;
                                            } ?>
                                            </a></td>
                                          <td align="center"><input type="checkbox" data-id="<?php echo $det->questionID ?>" class="filled" disabled /></td>
                                          <td><span class="checkfld" data-id="<?php echo $det->questionID ?>">-</span></td>
                                        </tr>
                                      <?php
                                          $no++; 
                                          endforeach; ?>
                                    </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </main>

  <?php include "includes/footer3.php" ?>

  <div class="bootstrap-stuff">
   
    <?php include "includes/class/popup_refresh.php"; ?>
    <?php include "includes/exam/add_category_dialog.php"; ?>
    <?php include "includes/exam/add_exam_dialog.php"; ?>
    <?php include "includes/exam/add_answer_dialog.php"; ?>
  </div>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/test.js?t=<?php echo time() ?>"></script>
</body>
</html>
