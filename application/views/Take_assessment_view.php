<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | Take Assessment (Actual)</title>
<?php include "includes/include_js_css.php"; ?>
  <!-- Face detection powered by Local Cached MediaPipe Tasks Vision -->
  <link rel="modulepreload" href="<?= base_url() ?>models/mediapipe/vision_bundle.mjs">
  <link rel="preload" href="<?= base_url() ?>models/mediapipe/blaze_face_short_range.tflite" as="fetch" crossorigin="anonymous">

  <style>
    body.assessment-actual-page { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background:#fff; overflow-x: hidden; }
    [x-cloak]{display:none!important}
    .assessment-actual-page .content-wrapper{background:transparent!important;margin-left:0!important;min-height:auto!important;padding:0!important;}
    .assessment-actual-page .content{margin:0!important;}
    .assessment-actual-page .assessment-banner{position:relative;border-radius:20px;overflow:hidden;margin-bottom:24px;background:#00AEF0;box-shadow:0 4px 5.5px rgba(0,0,0,.13)}
    .assessment-actual-page .assessment-banner img{width:100%;height:100%;object-fit:cover;object-position:center}
    .assessment-actual-page .assessment-banner-content{position:relative;z-index:2;padding:28px 32px;color:#fff}
    .assessment-actual-page .assessment-banner h2{margin:0;font-size:20px;font-weight:900;color:#fff}
    .assessment-actual-page .assessment-banner p{margin:6px 0 0;color:rgba(255,255,255,.9);font-size:12px;font-weight:700}
    .assessment-actual-page .assessment-main-shell{background:#f4f4f5;border-radius:20px;padding:24px;margin-bottom:24px;}
    .assessment-actual-page .control-box{position:sticky;top:80px;z-index:30;background:#fff;border:1px solid #eef2f7;border-radius:18px;border-top-left-radius:0px;padding:8px 16px;margin:0 0 18px;box-shadow:0 10px 28px rgba(15,23,42,.08)}
    .assessment-actual-page .control-box-inner{display:flex;align-items:center;justify-content:space-between;gap:12px;width:100%;box-sizing:border-box;}
    .assessment-actual-page .control-item{flex:0 0 auto;}
    .assessment-actual-page .control-item.item-page{flex:1;max-width:200px;}
    .assessment-actual-page .control-item.item-prev,.assessment-actual-page .control-item.item-next{min-width:130px;}
    .assessment-actual-page .control-item.item-action{min-width:130px;}
    .assessment-actual-page .time-box{position:fixed;right:28px;top:78px;z-index:40;background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%);color:#fff;border-bottom-left-radius:18px;padding:12px 18px;box-shadow:0 10px 25px rgba(1,167,230,.28);font-size:13px;font-weight:900}
    .assessment-actual-page .btn{border:0!important;border-radius:12px!important;min-height:36px;padding:8px 14px!important;font-size:12px!important;font-weight:700!important;box-shadow:none!important;transition:all 0.2s ease;}
    .assessment-actual-page .btn-warning,.assessment-actual-page .btn-default{background:linear-gradient(90deg,#FCFCFC 0%,#E0E0E0 100%)!important;color:#52525b!important;}
    .assessment-actual-page .btn-success,.assessment-actual-page .btn-primary,.assessment-actual-page .btn-info{background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%)!important;color:#fff!important;box-shadow:0 4px 10px rgba(1,167,230,.22)!important;}
    .assessment-actual-page .form-control{border:1px solid #e5e7eb!important;border-radius:12px!important;box-shadow:none!important;background:#f9fafb!important;font-size:12px!important;padding:9px 12px!important;color:#111827!important;height:auto!important;}
    .assessment-actual-page .form-control:focus{border-color:#00aef0!important;box-shadow:0 0 0 3px rgba(0,174,240,.15)!important;outline:none!important;}
    .assessment-actual-page .progress2{position:relative;display:flex;gap:88px;overflow-x:auto;background:#fff;border:1px solid #eef2f7;border-radius:18px;padding:24px 32px 28px;margin:0 0 20px;box-shadow:0 10px 28px rgba(15,23,42,.05);}
    .assessment-actual-page .progress2::-webkit-scrollbar{height:7px}.assessment-actual-page .progress2::-webkit-scrollbar-track{background:#f1f5f9;border-radius:999px}.assessment-actual-page .progress2::-webkit-scrollbar-thumb{background:#7dd3fc;border-radius:999px}
    .assessment-actual-page .progress-track{position:absolute;left:52px;right:52px;top:45px;height:3px;background:#e5e7eb;border-radius:999px;z-index:0}
    .assessment-actual-page .progress-step{position:relative;z-index:1;flex:0 0 120px;text-align:center;color:#52525b;font-size:11px;font-weight:900;line-height:1.35;padding-top:58px;white-space:normal!important;}
    .assessment-actual-page .progress-step:before{content:'\f023';font-family:FontAwesome;position:absolute;top:0;left:50%;transform:translateX(-50%);width:46px;height:46px;border-radius:999px;background:#e5e7eb;border:3px solid #a1a1aa;color:#fff;display:flex;align-items:center;justify-content:center;font-size:15px;}
    .assessment-actual-page .progress-step.is-active:before{content:'\f017';background:#0ea5e9;border-color:#7dd3fc;box-shadow:0 0 0 5px rgba(14,165,233,.14)}
    .assessment-actual-page .progress-step.is-complete:before{content:'\f00c';background:#0891b2;border-color:#7dd3fc;}

    /* Fixed timeline track: same style as dashboard timeline */
    .assessment-actual-page .actual-timeline-card{
      background:#fff;
      border:1px solid #eef2f7;
      border-radius:18px;
      padding:22px 26px;
      margin:0 0 20px;
      box-shadow:0 10px 28px rgba(15,23,42,.05);
      overflow:hidden;
      position:relative;
    }
    .assessment-actual-page .actual-timeline-header{
      display:flex;
      align-items:center;
      gap:12px;
      margin-bottom:22px;
    }
    .assessment-actual-page .actual-timeline-icon{
      width:42px;
      height:42px;
      border-radius:14px;
      background:#e0f2fe;
      color:#0284c7;
      display:flex;
      align-items:center;
      justify-content:center;
      flex-shrink:0;
      font-size:18px;
    }
    .assessment-actual-page .actual-timeline-subtitle{
      color:#0284c7;
      font-size:12px;
      font-weight:800;
      line-height:1.2;
    }
    .assessment-actual-page .actual-timeline-title{
      color:#0284c7;
      font-size:18px;
      font-weight:900;
      line-height:1.3;
      margin-top:3px;
    }
    .assessment-actual-page .actual-timeline-wrap{
      position:relative;
      padding:4px 42px 0;
    }
    .assessment-actual-page .actual-timeline-track{
      display:flex;
      gap:78px;
      overflow-x:auto;
      scroll-behavior:smooth;
      padding:8px 0 18px;
      position:relative;
      z-index:2;
    }
    .assessment-actual-page .actual-timeline-track::-webkit-scrollbar{height:7px}
    .assessment-actual-page .actual-timeline-track::-webkit-scrollbar-track{background:#f1f5f9;border-radius:999px}
    .assessment-actual-page .actual-timeline-track::-webkit-scrollbar-thumb{background:#7dd3fc;border-radius:999px}
    .assessment-actual-page .actual-timeline-line{
      position:absolute;
      top:30px;
      left:74px;
      right:74px;
      height:3px;
      background:#e5e7eb;
      border-radius:999px;
      z-index:1;
    }
    .assessment-actual-page .actual-timeline-item{
      position:relative;
      z-index:2;
      flex:0 0 120px;
      display:flex;
      flex-direction:column;
      align-items:center;
    }
    .assessment-actual-page .actual-timeline-dot{
      width:46px;
      height:46px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      border:3px solid;
      font-size:16px;
      color:#fff;
      background:#e5e7eb;
      border-color:#a1a1aa;
    }
    .assessment-actual-page .actual-timeline-dot.complete{
      background:#0891b2;
      border-color:#7dd3fc;
    }
    .assessment-actual-page .actual-timeline-dot.active{
      background:#0ea5e9;
      border-color:#7dd3fc;
      box-shadow:0 0 0 5px rgba(14,165,233,.14);
    }
    .assessment-actual-page .actual-timeline-dot.locked{
      background:#e5e7eb;
      border-color:#a1a1aa;
    }
    .assessment-actual-page .actual-timeline-label{
      margin-top:10px;
      max-width:120px;
      min-height:30px;
      text-align:center;
      color:#52525b;
      font-size:11px;
      font-weight:900;
      line-height:1.35;
      display:-webkit-box;
      -webkit-line-clamp:2;
      -webkit-box-orient:vertical;
      overflow:hidden;
    }
    .assessment-actual-page .actual-timeline-badge{
      margin-top:6px;
      height:20px;
      padding:0 8px;
      border-radius:6px;
      color:#fff;
      font-size:10px;
      font-weight:900;
      display:inline-flex;
      align-items:center;
      gap:4px;
    }
    .assessment-actual-page .actual-timeline-badge.open{background:#15803d}
    .assessment-actual-page .actual-timeline-badge.locked{background:#a1a1aa}
    .assessment-actual-page .actual-timeline-arrow{
      position:absolute;
      top:20px;
      z-index:6;
      width:30px;
      height:30px;
      border-radius:999px;
      border:0;
      color:#fff;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      transition:all .2s ease;
    }
    .assessment-actual-page .actual-timeline-arrow:hover{transform:translateY(-1px);opacity:.92}
    .assessment-actual-page .actual-timeline-arrow.left{left:0;background:#38bdf8}
    .assessment-actual-page .actual-timeline-arrow.right{right:0;background:#111827}

    /* hide old timeline CSS if global stylesheet still injects it */
    .assessment-actual-page .progress2,
    .assessment-actual-page .progress-track,
    .assessment-actual-page .progress-step{
      all:unset;
    }

    .assessment-actual-page .box{background:#fff!important;border:1px solid #eef2f7!important;border-radius:18px!important;box-shadow:0 10px 30px rgba(15,23,42,.05)!important;margin-bottom:18px!important;overflow:hidden!important;}
    .assessment-actual-page .box-header{display:flex;align-items:center;gap:10px;background:linear-gradient(90deg,#f8fafc 0%,#eef9ff 100%)!important;border-bottom:1px solid #e5e7eb!important;padding:18px 22px!important;}
    .assessment-actual-page .box-title{margin:0!important;width:100%;font-size:15px!important;font-weight:900!important;color:#27272a!important;line-height:1.5!important;}
    .assessment-actual-page .box-title .fa,.assessment-actual-page .box-header>.fa{width:34px;height:34px;border-radius:10px;background:#e0f2fe;color:#0284c7;display:inline-flex;align-items:center;justify-content:center;margin-right:8px;}
    .assessment-actual-page .box-body{padding:20px 22px!important;}
    .assessment-actual-page #userTable{width:100%;border-collapse:separate!important;border-spacing:0;margin:0!important;}
    .assessment-actual-page #userTable td{border:1px solid #e5e7eb!important;padding:13px 15px!important;font-size:12px;line-height:1.6;color:#3f3f46;}
    .assessment-actual-page #userTable td:first-child{width:220px;background:#f8fafc;color:#52525b;font-weight:900;}
    .assessment-actual-page .question-page{width:100%;border-collapse:separate!important;border-spacing:0 8px!important;margin:0!important;}
    .assessment-actual-page .question-page > tbody > tr > td{border:0!important;padding:0px 10px!important;font-size:14px;color:#3f3f46;vertical-align:top!important;}
    .assessment-actual-page .question-page td[id^='question_'],.assessment-actual-page .question-page td[id^='group_']{background:#00aef0!important;color:#fff!important;border-radius:12px!important;font-weight:900!important;min-width:42px;text-align:center;vertical-align:middle!important;}
    /* Keep the number, control, and answer aligned for vertical choices. */
    .assessment-actual-page .question-page > tbody > tr > td[id^="question_"],
    .assessment-actual-page .question-page > tbody > tr > td[id^="group_"]{width:44px!important;min-width:44px!important;max-width:44px!important;}
    .assessment-actual-page .question-page > tbody > tr.vertical-answer-row > td.answer-indent{width:44px!important;min-width:44px!important;max-width:44px!important;padding:0!important;}
    .assessment-actual-page .question-page > tbody > tr.vertical-answer-row > td.cell:not(.cell-ans){width:40px!important;min-width:40px!important;max-width:40px!important;text-align:center!important;vertical-align:middle!important;padding:8px 6px!important;}
    .assessment-actual-page .question-page > tbody > tr.vertical-answer-row > td.cell-ans{width:auto!important;vertical-align:middle!important;padding:12px 14px!important;line-height:1.5!important;}
    .assessment-actual-page .question-page > tbody > tr.vertical-answer-row input[type="radio"],
    .assessment-actual-page .question-page > tbody > tr.vertical-answer-row input[type="checkbox"]{display:block;margin:0 auto!important;}
    .assessment-actual-page .question-page > tbody > tr.compact-answer-row > td.compact-number-space{width:44px!important;min-width:44px!important;max-width:44px!important;padding:0!important;}
    .assessment-actual-page .question-page > tbody > tr.compact-answer-row > td:last-child{padding:0 10px 10px!important;}
    .assessment-actual-page .compact-answer-list{display:flex;flex-direction:column;gap:6px;width:min(100%,560px);margin:14px 0 4px;}
    .assessment-actual-page .compact-answer{display:flex!important;align-items:center;gap:12px;min-height:40px;padding:0px 12px;margin:0!important;font-weight:400;line-height:1.4;}
    .assessment-actual-page .compact-answer input[type="radio"],.assessment-actual-page .compact-answer input[type="checkbox"]{flex:0 0 16px;margin:0!important;}
    .assessment-actual-page .compact-answer input[type="number"]{width:48px;flex:none;}
    .assessment-actual-page .compact-answer span{min-width:0;word-break:break-word;}
    .assessment-actual-page .cell-ans{background:#f8fafc!important;border:1px solid #e5e7eb!important;border-radius:12px!important;cursor:pointer;transition:all .18s ease;}
    .assessment-actual-page .cell-ans:hover{background:#eef9ff!important;border-color:#bae6fd!important;}
    .assessment-actual-page input[type='radio'],.assessment-actual-page input[type='checkbox']{width:16px;height:16px;accent-color:#00aef0;}
    .assessment-actual-page textarea.form-control{width:100%!important;resize:vertical;}
    .assessment-actual-page .row{margin-left:0!important;margin-right:0!important}.assessment-actual-page [class*='col-']{box-sizing:border-box;}
    .assessment-actual-page .col-md-8{width:calc(100% - 360px)!important;padding-right:18px!important;}
    .assessment-actual-page .col-md-4{width:360px!important;}
    .assessment-actual-page .col-md-8,.assessment-actual-page .col-md-4{float:left!important;}
    .assessment-actual-page .col-md-12:after{content:'';display:block;clear:both;}
    .assessment-actual-page .col-md-4 .box{position:sticky;top:194px;}
    .assessment-actual-page .col-md-4 table.table{width:100%;border-collapse:separate!important;border-spacing:0 7px!important;}
    .assessment-actual-page .col-md-4 table.table th{background:#f8fafc!important;color:#64748b!important;font-size:11px!important;font-weight:900!important;padding:10px!important;border:0!important;}
    .assessment-actual-page .col-md-4 table.table td{background:#fff!important;border:1px solid #eef2f7!important;padding:9px 10px!important;font-size:12px!important;vertical-align:middle!important;}
    .assessment-actual-page .col-md-4 table.table a{color:#0284c7!important;font-weight:800!important;text-decoration:none!important;}
    .assessment-actual-page .filled{appearance:none;-webkit-appearance:none;width:18px!important;height:18px!important;border-radius:50%;border:2px solid #cbd5e1;background:#f8fafc;position:relative;opacity:1!important;}
    .assessment-actual-page .filled:checked{background:#10b981;border-color:#10b981;}
    .assessment-actual-page .filled:checked:after{content:'';position:absolute;left:4px;top:1px;width:5px;height:9px;border:solid white;border-width:0 2px 2px 0;transform:rotate(45deg);}
    .assessment-actual-page #filterMap{height:34px!important;min-width:140px;}
    .assessment-actual-page .pauli-col{margin-right:8px}.assessment-actual-page .btn-pauli{min-width:30px!important;height:28px!important;padding:4px!important;border:1px solid #e5e7eb!important;background:#fff!important;color:#111827!important}.assessment-actual-page .text-pauli{border:1px solid #e5e7eb!important;border-radius:6px!important;}
    .assessment-actual-page .bootstrap-stuff .modal,.assessment-actual-page .modal{font-size:12px!important;}

    /* Floating camera preview — Windows OS 1:1 Square Window Style (GPU 120FPS Translate3d & 8-Direction Outer Rim Resize) */
    .camera-float{position:fixed;top:0;left:0;right:auto;bottom:auto;width:195px;height:195px;aspect-ratio:1/1!important;min-width:115px;min-height:115px;max-width:96vw;max-height:96vh;background:#0f172a;border:2.5px solid #0284c7;border-radius:12px;box-shadow:0 14px 35px rgba(15,23,42,.45);z-index:9990;overflow:visible!important;color:#fff;display:none;flex-direction:column;box-sizing:border-box;font-family:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif;touch-action:none;user-select:none;-webkit-user-select:none;will-change:transform,width,height;transition:border-color .2s ease, box-shadow .2s ease;}
    .camera-float-inner{width:100%;height:100%;display:flex;flex-direction:column;overflow:hidden;border-radius:9.5px;background:#0f172a;position:relative;z-index:10;}
    .camera-float.is-dragging,.camera-float.is-resizing{transition:none!important;box-shadow:0 20px 48px rgba(0,0,0,.6), 0 0 0 2px #38bdf8!important;}
    /* IMPORTANT (DO NOT OVERWRITE - see .agents/skills/mobile-uiux/SKILL.md):
     * Keep #cameraFloat completely hidden whenever no webcam hardware is connected (.is-hidden-no-webcam or :not(.is-visible)).
     */
    .camera-float:not(.is-visible),
    .camera-float.is-hidden-no-webcam{display:none!important;visibility:hidden!important;pointer-events:none!important;}
    .camera-float.is-visible:not(.is-hidden-no-webcam){display:flex!important;}
    .camera-float.is-ok{border-color:#22c55e;box-shadow:0 10px 28px rgba(34,197,94,.22);}
    .camera-float.has-warning{border-color:#ef4444;box-shadow:0 0 25px rgba(239,68,68,.5);animation:cameraWarningPulse 1.5s infinite alternate;}
    .camera-float.has-multi-warning{border-color:#f59e0b;box-shadow:0 0 25px rgba(245,158,11,.5);}
    @keyframes cameraWarningPulse {
      0% { box-shadow: 0 0 10px rgba(239,68,68,.3); }
      100% { box-shadow: 0 0 25px rgba(239,68,68,.65); }
    }
    /* 8-Direction Windows OS Edge & Corner Resize Zones (Straddling Outer Border so Header is 100% Free to Drag) */
    .cam-resize-edge,.cam-resize-corner{position:absolute;z-index:60;touch-action:none;user-select:none;}
    .cam-resize-n{top:-6px;left:10px;right:10px;height:10px;cursor:ns-resize!important;}
    .cam-resize-s{bottom:-6px;left:10px;right:10px;height:10px;cursor:ns-resize!important;}
    .cam-resize-e{right:-6px;top:10px;bottom:10px;width:10px;cursor:ew-resize!important;}
    .cam-resize-w{left:-6px;top:10px;bottom:10px;width:10px;cursor:ew-resize!important;}
    .cam-resize-nw{top:-7px;left:-7px;width:16px;height:16px;cursor:nwse-resize!important;z-index:65;}
    .cam-resize-ne{top:-7px;right:-7px;width:16px;height:16px;cursor:nesw-resize!important;z-index:65;}
    .cam-resize-sw{bottom:-7px;left:-7px;width:16px;height:16px;cursor:nesw-resize!important;z-index:65;}
    .cam-resize-se{bottom:-7px;right:-7px;width:16px;height:16px;cursor:nwse-resize!important;z-index:65;}
    .camera-float-header{flex:0 0 30px;height:30px;padding:0 10px;display:flex;align-items:center;justify-content:space-between;gap:6px;background:linear-gradient(90deg,#0ea5e9 0%,#0284c7 100%);font-size:11px;font-weight:800;cursor:move!important;user-select:none;touch-action:none;position:relative;z-index:30;}
    .camera-float.is-ok .camera-float-header{background:linear-gradient(90deg,#16a34a 0%,#059669 100%);}
    .camera-float.has-warning .camera-float-header{background:linear-gradient(90deg,#dc2626 0%,#b91c1c 100%);}
    .camera-float.has-multi-warning .camera-float-header{background:linear-gradient(90deg,#d97706 0%,#b45309 100%);}
    .camera-float-actions{display:none!important;}
    .camera-video-wrap{position:relative;flex:1 1 auto;width:100%;min-height:50px;background:#000;overflow:hidden;line-height:0;touch-action:none;cursor:move;}
    .camera-float video{position:absolute;top:0;left:0;display:block;width:100%;height:100%;background:#000;transform:scaleX(-1);object-fit:cover;pointer-events:none;touch-action:none;}
    .camera-face-canvas{position:absolute;top:0;left:0;width:100%;height:100%;z-index:20;pointer-events:none;transform:scaleX(-1);object-fit:cover;}
    .camera-float.minimized .camera-video-wrap{display:none;}
    .camera-float.minimized{width:185px;height:auto!important;}
    .camera-float-status{flex:0 0 auto;padding:4px 8px;font-size:10px;font-weight:700;background:#1e293b;color:#e2e8f0;display:flex;align-items:center;gap:6px;cursor:move;}
    .camera-status-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;background:#94a3b8;}
    .camera-status-dot.dot-ok{background:#22c55e;box-shadow:0 0 8px #22c55e;}
    .camera-status-dot.dot-danger{background:#ef4444;box-shadow:0 0 8px #ef4444;animation:cameraWarningPulse 1s infinite alternate;}
    .camera-status-dot.dot-warning{background:#f59e0b;box-shadow:0 0 8px #f59e0b;}
    .camera-status-dot.dot-loading{background:#38bdf8;animation:cameraWarningPulse .8s infinite alternate;}
    .camera-face-warning{flex:0 0 auto;display:none;padding:5px 8px;font-size:9.5px;font-weight:800;color:#fff;align-items:center;gap:5px;line-height:1.25;}
    .camera-face-warning.is-visible{display:flex;}
    .camera-face-warning.warning-danger{background:linear-gradient(90deg,#dc2626 0%,#991b1b 100%);}
    .camera-face-warning.warning-caution{background:linear-gradient(90deg,#d97706 0%,#92400e 100%);}
    .camera-open-btn{display:none!important;}

    /* Big Face Alert Modal */
    .face-alert-modal{z-index:99999!important;}
    .face-alert-modal.modal{z-index:99999!important;}
    .face-alert-modal .modal-dialog{max-width:520px;margin:60px auto;}
    .face-alert-content{border:0!important;border-radius:24px!important;background:#ffffff!important;box-shadow:0 25px 60px rgba(15,23,42,.45)!important;overflow:hidden!important;}
    .face-alert-icon-wrap{width:90px;height:90px;border-radius:50%;margin:0 auto 18px;display:flex;align-items:center;justify-content:center;font-size:42px;transition:all .3s ease;}
    .face-alert-icon-wrap.icon-danger{background:#fee2e2;color:#dc2626;box-shadow:0 0 0 10px rgba(239,68,68,.15);animation:alertIconPulse 1.4s infinite;}
    .face-alert-icon-wrap.icon-warning{background:#fef3c7;color:#d97706;box-shadow:0 0 0 10px rgba(245,158,11,.15);animation:alertIconPulse 1.4s infinite;}
    .face-alert-icon-wrap.icon-success{background:#dcfce7;color:#16a34a;box-shadow:0 0 0 10px rgba(34,197,94,.15);}
    @keyframes alertIconPulse {
      0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239,68,68,.4); }
      70% { transform: scale(1.06); box-shadow: 0 0 0 18px rgba(239,68,68,0); }
      100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239,68,68,0); }
    }
    .face-alert-title{font-size:22px!important;font-weight:900!important;color:#0f172a!important;margin:0 0 10px!important;line-height:1.3!important;}
    .face-alert-desc{font-size:13px!important;color:#475569!important;line-height:1.6!important;margin:0 0 20px!important;}
    .face-alert-cam-preview{background:#0f172a;border-radius:16px;padding:16px 20px;margin-bottom:24px;position:relative;display:flex;align-items:center;justify-content:space-between;border:2px solid #334155;}
    .face-alert-live-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.1);padding:5px 12px;border-radius:999px;font-size:11px;font-weight:900;color:#94a3b8;letter-spacing:.5px;}
    .face-alert-live-tag .live-dot{width:8px;height:8px;border-radius:50%;background:#ef4444;animation:cameraWarningPulse .8s infinite alternate;}
    .face-alert-live-tag .live-dot.dot-green{background:#22c55e!important;}
    .face-alert-cam-status{font-size:13px;font-weight:800;color:#f8fafc;}
    .face-alert-cam-status.status-ok{color:#4ade80;}
    .face-alert-cam-status.status-searching{color:#fbbf24;}
    .face-alert-cam-status.status-multi{color:#f97316;}
    .btn-face-dismiss{width:100%!important;min-height:46px!important;border-radius:12px!important;border:0!important;font-size:14px!important;font-weight:900!important;color:#fff!important;background:linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%)!important;box-shadow:0 8px 20px rgba(1,167,230,.3)!important;cursor:pointer;transition:transform .15s ease, box-shadow .15s ease;}
    .btn-face-dismiss:hover{box-shadow:0 12px 25px rgba(1,167,230,.45)!important;transform:translateY(-1px);}
    ::-webkit-scrollbar{width:8px;height:8px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:rgba(14,165,233,.45);border-radius:999px}::-webkit-scrollbar-thumb:hover{background:rgba(14,165,233,.75)}

    /* Layout for Desktop & Mobile Daftar Isi */
    .assessment-layout .nav-toggle-wrap{width:100%;text-align:right;margin-bottom:12px;}
    .btn-toggle-nav{display:inline-flex;align-items:center;gap:6px;background:#f0f9ff!important;border:1.5px solid #0284c7!important;color:#0284c7!important;border-radius:12px!important;padding:8px 16px!important;font-size:12px!important;font-weight:800!important;box-shadow:0 4px 12px rgba(2,132,199,.12)!important;cursor:pointer;transition:all .2s ease;}
    .btn-toggle-nav:hover{background:#0284c7!important;color:#fff!important;}

    @media(min-width:1101px){
      .assessment-layout .col-md-12:after{content:'';display:block;clear:both;}
      .assessment-layout .col-md-4.col-nav{
        float:right!important;
        width:340px!important;
        margin:0 0 16px 18px!important;
        padding:0!important;
      }
      .assessment-layout .col-md-8.col-question{
        float:left!important;
        width:calc(100% - 358px)!important;
        padding:0!important;
      }
      .assessment-layout.nav-closed .col-md-8.col-question{
        width:100%!important;
        float:none!important;
      }
    }

    @media(max-width:1100px){
      .assessment-layout .col-md-8.col-question,
      .assessment-layout .col-md-4.col-nav{
        width:100%!important;
        padding:0!important;
        float:none!important;
        margin-left:0!important;
        margin-right:0!important;
      }
      .assessment-layout .col-md-4.col-nav{
        margin-bottom:16px!important;
      }
      .assessment-actual-page .col-md-4 .box{
        position:relative;
        top:auto;
      }
    }

    @media(max-width:768px){
      /* Fixed Bottom App Navigation Bar (Modern Mobile CBT App) */
      .assessment-actual-page .control-box{
        position:fixed!important;
        top:auto!important;
        bottom:0!important;
        left:0!important;
        right:0!important;
        width:100%!important;
        max-width:100vw!important;
        box-sizing:border-box!important;
        z-index:1000!important;
        background:rgba(255,255,255,0.98)!important;
        backdrop-filter:blur(16px)!important;
        -webkit-backdrop-filter:blur(16px)!important;
        border-top:1.5px solid #e2e8f0!important;
        border-radius:20px 20px 0 0!important;
        box-shadow:0 -8px 25px rgba(15,23,42,.14)!important;
        padding:8px 8px 10px!important;
        margin:0!important;
        overflow:visible!important;
      }
      .assessment-actual-page .control-box-inner{
        display:flex!important;
        align-items:center!important;
        justify-content:space-between!important;
        gap:5px!important;
        width:100%!important;
        max-width:100%!important;
        box-sizing:border-box!important;
        margin:0!important;
      }
      .assessment-actual-page .control-item{
        flex:1 1 0%!important;
        min-width:0!important;
        width:auto!important;
        max-width:none!important;
        box-sizing:border-box!important;
      }
      .assessment-actual-page .control-item.item-page{
        flex:1.05 1 0%!important;
        min-width:0!important;
      }
      .assessment-actual-page .control-item.item-action{
        flex:1.2 1 0%!important;
        min-width:0!important;
      }
      .assessment-actual-page .control-box .btn{
        min-height:42px!important;
        height:42px!important;
        padding:6px 2px!important;
        font-size:11px!important;
        font-weight:800!important;
        border-radius:12px!important;
        width:100%!important;
        min-width:0!important;
        display:inline-flex!important;
        align-items:center!important;
        justify-content:center!important;
        gap:3px!important;
        white-space:nowrap!important;
        box-sizing:border-box!important;
        overflow:hidden!important;
        text-overflow:ellipsis!important;
      }
      .assessment-actual-page .control-box .btnBackTop{
        background:linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%)!important;
        color:#52525b!important;
        border:1px solid #d4d4d8!important;
      }
      .assessment-actual-page .control-box .btnNextTop{
        background:linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%)!important;
        color:#ffffff!important;
        border:0!important;
        box-shadow:0 4px 12px rgba(1,167,230,.25)!important;
      }
      .assessment-actual-page .control-box .btnStart,
      .assessment-actual-page .control-box .btnProceed{
        background:linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%)!important;
        color:#ffffff!important;
        border:0!important;
        box-shadow:0 4px 12px rgba(1,167,230,.3)!important;
      }
      .assessment-actual-page .control-box .btnCheck{
        background:linear-gradient(90deg, #10b981 0%, #059669 100%)!important;
        color:#ffffff!important;
        border:0!important;
      }
      .assessment-actual-page .control-box .form-control{
        min-height:42px!important;
        height:42px!important;
        padding:6px 2px!important;
        font-size:11px!important;
        font-weight:800!important;
        border-radius:12px!important;
        border:1.5px solid #cbd5e1!important;
        background:#f8fafc!important;
        color:#0f172a!important;
        width:100%!important;
        min-width:0!important;
        box-sizing:border-box!important;
        text-align:center!important;
        text-overflow:ellipsis!important;
      }
      .assessment-actual-page .time-box{
        right:6px!important;
        top:74px!important;
        bottom:auto!important;
        z-index:45!important;
        padding:5px 10px!important;
        font-size:11px!important;
        border-radius:0 0 10px 10px!important;
        box-shadow:0 4px 12px rgba(1,167,230,.25)!important;
      }

      /* Compact Floating Camera Preview — Default di Pojok Kanan Atas (1:1 Square) agar tidak menutupi tombol/soal */
      .camera-float{
        position:fixed!important;
        top:0;
        left:0;
        bottom:auto;
        right:auto;
        width:135px;
        height:135px;
        aspect-ratio:1/1!important;
        min-width:110px!important;
        min-height:110px!important;
        max-width:96vw!important;
        max-height:92vh!important;
        border-radius:10px!important;
        border-width:2px!important;
        box-shadow:0 8px 24px rgba(15,23,42,.4)!important;
        z-index:9990!important;
        overflow:visible!important;
        touch-action:none!important;
        user-select:none!important;
        -webkit-user-select:none!important;
      }
      .camera-float-header{
        flex:0 0 26px!important;
        height:26px!important;
        padding:0 6px!important;
        font-size:9.5px!important;
        font-weight:800!important;
        display:flex!important;
        align-items:center!important;
        justify-content:space-between!important;
        touch-action:none!important;
        cursor:move!important;
      }
      .camera-float-header #cameraHeaderTitle{
        font-size:9.5px!important;
        white-space:nowrap!important;
        overflow:hidden!important;
        text-overflow:ellipsis!important;
      }
      .camera-float-actions{
        display:none!important;
      }
      .camera-video-wrap{
        flex:1 1 auto!important;
        width:100%!important;
        min-height:50px!important;
        background:#000!important;
        overflow:hidden!important;
        touch-action:none!important;
        cursor:move!important;
      }
      .camera-float video{
        position:absolute!important;
        top:0!important;
        left:0!important;
        width:100%!important;
        height:100%!important;
        object-fit:cover!important;
        pointer-events:none;
        touch-action:none!important;
      }
      .camera-float-status{
        flex:0 0 auto!important;
        padding:3px 6px!important;
        font-size:9px!important;
        line-height:1.2!important;
        gap:4px!important;
      }
      .camera-status-dot{
        width:6px!important;
        height:6px!important;
      }
      .camera-face-warning{
        flex:0 0 auto!important;
        padding:4px 6px!important;
        font-size:9px!important;
        line-height:1.25!important;
        gap:4px!important;
      }
      .camera-open-btn{
        display:none!important;
      }

      /* Hide static footer on mobile to avoid overlapping bottom navbar */
      footer.fixed.bottom-0{
        display:none!important;
      }

      /* Compact Timeline Progress Card */
      .assessment-actual-page .actual-timeline-card{
        padding:12px 10px!important;
        margin-bottom:12px!important;
        border-radius:14px!important;
      }
      .assessment-actual-page .actual-timeline-header{
        gap:8px!important;
        margin-bottom:12px!important;
      }
      .assessment-actual-page .actual-timeline-icon{
        width:32px!important;
        height:32px!important;
        border-radius:8px!important;
        font-size:14px!important;
      }
      .assessment-actual-page .actual-timeline-subtitle{
        font-size:10px!important;
      }
      .assessment-actual-page .actual-timeline-title{
        font-size:13px!important;
        margin-top:1px!important;
        font-weight:800!important;
      }
      .assessment-actual-page .actual-timeline-wrap{
        padding:2px 24px 0!important;
      }
      .assessment-actual-page .actual-timeline-arrow{
        width:22px!important;
        height:22px!important;
        font-size:10px!important;
        top:16px!important;
      }
      .assessment-actual-page .actual-timeline-track{
        gap:24px!important;
        padding:4px 0 8px!important;
      }
      .assessment-actual-page .actual-timeline-line{
        top:22px!important;
        left:30px!important;
        right:30px!important;
        height:2px!important;
      }
      .assessment-actual-page .actual-timeline-item{
        flex:0 0 80px!important;
      }
      .assessment-actual-page .actual-timeline-dot{
        width:34px!important;
        height:34px!important;
        font-size:12px!important;
      }
      .assessment-actual-page .actual-timeline-label{
        font-size:10px!important;
        max-width:80px!important;
        min-height:24px!important;
        margin-top:5px!important;
      }
      .assessment-actual-page .actual-timeline-badge{
        font-size:9px!important;
        height:16px!important;
        padding:0 4px!important;
        margin-top:3px!important;
      }

      /* Main container & Questions Card */
      .assessment-actual-page main{
        padding-bottom:110px!important;
      }
      .assessment-actual-page main > div{
        padding:8px 6px 110px!important;
      }
      .assessment-actual-page .assessment-main-shell{
        padding:10px 8px!important;
        border-radius:14px!important;
        margin-bottom:12px!important;
      }
      .assessment-actual-page .box{
        border-radius:14px!important;
        margin-bottom:12px!important;
      }
      .assessment-actual-page .box-header{
        padding:12px 10px!important;
      }
      .assessment-actual-page .box-title{
        font-size:13px!important;
      }
      .assessment-actual-page .box-body{
        padding:12px 6px!important;
      }
      /* Question Page & Choices Formatting on Mobile */
      .assessment-actual-page .question-page {
        display: block !important;
        width: 100% !important;
      }
      .assessment-actual-page .question-page > tbody {
        display: block !important;
        width: 100% !important;
      }
      .assessment-actual-page .question-page > tbody > tr {
        display: block !important;
        width: 100% !important;
        box-sizing: border-box !important;
      }
      
      /* Question Row (Number + Text) */
      .assessment-actual-page .question-page > tbody > tr:first-child,
      .assessment-actual-page .question-page > tbody > tr:has(td[id^='question_']),
      .assessment-actual-page .question-page > tbody > tr:has(td[id^='group_']) {
        display: flex !important;
        flex-direction: row !important;
        align-items: flex-start !important;
        gap: 12px !important;
        width: 100% !important;
        padding-bottom: 14px !important;
        margin-bottom: 14px !important;
        border-bottom: 1.5px solid #e2e8f0 !important;
        box-sizing: border-box !important;
      }
      .assessment-actual-page .question-page td[id^='question_'],
      .assessment-actual-page .question-page td[id^='group_'] {
        flex: 0 0 32px !important;
        min-width: 32px !important;
        width: 32px !important;
        height: 32px !important;
        background: #00aef0 !important;
        color: #ffffff !important;
        border-radius: 12px !important;
        font-size: 13px !important;
        font-weight: 900 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        margin-top: 1px !important;
      }
      .assessment-actual-page .question-page .cell-question-text,
      .assessment-actual-page .question-page > tbody > tr > td:nth-child(2):not(.cell):not(.cell-ans) {
        display: block !important;
        flex: 1 1 auto !important;
        width: calc(100% - 44px) !important;
        min-width: 0 !important;
        max-width: calc(100% - 44px) !important;
        font-size: 14px !important;
        font-weight: 400 !important;
        line-height: 1.6 !important;
        color: #3f3f46 !important;
        padding: 0 !important;
        word-break: break-word !important;
        box-sizing: border-box !important;
      }
      /* Hide only the empty right-side score cell on mobile */
      .assessment-actual-page .question-page .cell-question-score,
      .assessment-actual-page .question-page td[align='right'],
      .assessment-actual-page .question-page td:has(.lbl) {
        display: none !important;
      }

      /* Answer choices rows (Grid with 2 columns: 24px radio + 1fr text card) */
      .assessment-actual-page .question-page > tbody > tr:not(:first-child):not(:has(td[id^='question_'])):not(:has(td[id^='group_'])) {
        display: grid !important;
        grid-template-columns: 24px 1fr !important;
        align-items: start !important;
        column-gap: 10px !important;
        row-gap: 10px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        margin-bottom: 12px !important;
      }
      .assessment-actual-page .question-page td.cell:not(.cell-ans) {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 24px !important;
        min-width: 24px !important;
        height: 44px !important;
        min-height: 44px !important;
        padding: 0 !important;
        box-sizing: border-box !important;
      }
      .assessment-actual-page .question-page td.cell:not(.cell-ans) input.answers {
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        min-height: 18px !important;
        accent-color: #00aef0 !important;
        cursor: pointer !important;
        margin: 0 !important;
      }
      .assessment-actual-page .cell-ans {
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 44px !important;
        padding: 10px 14px !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        color: #3f3f46 !important;
        background: #f8fafc !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px !important;
        box-sizing: border-box !important;
        word-break: break-word !important;
        cursor: pointer !important;
        transition: all 0.18s ease !important;
      }
      .assessment-actual-page .cell-ans:hover,
      .assessment-actual-page .cell-ans:active {
        background: #eef9ff !important;
        border-color: #bae6fd !important;
      }
      .assessment-actual-page .question-page td:empty:not(.cell) {
        display: none !important;
      }
      .assessment-actual-page .box-footer{
        display:flex!important;
        flex-direction:column-reverse!important;
        gap:8px!important;
        padding:12px 8px!important;
      }
      .assessment-actual-page .box-footer .footer-left,
      .assessment-actual-page .box-footer .footer-right{
        display:flex!important;
        flex-direction:column!important;
        gap:8px!important;
        width:100%!important;
        float:none!important;
        margin:0!important;
      }
      .assessment-actual-page .box-footer .footer-left .btn,
      .assessment-actual-page .box-footer .footer-right .btn{
        width:100%!important;
        min-height:44px!important;
        display:flex!important;
        align-items:center!important;
        justify-content:center!important;
        font-size:13px!important;
        font-weight:700!important;
        border-radius:12px!important;
        float:none!important;
        margin:0!important;
      }
      .assessment-actual-page #userTable td:first-child{
        width:105px!important;
        padding:10px 8px!important;
        font-size:11px!important;
      }
      .assessment-actual-page #userTable td{
        padding:10px 8px!important;
        font-size:12px!important;
      }
      .assessment-actual-page #btnStartGuide{
        width:100%!important;
        min-height:46px!important;
        font-size:13px!important;
        border-radius:12px!important;
      }

      /* Modal Face Alert on Mobile */
      .face-alert-modal .modal-dialog{
        margin:20px auto!important;
        max-width:92vw!important;
      }
      .face-alert-content{
        border-radius:18px!important;
      }
      .face-alert-content .modal-body{
        padding:20px 16px!important;
      }
      .face-alert-icon-wrap{
        width:60px!important;
        height:60px!important;
        font-size:28px!important;
        margin-bottom:12px!important;
      }
      .face-alert-title{
        font-size:16px!important;
      }
      .face-alert-desc{
        font-size:12px!important;
        margin-bottom:14px!important;
      }
    }


    /* Restore CKEditor / rich text formatting */
    .assessment-actual-page .question-page td table {
    border-collapse: collapse !important;
}

.assessment-actual-page .question-page td table td,
.assessment-actual-page .question-page td table th {
    border: 1px solid #000 !important;
    padding:8px 10px!important;
}

.assessment-actual-page .question-page ol {
    display: block !important;
    list-style-type: decimal !important;
    margin-top: 1em !important;
    margin-bottom: 1em !important;
    padding-left: 40px !important;
}

.assessment-actual-page .question-page ul {
    display: block !important;
    list-style-type: disc !important;
    margin-top: 1em !important;
    margin-bottom: 1em !important;
    padding-left: 40px !important;
}

.assessment-actual-page .question-page li {
    display: list-item !important;
}

.assessment-actual-page .question-page p {
    display: block !important;
    margin-top: 1em !important;
    margin-bottom: 1em !important;
}

.assessment-actual-page .question-page table {
    display: table !important;
    border-collapse: collapse !important;
}

.assessment-actual-page .question-page tr {
    display: table-row !important;
}

.assessment-actual-page .question-page td,
.assessment-actual-page .question-page th {
    display: table-cell !important;
}
  </style>

</head>
<!-- <body class="assessment-actual-page bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }"> -->
<body class="assessment-actual-page bg-white antialiased" x-data="{ sidebarOpen: false }">
  <!-- Mobile Sidebar Backdrop Overlay -->
  <div x-show="sidebarOpen" 
       x-transition:enter="transition-opacity ease-out duration-300"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition-opacity ease-in duration-200"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       @click="sidebarOpen = false"
       class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 lg:hidden"
       x-cloak>
  </div>

  <div id="cameraFloat" class="camera-float" aria-label="Window Kamera" aria-hidden="true">
    <!-- 8-Direction Windows OS Edge & Corner Resize Handles (Straddling Outer Rim) -->
    <div class="cam-resize-edge cam-resize-n" data-dir="n"></div>
    <div class="cam-resize-edge cam-resize-s" data-dir="s"></div>
    <div class="cam-resize-edge cam-resize-e" data-dir="e"></div>
    <div class="cam-resize-edge cam-resize-w" data-dir="w"></div>
    <div class="cam-resize-corner cam-resize-nw" data-dir="nw"></div>
    <div class="cam-resize-corner cam-resize-ne" data-dir="ne"></div>
    <div class="cam-resize-corner cam-resize-sw" data-dir="sw"></div>
    <div class="cam-resize-corner cam-resize-se" data-dir="se"></div>

    <div class="camera-float-inner">
      <div id="cameraFloatHeader" class="camera-float-header" title="Geser untuk memindahkan window kamera">
        <span id="cameraHeaderTitle"><span class="fa fa-video-camera" style="margin-right:4px;opacity:0.95;"></span> Kamera</span>
        <button type="button" id="btnMyViolationLog" onclick="if(window.openMyViolationModal)window.openMyViolationModal();event.stopPropagation();" onpointerdown="event.stopPropagation();" ontouchstart="event.stopPropagation();" style="margin-left:auto;background:rgba(239,68,68,0.92);color:#fff;border:0;border-radius:999px;padding:2px 7px;font-size:9.5px;font-weight:800;line-height:1.35;cursor:pointer;display:inline-flex;align-items:center;gap:3px;" title="Klik untuk melihat riwayat log pelanggaran Anda">
          <span class="fa fa-exclamation-circle"></span>
          <span class="hidden sm:inline">Log:</span>
          <span id="violationCountNum"><?php echo isset($violation_count) ? (int)$violation_count : 0; ?></span>
        </button>
      </div>
      <div class="camera-video-wrap">
        <video id="cameraPreview" autoplay muted playsinline></video>
        <canvas id="cameraFaceCanvas" class="camera-face-canvas"></canvas>
      </div>
      <div id="cameraStatus" class="camera-float-status">
        <span id="cameraStatusDot" class="camera-status-dot dot-loading"></span>
        <span id="cameraStatusText">Menghubungkan...</span>
      </div>
      <div id="cameraFaceWarning" class="camera-face-warning warning-danger">
        <span class="fa fa-exclamation-triangle" style="font-size:14px;flex-shrink:0;"></span>
        <span id="cameraFaceWarningText">Wajah tidak terdeteksi! Pastikan muka Anda menghadap kamera.</span>
      </div>
    </div>
  </div>
  <script src="<?= base_url() ?>dist/js/ara_window_manager.js"></script>
  <script>
    // IMPORTANT (DO NOT OVERWRITE - see .agents/skills/mobile-uiux/SKILL.md):
    // Jangan tampilkan #cameraFloat sebelum memastikan perangkat webcam benar-benar tersambung.
    // Jika tidak ada webcam tersambung (NotFoundError / tidak ada videoinput), #cameraFloat wajib tetap di-hide.
    (function () {
      var camEl = document.getElementById('cameraFloat');
      var vidEl = document.getElementById('cameraPreview');
      var dotEl = document.getElementById('cameraStatusDot');
      var txtEl = document.getElementById('cameraStatusText');

      window.__araNoWebcamConnected = false;
      window.__araWebcamAvailable = false;

      window.__araHasLiveVideoTrack = function (stream) {
        if (!stream || typeof stream.getVideoTracks !== 'function') return false;
        var tracks = stream.getVideoTracks();
        return Array.isArray(tracks) && tracks.some(function (t) { return t && t.readyState === 'live'; });
      };

      function hideCamEarly() {
        window.__araNoWebcamConnected = true;
        window.__araWebcamAvailable = false;
        if (camEl) {
          camEl.classList.remove('is-visible');
          camEl.classList.add('is-hidden-no-webcam');
          camEl.setAttribute('aria-hidden', 'true');
        }
      }

      window.__araIsNoWebcamError = function (err) {
        if (!err) return false;
        var name = String(err.name || '');
        var msg = String(err.message || '');
        if (
          name === 'NotFoundError' ||
          name === 'DevicesNotFoundError' ||
          name === 'OverconstrainedError' ||
          name === 'ConstraintNotSatisfiedError'
        ) {
          return true;
        }
        return /device not found|requested device not found|no video input|camera not found|object can not be found here/i.test(msg);
      };

      window.__araHasVideoInputHardware = function () {
        if (!navigator.mediaDevices) return Promise.resolve(false);
        if (typeof navigator.mediaDevices.enumerateDevices !== 'function') {
          return Promise.resolve(typeof navigator.mediaDevices.getUserMedia === 'function');
        }
        return navigator.mediaDevices.enumerateDevices().then(function (devices) {
          if (!Array.isArray(devices)) return false;
          return devices.some(function (d) { return d && d.kind === 'videoinput'; });
        }).catch(function () {
          return false;
        });
      };

      if (camEl && document.documentElement && camEl.parentElement !== document.documentElement) {
        document.documentElement.appendChild(camEl);
      }
      if (camEl) {
        camEl.classList.remove('is-visible');
        camEl.setAttribute('aria-hidden', 'true');
        if (typeof window.initAraCameraWindow === 'function') {
          window.initAraCameraWindow(camEl);
        }
      }

      if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
        hideCamEarly();
        return;
      }

      window.__araEarlyCameraPromise = navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'user', width: { ideal: 320 }, height: { ideal: 320 }, frameRate: { ideal: 15, max: 24 } },
        audio: false
      }).catch(function (err) {
        if (
          err &&
          (err.name === 'NotAllowedError' ||
           err.name === 'PermissionDeniedError' ||
           err.name === 'SecurityError' ||
           err.name === 'NotFoundError' ||
           err.name === 'DevicesNotFoundError')
        ) {
          throw err;
        }
        return navigator.mediaDevices.getUserMedia({ video: true, audio: false });
      }).then(function (stream) {
        if (!window.__araHasLiveVideoTrack(stream)) {
          try {
            if (stream && typeof stream.getTracks === 'function') {
              stream.getTracks().forEach(function (t) { t.stop(); });
            }
          } catch (stopErr) {}
          var noTrackErr = new Error('Requested device not found');
          noTrackErr.name = 'NotFoundError';
          throw noTrackErr;
        }
        window.__araNoWebcamConnected = false;
        window.__araWebcamAvailable = true;
        if (camEl) {
          camEl.classList.remove('is-hidden-no-webcam');
          camEl.classList.add('is-visible');
          camEl.setAttribute('aria-hidden', 'false');
          if (typeof camEl.ensureWindowPosition === 'function') {
            camEl.ensureWindowPosition();
          }
        }
        if (vidEl && stream) {
          vidEl.srcObject = stream;
          try { vidEl.play().catch(function () {}); } catch (e) {}
          if (dotEl) dotEl.className = 'camera-status-dot dot-ok';
          if (txtEl) txtEl.textContent = '✓ Kamera aktif';
        }
        return stream;
      }).catch(function (err) {
        return window.__araHasVideoInputHardware().then(function (hasHw) {
          if (window.__araIsNoWebcamError(err) || !hasHw) {
            hideCamEarly();
          }
          throw err;
        });
      });
      // Tangani rejection awal secara senyap agar nantinya di-handle penuh oleh modul proctoring
      window.__araEarlyCameraPromise.catch(function () {});
    })();
  </script>
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->

  <div class="control-box">
    <div class="control-box-inner">
      <div class="control-item item-prev">
        <button type="button" class="btn btn-warning btnBackTop">
          <span class="fa fa-arrow-left"></span>&nbsp;<span class="hidden sm:inline">Sebelumnya</span><span class="sm:hidden">Balik</span>
        </button>
      </div>

      <div class="control-item item-page">
        <?php $pageNum = ceil(sizeof($detail) / $request->questionShownNum); ?>
        <select class="form-control" id="ddlPage" style="width: 100%">
          <?php for($i=0;$i<$pageNum;$i++) { ?>
            <option value="<?php echo ($i+1) ?>">Hal. <?php echo ($i+1) ?></option>
          <?php } ?>
        </select>
      </div>

      <?php if ($request->stopGap == 1) { ?>
        <div class="control-item item-action">
          <button type="button" class="btn btn-info btnProceed">
            <span class="fa fa-play"></span>&nbsp;<span class="hidden sm:inline">Ke Tahap Berikutnya</span><span class="sm:hidden">Lanjut</span>
          </button>
        </div>
      <?php } else { ?>
        <?php if ($request->saveButton == 1) { ?>
          <div class="control-item item-save">
            <button type="button" class="btn btn-success btnCheck">
              <span class="fa fa-floppy-o"></span>&nbsp;<span class="hidden sm:inline">Simpan</span><span class="sm:hidden">Simpan</span>
            </button>
          </div>
        <?php } ?>
        <div class="control-item item-action text-center">
          <button type="button" class="btn btn-primary btnStart">
            <span class="fa fa-send"></span>&nbsp;<span class="hidden sm:inline">Selesai</span><span class="sm:hidden">Selesai</span>
          </button>
        </div>          
      <?php } ?>

      <div class="control-item item-next text-center">
        <button type="button" class="btn btn-warning btnNextTop">
          <span class="hidden sm:inline">Selanjutnya&nbsp;</span><span class="sm:hidden">Lanjut&nbsp;</span><span class="fa fa-arrow-right"></span>
        </button>
      </div>
    </div>
  </div>

  <div class="time-box">
    <span class="fa fa-clock-o"></span> &nbsp; <strong class="timer">00:00:00</strong>
  </div>

  <?php $this->load->view('includes/new_header'); ?>
  <?php require("includes/hidden.php") ?>
  <?php $sidebar_active = 'assessment_room'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <main class="pb-20 min-h-screen transition-all duration-300" :class="sidebarOpen ? 'lg:ml-[260px]' : ''">
    <div class="p-2 sm:p-6 lg:p-8 mx-auto">
      <!-- <div class="assessment-banner">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png" alt="" onerror="this.style.display='none'">
        </div>
        <div class="assessment-banner-content">
          <h2><?php echo $request->examTitle ?></h2>
        </div>
      </div> -->

      <div class="content-wrapper">
        
        <?php if (isset($request)) { ?>        
            <section class="content assessment-main-shell">
                <input type="hidden" id="hid_id" name="hid_id" value="<?php echo $req ?>" />
                <input type="hidden" id="hid_pass" name="hid_pass" value="<?php echo $pass ?>" />
                <input type="hidden" id="hid_grouping" name="hid_grouping" value="<?php echo $request->grouping ?>" />
                <input type="hidden" id="hid_proceed" name="hid_proceed" value="<?php echo $request->proceed ?>" />
                <input type="hidden" id="hid_notif" name="hid_notif" value="<?php echo 0; // $request->showNotif ?>" />
                <input type="hidden" id="hid_pauli" name="hid_pauli" value="<?php echo $request->isPauli ?>" />
                <input type="hidden" id="hid_pauli_col" name="hid_pauli_col" value="<?php echo $request->pauliCol ?>" />
                <input type="hidden" id="hid_max_answer" name="hid_max_answer" value="<?php echo $request->maxAnswer ?>" />
                <input type="hidden" id="hid_timer" name="hid_timer" value="<?php echo ($taken != null) ? $taken->timerDisabled : 0 ?>" />
                    <div class="row">
                      <div class="col-xs-12">
                        
                        <div class="actual-timeline-card">
                          <div class="actual-timeline-header">
                            <div class="actual-timeline-icon">
                              <span class="fa fa-line-chart"></span>
                            </div>
                            <div>
                              <div class="actual-timeline-subtitle">Timeline Assessment</div>
                              <div class="actual-timeline-title">Progress Pengerjaan Assessment</div>
                            </div>
                          </div>

                          <div class="actual-timeline-wrap">
                            <button type="button"
                              class="actual-timeline-arrow left"
                              onclick="document.getElementById('actualTimelineTrack').scrollBy({left:-260,behavior:'smooth'})">
                              <span class="fa fa-chevron-left"></span>
                            </button>

                            <div class="actual-timeline-line"></div>

                            <div class="actual-timeline-track" id="actualTimelineTrack">
                              <?php 
                                $jum = 0;
                                $idx = 0;
                                foreach ($exams as $exam) {
                                  $isComplete = ($exam->jml_user > 0);
                                  $isActive = (!$isComplete && ($jum > 0 || $exam->examID == $req));
                                  $stateClass = $isComplete ? 'complete' : ($isActive ? 'active' : 'locked');
                                  $badgeText = $isComplete ? 'Done' : ($isActive ? 'Open' : 'Locked');
                                  $jum = $exam->jml_user;
                                  $idx++;
                              ?>
                                <div id="exam_<?php echo $exam->examID ?>" class="actual-timeline-item">
                                  <div class="actual-timeline-dot <?php echo $stateClass; ?>">
                                    <?php if ($isComplete) { ?>
                                      <span class="fa fa-check"></span>
                                    <?php } else if ($isActive) { ?>
                                      <span class="fa fa-clock-o"></span>
                                    <?php } else { ?>
                                      <span class="fa fa-lock"></span>
                                    <?php } ?>
                                  </div>

                                  <div class="actual-timeline-label" title="<?php echo $exam->examTitle ?>">
                                    <?php echo $exam->examTitle ?>
                                  </div>

                                  <div class="actual-timeline-badge <?php echo ($stateClass == 'locked') ? 'locked' : 'open'; ?>">
                                    <span class="fa <?php echo ($stateClass == 'locked') ? 'fa-lock' : 'fa-check'; ?>"></span>
                                    <?php echo $badgeText; ?>
                                  </div>
                                </div>
                              <?php } ?>

                              <div class="actual-timeline-item">
                                <div class="actual-timeline-dot locked">
                                  <span class="fa fa-flag-checkered"></span>
                                </div>
                                <div class="actual-timeline-label">Selesai</div>
                                <div class="actual-timeline-badge locked">Finish</div>
                              </div>
                            </div>

                            <button type="button"
                              class="actual-timeline-arrow right"
                              onclick="document.getElementById('actualTimelineTrack').scrollBy({left:260,behavior:'smooth'})">
                              <span class="fa fa-chevron-right"></span>
                            </button>
                          </div>
                        </div>
                        <div id="assessmentGuidePage">
                          <div class="box-header">
                            <h3 class="box-title">
                              <span class="fa fa-exclamation-circle"></span>
                              &nbsp;Panduan Pengerjaan Assessment
                            </h3>
                          </div>

                          <div class="guide-body">
                            <table id="userTable" class="table table-bordered table-hover">
                              <tbody>
                                <?php if ($request->showTime == 1) { ?>
                                  <tr>
                                    <td><strong>Durasi Pengerjaan</strong></td>
                                    <td>
                                      <?php
                                        if ($request->duration <= 0) {
                                          echo "Tidak ada batas waktu.";
                                        } else {
                                          echo $request->duration . " " . $request->durationNm;
                                        }
                                      ?>
                                    </td>
                                  </tr>
                                <?php } ?>

                                <tr>
                                  <td><strong>Panduan Pengerjaan</strong></td>
                                  <td><?php echo $request->description2 ?></td>
                                </tr>
                              </tbody>
                            </table>
                          </div>

                          <div class="guide-countdown-box">
                            <div class="guide-countdown-title">
                              <span>
                                <span class="fa fa-clock-o"></span>
                                Harap baca panduan terlebih dahulu
                              </span>
                              <span id="guideCountdownText"><?php echo $request->countdown != "" ? $request->countdown : 5 ?> detik</span>
                            </div>

                            <div class="guide-countdown-bar">
                              <div id="guideCountdownProgress" class="guide-countdown-progress"></div>
                            </div>
                          </div>

                          <div class="guide-footer">
                            <button type="button" id="btnStartGuide" class="btn btn-primary" disabled>
                              <strong>Saya Mengerti, Lanjut Tes</strong>
                              &nbsp;<span class="fa fa-arrow-right"></span>
                            </button>
                          </div>
                        </div>
                        <?php 
  // Pre-calculate pages, mappings, and question order before rendering navigation and questions
  $shownNum = (!empty($request->questionShownNum) && $request->questionShownNum > 0) ? (int)$request->questionShownNum : sizeof($detail);
  $shownNum = ($shownNum > 0) ? $shownNum : 1;
  $page = ceil(sizeof($detail) / $shownNum);
  $pageDet = array();
  $cateDet = array();
  $takenDet = array();
  $seqDet = array();
  $orderedDetail = array();

  if (sizeof($detail) > 0) 
  {
    for ($s = 0; $s < $page; $s++) 
    {
      $start = ($s * $shownNum);
      $end = ($s + 1) * $shownNum;
      $end = ($end > sizeof($detail)) ? sizeof($detail) : $end;

      for ($d = $start; $d < $end; $d++) 
      {
        if ($request->shuffle == 1)
        {
          do {
            $qIndex = rand(1, sizeof($detail)) - 1;
          } while (in_array($qIndex, $takenDet));
          array_push($takenDet, $qIndex);
        } else {
          $qIndex = $d;
        }

        $det = $detail[$qIndex];
        $pageDet[$det->questionID] = $s + 1;
        if ($request->grouping == 1) {
          $cateDet[$det->categoryID] = $s + 1;
        }
        $seq = array("seq" => $d + 1, "questionID" => $det->questionID);
        array_push($seqDet, $seq);
        $orderedDetail[$d] = $det;
      }
    }
  }
?>
<input type="hidden" id="hid_page" name="hid_page" value="<?php echo $page ?>" />
                        <div id="assessmentQuestionPage">
                          <div class="row assessment-layout nav-closed" id="assessmentLayout">
                            <div class="col-md-12">
                              <div class="nav-toggle-wrap" style="text-align:right;margin-bottom:12px;">
                                <button type="button" id="btnToggleQuestionNav" class="btn btn-toggle-nav">
                                  <span class="fa fa-th-list"></span> &nbsp;Buka Daftar Isi
                                </button>
                              </div>

                              <div class="col-md-4 col-nav" style="padding-right: 0px;margin: 0px;display:none;">
                                <div class="box">
                                  <div class="box-header">
                                    <h3 class="box-title" style="width:100%">
                                      <span class="fa fa-map"></span> &nbsp;Daftar Isi <small>(<red>*</red>klik untuk navigasi ke soal)</small>
                                    </h3>
                                  </div>
                                  <div class="box-body" style="max-height: <?php echo floor( (($request->questionShownNum <= 10) ? 1000 : ceil($request->questionShownNum / 2) ) * 2.5) * 44 ?>px;overflow-y: auto">

                                    <table width="100%">
                                      <tr>
                                        <td align="right">
                                          <span class="fa fa-filter"></span> &nbsp;Filter
                                        </td>
                                        <td width="170px" align="right">
                                          <select id="filterMap" class="form-control" style="width: 140px">
                                            <option value="">- Semua -</option>
                                            <option value="1">Sudah Terisi</option>
                                            <option value="0">Belum Terisi</option>
                                          </select>
                                        </td>
                                      </tr>
                                    </table>
                                     &nbsp;
                                    

                                    <table class="table table-bordered table-striped">
                                      <thead>
                                        <th width="30px">No.</th>
                                        <th>Question</th>
                                        <th width="62px">Filled?</th>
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
                                                  <?php if ($cate->categoryNm == "" || $cate->categoryNm == "-") { ?>
                                                    Question #<?php echo $no ?>
                                                  <?php } else { 
                                                    echo $cate->categoryNm; ?>
                                                    
                                                  <?php } ?>
                                                  </a></td>
                                                <td align="center"><input type="checkbox" data-id="<?php echo $cate->categoryID ?>" class="filled" disabled  /></td>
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

                                          <tr class="row-filled">
                                            <td align="center"><?php echo $no ?></td>
                                            <td><a href="javascript:void(0)" class="pageLink" data-page="<?php echo $pageDet[$det->questionID] ?>" data-id="<?php echo $det->questionID ?>">
                                              <?php if ($det->questionCaption == "" || $det->questionCaption == "-") { ?>
                                                Question #<?php echo $no ?>
                                              <?php } else { 
                                                echo $det->questionCaption;?>
                                                
                                                  <?php } ?>
                                              </a></td>
                                            <td align="center"><input type="checkbox" data-id="<?php echo $det->questionID ?>" class="filled" disabled <?php echo ($det->jml_done > 0) ? "checked" : "" ?> /></td>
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

                              <div class="col-md-8 col-question" style="padding:0;margin:0">
                                <div class="box">
                                  <div class="box-header">
                                    <h3 class="box-title" style="width:100%">
                                      <span class="fa fa-pencil"></span> &nbsp;<?php echo ($request->stopGap == 1) ? 'Baca Instruksi Di Bawah Ini dengan Seksama !' : 'Jawab Pertanyaan Di Bawah Ini !' ?>
                                      <?php // if ($taken == null) { ?>
                                      <div class="pull-right" id="divTime">
                                        <span class="fa fa-clock-o"></span> &nbsp; <strong class="timer">00:00:00</strong>
                                      </div>
                                      <?php // } ?>
                                    </h3>
                                  </div>
                                  <div class="box-body">
                                  <?php // if ($taken == null) { ?>

                                  <?php 
                                    // Calculate Page
                                    $page = ceil(sizeof($detail) / $request->questionShownNum);
                                    $pageDet = array();
                                    $cateDet = array();
                                    $takenDet = array();
                                    $seqDet = array();
                                    $ansDet = array();
                                    $i = 0;
                                    $no = 1;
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
                                              if ($request->grouping == 1) {
                                                $cateDet[$det->categoryID] = $s+1;
                                              }
                                              $seq = array("seq" => $d+1,
                                                           "questionID" => $det->questionID);
                                              array_push($seqDet, $seq);
                                          ?>
                                          <tr>
                                            <?php $request->groupItems = ($request->groupItems == "" || $request->groupItems <= 0) ? 4 : $request->groupItems; ?>


                                            <td class="<?php echo ($det->validate_papi == 1 && $i % $request->groupItems != 0) ? 'v_none' : '' ?> <?php echo trim(strip_tags($det->questionText)) == '-' ? ' pad-top' : '' ?>" width="30px" id="<?php echo ($request->grouping == 1) ? "group_".$det->categoryID : "question_".$det->questionID ?>" align="center" rowspan="<?php 
                                              if ($det->validate_papi == 1)
                                                  echo 1;
                                              else if ($det->questionTypeID == 1 && is_array($det->answers) && $det->isVertical == 1)
                                                  echo 1;
                                              else if ($det->questionTypeID == 6)
                                                  echo 5;
                                              else
                                                  echo 2; 
                                            ?>"><?php echo $no ?>.</td>
                                            <td style="padding-bottom: 0px" class="cell-question-text <?php echo trim(strip_tags($det->questionText)) == '-' ? 'd_none' : '' ?>" colspan="<?php 
                                                if ($det->questionTypeID == 6)
                                                  echo 3;
                                                else if ($det->questionTypeID == 2)
                                                  echo 10;
                                                else if (is_array($det->answers))
                                                  echo ((sizeof($det->answers)-1) * 2 < 4) ? 4 : (sizeof($det->answers)-1) * 2;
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

                                                      // if ($ansidx % $num_ans  == 0) {
                                                      //     if ($ansidx != 0)
                                                      //       echo "<td></td></tr><tr><td style='padding-bottom:6px'></td></tr>";
                                                      //     echo "<tr>";
                                                      // }
                                                          
                                          ?>
                                                    
                                                    <label><input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-value="<?php echo $ans->scoreVal ?>" data-group="<?php echo $det->categoryID ?>" data-validate="<?php echo $det->validate_papi ?>" class="answers" data-input="check" name="quest<?php echo $det->questionID ?>" <?php 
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
                                            <td align="right" class="cell-question-score" colspan="2" <?php echo ($det->questionTypeID == 10) ? "style='padding:0'" : ""?>><div style="width: <?php echo ($det->questionTypeID == 10) ? "0px" : "120px"?>">
                                              <strong class="lbl" data-id="<?php echo $det->questionID ?>"></strong>
                                            </div>
                                            </td>
                                          </tr>

                                          <?php if ($det->questionTypeID == 1 && $det->validate_papi == 0 && $det->isVertical == 1 && is_array($det->answers) && count($det->answers) > 0) { ?>
                                          <tr class="compact-answer-row"><td class="compact-number-space"></td><td colspan="20">
                                              <?php $answerOrder = range(0, count($det->answers) - 1);
                                                  if ($det->shuffleAnswer == 1) shuffle($answerOrder);
                                              ?>
                                              <div class="compact-answer-list">
                                                <?php foreach ($answerOrder as $answerIndex) {
                                                    $ans = $det->answers[$answerIndex];
                                                    $ansDet[] = array('seq' => $answerIndex + 1, 'questionID' => $det->questionID, 'answerID' => $ans->answerID);
                                                    $isChecked = false;
                                                    if (isset($answers[$det->questionID])) {
                                                        foreach ($answers[$det->questionID] as $resp) {
                                                            if ($resp->answers == $ans->answerID) { $isChecked = true; break; }
                                                        }
                                                    }
                                                ?>
                                                <label class="compact-answer cell-ans cell" data-value="<?php echo $ans->answerID ?>" data-id="<?php echo $det->questionID ?>">
                                                  <?php if ($det->countSeq == 1 && $det->jml_right > 1) { ?>
                                                    <input type="number" max="<?php echo count($det->answers) ?>" value="<?php echo $isChecked ? htmlspecialchars($resp->reasons, ENT_QUOTES, 'UTF-8') : '' ?>" data-id="<?php echo $det->questionID ?>" data-count="<?php echo $det->countSeq ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers readonly" data-input="check" name="quest<?php echo $det->questionID ?>" />
                                                  <?php } else { ?>
                                                    <input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-count="<?php echo $det->countSeq ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers" data-input="check" name="quest<?php echo $det->questionID ?>" <?php echo $isChecked ? 'checked' : '' ?> />
                                                  <?php } ?>
                                                  <span><?php echo $ans->answerText ?></span>
                                                </label>
                                                <?php } ?>
                                              </div>
                                          </td></tr>
                                          <?php } ?>

                                          <?php if ($det->questionTypeID == 10) 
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

                                                      $anseq = array("seq" => $j + 1,
                                                                     "questionID" => $det->questionID,
                                                                     "answerID" => $ans->answerID);
                                                      array_push($ansDet, $anseq);

                                                      if ($ansidx % $num_ans  == 0) {
                                                          if ($ansidx != 0)
                                                            echo "<td></td></tr><tr><td style='padding-bottom:3px !important'></td></tr>";
                                                          echo "<tr>";
                                                      }
                                                          
                                                     if ($det->isVertical == 1) 
                                                        echo "<tr><td></td>";
                                          ?>
                                                  <?php if ($j > 0) { ?>
                                                    <td align="center" width="18px" class="cell" data-value="<?php echo $ans->answerID ?>">
                                                      <?php if ($det->countSeq == 1 && $det->jml_right > 1) { ?>
                                                        <input type="number" max="<?php echo sizeof($det->answers) ?>" style="width:50px;color:black" data-id="<?php echo $det->questionID ?>" value="<?php 
                                                            if (isset($answers[$det->questionID]))
                                                            {
                                                              foreach ($answers[$det->questionID] as $resp) {
                                                                  if ($resp->answers == $ans->answerID) {
                                                                    echo $resp->reasons;
                                                                    break;
                                                                  }
                                                              }
                                                            }
                                                        ?>" data-count="<?php echo $det->countSeq ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers readonly" data-input="check" name="quest<?php echo $det->questionID ?>"   />
                                                      <?php } else { ?>
                                                        <input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-count="<?php echo $det->countSeq ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers" data-input="check" name="quest<?php echo $det->questionID ?>" <?php 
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
                                                      <?php } ?>
                                                    </td>
                                                  <?php } ?>
                                                  <?php if (strip_tags($ans->answerText) != "") { ?>
                                                      <td width="<?php echo ($det->isVertical == 1) ? "100%" : (($j == 0 || $j == sizeof($det->answers) - 1) ? "340px" : "24px") ?>" <?php echo ($det->isVertical == 1) ? "colspan='9'" : "" ?> style="padding-left: 0;word-break:break-word" class="cell-ans cell" data-value="<?php echo $ans->answerID ?>" data-id="<?php echo $det->questionID ?>"><?php echo $ans->answerText ?></td>
                                                  <?php } ?>
                                                  <?php if ($j == 0) { ?>
                                                    <td align="center" width="18px" class="cell" data-value="<?php echo $ans->answerID ?>">
                                                      <?php if ($det->countSeq == 1 && $det->jml_right > 1) { ?>
                                                        <input type="number" max="<?php echo sizeof($det->answers) ?>" style="width:50px;color:black" data-id="<?php echo $det->questionID ?>" value="<?php 
                                                            if (isset($answers[$det->questionID]))
                                                            {
                                                              foreach ($answers[$det->questionID] as $resp) {
                                                                  if ($resp->answers == $ans->answerID) {
                                                                    echo $resp->reasons;
                                                                    break;
                                                                  }
                                                              }
                                                            }
                                                        ?>" data-count="<?php echo $det->countSeq ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers readonly" data-input="check" name="quest<?php echo $det->questionID ?>"   />
                                                      <?php } else { ?>
                                                        <input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-count="<?php echo $det->countSeq ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers" data-input="check" name="quest<?php echo $det->questionID ?>" <?php 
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
                                                      <?php } ?>
                                                    </td>
                                                  <?php } ?>
                                                  <?php   
                                                    if ($det->isVertical == 1) 
                                                        echo "</tr>";
                                                    $ansidx++;
                                                  } 
                                                  if ($ansidx % $num_ans  == 0) {
                                                          if ($ansidx != 0)
                                                            echo "<td></td></tr><tr><td style='padding-bottom:6px'></td></tr>";
                                                      }

                                                  ?>
                                          
                                          <?php } 
                                                else if ($det->questionTypeID == 1 && $det->validate_papi == 0 && $det->isVertical != 1) 
                                                { 
                                                  $taken = array();
                                                  $ansidx = 0;
                                                  $num_ans = (is_array($det->answers)) ? sizeof($det->answers) : 0;
                                                  $num_ans = ($num_ans == 0) ? 1 : $num_ans;
                                                  for ($j=0;$j< ((is_array($det->answers)) ? sizeof($det->answers) : 0);$j++) 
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

                                                      if ($det->isVertical != 1 && $ansidx % $num_ans == 0) {
                                                          if ($ansidx != 0)
                                                            echo "<td></td></tr><tr><td style='padding-bottom:6px'></td></tr>";
                                                          echo "<tr>";
                                                      }
                                                          
                                                     if ($det->isVertical == 1) 
                                                        echo "<tr class=\"vertical-answer-row\"><td class=\"answer-indent\"></td>";
                                          ?>
                                              
                                                  <td width="20px" class="cell" data-value="<?php echo $ans->answerID ?>">
                                                    <?php if ($det->countSeq == 1 && $det->jml_right > 1) { ?>
                                                      <input type="number" max="<?php echo sizeof($det->answers) ?>" style="width:50px;color:black" data-id="<?php echo $det->questionID ?>" value="<?php 
                                                          if (isset($answers[$det->questionID]))
                                                          {
                                                            foreach ($answers[$det->questionID] as $resp) {
                                                                if ($resp->answers == $ans->answerID) {
                                                                  echo $resp->reasons;
                                                                  break;
                                                                }
                                                            }
                                                          }
                                                      ?>" data-count="<?php echo $det->countSeq ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers readonly" data-input="check" name="quest<?php echo $det->questionID ?>"   />
                                                    <?php } else { ?>
                                                      <input type="<?php echo ($det->jml_right > 1) ? 'checkbox' : 'radio' ?>" data-count="<?php echo $det->countSeq ?>" data-id="<?php echo $det->questionID ?>" value="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" data-validate="<?php echo $det->validate_papi ?>" data-group="<?php echo $det->categoryID ?>" class="answers" data-input="check" name="quest<?php echo $det->questionID ?>" <?php 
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
                                                    <?php } ?>
                                                  </td>
                                                  <td width="<?php echo ($det->isVertical == 1) ? "100%" : "380px" ?>" <?php echo ($det->isVertical == 1) ? "colspan='9'" : "" ?> style="padding-left: 0;word-break:break-word" class="cell-ans cell" data-value="<?php echo $ans->answerID ?>" data-id="<?php echo $det->questionID ?>"><?php echo $ans->answerText ?></td>
                                          <?php   
                                                    if ($det->isVertical == 1) 
                                                        echo "</tr>";
                                                    $ansidx++;
                                                  } 
                                                  if ($det->isVertical != 1 && $ansidx % $num_ans == 0) {
                                                          if ($ansidx != 0)
                                                            echo "<td></td></tr><tr><td style='padding-bottom:6px'></td></tr>";
                                                      }

                                                  ?>
                                          
                                          <?php } else if ($det->questionTypeID == 2) { ?>
                                          <tr>
                                              <?php 
                                              if (is_array($det->answers) && sizeof($det->answers) > 0) 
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
                                              <td colspan="10">
                                                <input type="<?php echo ($det->isNumeric == 1) ? 'number' : 'text' ?>" <?php if ($det->isNumeric == 1) {
                                                    if ($det->maxVal > 0 && $det->minVal >= 0) {
                                                      echo ' oninput="this.value = Math.min('.$det->maxVal.', Math.max('.intval($det->minVal).', this.value))"';
                                                    }
                                                  } ?> data-id="<?php echo $det->questionID ?>" name="quest<?php echo $det->questionID ?>" data-ans="<?php echo $ans->answerID ?>" data-type="<?php echo $det->questionTypeID ?>" style="width: 100%;" class="answers form-control" data-input="text" placeholder="Input jawaban <?php echo $j+1 ?> disini.." value="<?php 
                                                                  if (isset($answers[$det->questionID]))
                                                                  {
                                                                    foreach ($answers[$det->questionID] as $resp) {
                                                                        if ($resp->answerID == $ans->answerID) {
                                                                          echo $resp->answers;
                                                                          break;
                                                                        }
                                                                    }
                                                                  }
                                                            ?>" /></td>
                                            <?php } 
                                              } else {
                                            ?>
                                              <td colspan="10"><input type="<?php echo ($det->isNumeric == 1) ? 'number' : 'text' ?>" <?php if ($det->isNumeric == 1) {
                                                    if ($det->maxVal > 0 && $det->minVal >= 0) {
                                                      echo ' oninput="this.value = Math.min('.$det->maxVal.', Math.max('.intval($det->minVal).', this.value))"';
                                                    }
                                                  } ?>  data-id="<?php echo $det->questionID ?>" data-ans="" data-type="<?php echo $det->questionTypeID ?>" style="width: 100%;" class="answers form-control" data-input="text" placeholder="Input jawaban disini.." value="<?php 
                                                                if (isset($answers[$det->questionID]))
                                                                  echo $answers[$det->questionID][0]->answers;
                                                            ?>" /></td>
                                            <?php } ?>
                                          </tr>
                                          <tr><td style='padding-bottom:16px'></td></tr>
                                          <?php } else if ($det->questionTypeID == 3) { ?>
                                          <tr>
                                              <td colspan="10"><textarea class="answers form-control" id="answer_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input jawaban disini.." rows="5"><?php 
                                                                if (isset($answers[$det->questionID]))
                                                                  echo $answers[$det->questionID][0]->answers;
                                                            ?></textarea></td>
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
                                                        <select class="answers urutan form-control" id="cbUrutan" name="cbUrutan" data-id="<?php echo $det->questionID ?>" data-answer="<?php echo $ans->answerID ?>" data-input="dropdown" data-type="<?php echo $det->questionTypeID ?>">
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
                                                        <textarea class="reasons form-control" id="reason_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input alasan disini.." rows="4"><?php 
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
                                                        <select class="answers urutan form-control" id="cbUrutan" name="cbUrutan" data-id="<?php echo $det->questionID ?>" data-answer="<?php echo $ans->answerID ?>" data-input="dropdown" data-type="<?php echo $det->questionTypeID ?>">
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
                                                        <textarea class="reasons form-control" id="reason_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input alasan disini.." rows="4"><?php 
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

                                          <?php } else if ($det->questionTypeID == 5) { ?>
                                          <tr>
                                              <td><strong>Upload File : </strong> &nbsp;&nbsp;&nbsp;&nbsp;
                                                <?php if (isset($answers[$det->questionID]) && $answers[$det->questionID][0]->answers != "") { ?>
                                                  <a target="_blank" href="<?php echo base_url() ?>uploads/answer/<?php 
                                                        if (isset($answers[$det->questionID]))
                                                          echo $answers[$det->questionID][0]->answers;
                                                    ?>"><span class="fa fa-download"></span> &nbsp;Download Berkas..</a>
                                                <?php } ?><br/>
                                                <input type="file" class="answers files form-control" id="answer_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="file" />
                                                <div class="clear"></div>
                                                <span class="red"><span class="fa fa-exclamation-circle"></span> &nbsp;Ukuran maksimal file adalah 6 MB</span>
                                                <div id="file_<?php echo $det->questionID ?>" class="d_none"></div>

                                                <input type="hidden" id="hid_temp_<?php echo $det->questionID ?>" value="<?php echo (isset($answers[$det->questionID]) && $answers[$det->questionID][0]->answers != "") ? $answers[$det->questionID][0]->answers : '' ?>" />
                                                <input type="hidden" id="hid_temp2_<?php echo $det->questionID ?>" value="<?php echo (isset($answers[$det->questionID]) && $answers[$det->questionID][0]->reasons != "") ? $answers[$det->questionID][0]->reasons : '' ?>" />
                                              </td>
                                          </tr>
                                          <?php } else if ($det->questionTypeID == 6) { ?>
                                          <tr>
                                              <td width="100px">Nama</td>
                                              <td><input type="text" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="nama form-control" data-input="text" value="<?php 
                                                  if (isset($answers[$det->questionID]))
                                                    echo $answers[$det->questionID][0]->nama;
                                              ?>" /></td>
                                          </tr>
                                           <tr>
                                              <td>Tanggal</td>
                                              <td><input type="text" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="tanggal form-control" data-input="text" value="<?php 
                                                  if (isset($answers[$det->questionID]))
                                                    echo $answers[$det->questionID][0]->tanggal;
                                              ?>" /></td>
                                          </tr>
                                           <tr>
                                              <td>Respon Dokumen</td>
                                              <td><input type="text" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" class="respon form-control" data-input="text" value="<?php 
                                                  if (isset($answers[$det->questionID]))
                                                    echo $answers[$det->questionID][0]->respon;
                                              ?>" /></td>
                                          </tr>
                                          <tr>
                                              <td colspan="2"><textarea class="answers form-control" id="answer_<?php echo $det->questionID ?>" data-id="<?php echo $det->questionID ?>" data-type="<?php echo $det->questionTypeID ?>" data-input="text" placeholder="Input jawaban disini.." rows="8"><?php 
                                                  if (isset($answers[$det->questionID]))
                                                    echo $answers[$det->questionID][0]->answers;
                                              ?></textarea></td>
                                          </tr>
                                          <?php } else if ($det->questionTypeID == 8) { ?>
                                          <tr>
                                            <td colspan="2">
                                              <div class="pull-right" style="font-size:14pt">
                                                <span class="fa fa-clock-o"></span> &nbsp;<b><span id="spTimer">00:00:00</span></b>
                                              </div>
                                              <div class="clear"></div>
                                              <div style="overflow:auto;width:800px;margin-top:12px">
                                                  <div style="width:1740px">
                                                  <?php for ($head=0;$head<35;$head++) { 
                                                          $total = 0;
                                                    ?>
                                                    <div class="pull-left pauli-col" id="pauli_col_<?php echo $head ?>" data-idx="<?php echo $head ?>" style="width:auto;min-height:300px">
                                                      <?php for($sub=0; $sub<30; $sub++) { ?>
                                                      <?php 
                                                        $ans = rand(1,9);
                                                        $total += $ans;
                                                       ?>
                                                        <button type="button" class="btn btn-default btn-pauli" data-ans="<?php echo $ans ?>" data-col="<?php echo $head ?>" data-row="<?php echo 30 - $sub ?>">
                                                          <strong><?php echo $ans ?></strong>
                                                        </button><br/>
                                                      <?php } ?>
                                                    </div>
                                                  <?php } ?>
                                                </div>
                                              </div>
                                            </td>
                                          </tr>
                                          <?php } else if ($det->questionTypeID == 9) { ?>
                                          <tr>
                                            <td colspan="2">
                                              <div class="pull-right" style="font-size:14pt">
                                                <span class="fa fa-clock-o"></span> &nbsp;<b><span id="spTimer">00:00:00</span></b>
                                              </div>
                                              <div class="clear"></div>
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
                                                            <input type="text" maxlength="1" data-id="<?php echo $det->questionID ?>" value="<?php echo $pauliObj->answer[$tabindex-1] ?>" id="text-pauli-<?php echo $tabindex ?>" <?php echo ($pauliObj->answer[$tabindex-1] != '') ? 'disabled' : '' ?> tabindex="<?php echo $tabindex ?>" class="text-pauli num" data-ans="<?php echo $total ?>" data-col="<?php echo $head ?>" data-row="<?php echo $sub ?>" style="width:22px;text-align:center;top:-16px;position:relative" />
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

                                                  <?php } else { ?>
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
                                                          $ans = rand(1,9);
                                                          $total = ($total + $ans) % 10;
                                                         ?>
                                                          <button type="button" class="btn btn-default btn-pauli" data-index="<?php echo $btnindex ?>" data-ans="<?php echo $total ?>" data-col="<?php echo $head ?>" data-row="<?php echo $sub ?>">
                                                            <strong><?php echo $ans ?></strong>
                                                          </button>
                                                          <?php if ($sub > 0) { ?>
                                                            <input type="text" maxlength="1" id="text-pauli-<?php echo $tabindex ?>" tabindex="<?php echo $tabindex ?>" class="text-pauli num" data-ans="<?php echo $total ?>" data-col="<?php echo $head ?>" data-row="<?php echo $sub ?>" style="width:22px;text-align:center;top:-16px;position:relative" />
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
                                            $request->groupItems = ($request->groupItems == "") ? 4 : $request->groupItems;
                                            if (($det->validate_papi == 1 && $i % $request->groupItems == 0) || $det->validate_papi == 0) {
                                              $no++;
                                            }

                                            if (($det->validate_papi == 1 && $i % $request->groupItems == $request->groupItems - 1) || $det->validate_papi == 0) {
                                              echo "<tr><td style='padding-bottom:3px !important'></td></tr>";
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
                                  <?php // } else { ?>
                                   <!--  <table class="table table-hover">
                                      <tr>
                                        <td colspan="11" align="center"><span class="fa fa-exclamation-circle"></span> &nbsp;Asessment telah selesai di-submit oleh anda !</td>
                                      </tr>
                                  </table> -->
                                  <?php // } ?>
                                </div>
                                <div class="box-footer">
                                  <div class="footer-left">
                                    <a href="#" id="btnBack" class="btnBack">
                                      <button type="button" class="btn btn-default pull-left"><span class="fa fa-arrow-left"></span> &nbsp;<strong>Kembali</strong></button>
                                    </a>
                                  </div>

                                  <div class="footer-right">
                                  <?php if ($page > 1) : ?>
                                    <a href="#" id="btnNext" class="btnNext">
                                      <button type="button" class="btn btn-default pull-right"><strong>Selanjutnya</strong> &nbsp;<span class="fa fa-arrow-right"></span></button>
                                    </a>
                                  <?php endif; ?>
                                  
                                  <?php if ($request->stopGap == 1) { ?>
                                    <button type="button" id="btnProceed" class="btn btnProceed btn-default pull-right"><strong>Ke Tahap Berikutnya</strong> &nbsp;<span class="fa fa-play"></span></button>
                                  <?php } else { ?>
                                    <?php if ($request->saveButton == 1) { ?>
                                      <button type="button" id="btnCheck" class="btn btnCheck btn-default pull-right"><span class="fa fa-floppy-o"></span> &nbsp;<strong>Simpan</strong></button>
                                    <?php } ?>
                                    <button type="button" id="btnStart" class="btn btn-finish btnStart btn-default pull-right"><strong>Selesai Mengerjakan</strong> &nbsp;<span class="fa fa-arrow-right"></span></button>

                                    
                                  <?php } ?>
                                </div>
                                </div>
                                </div>
                              </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
            </section>
        <?php } ?>
      </div>
      <div class="d_none" id="div_seq_question" name="div_seq_question"><?php echo json_encode($seqDet) ?></div>
      <div class="d_none" id="div_seq_answer" name="div_seq_answer"><?php echo json_encode($ansDet) ?></div>
      <div class="d_none" id="div_groups" name="div_groups"><?php echo strip_tags(json_encode($category)) ?></div>
      </div>
    </div>
  </main>

  <?php include "includes/footer3.php"; ?>
  <div class="bootstrap-stuff">
    
    <?php include "includes/popup_notif.php"; ?>
    <?php include "includes/class/popup_ban.php"; ?>
    <?php include "includes/class/popup_block.php"; ?>
    <?php include "includes/class/popup_refresh.php"; ?>
    <?php include "includes/class/popup_preparing.php"; ?>
    <?php include "includes/class/popup_iframe.php"; ?>
    <?php include "includes/exam/add_category_dialog.php"; ?>
    <?php include "includes/exam/add_exam_dialog.php"; ?>
    <?php include "includes/exam/add_answer_dialog.php"; ?>
    <?php include "includes/exam/open_dialog.php"; ?>

    <div class="modal fade confirm-submit-modal" id="modalConfirmSubmit" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-body">
            <div class="confirm-icon">
              <span class="fa fa-paper-plane"></span>
            </div>

            <h3>Yakin ingin menyelesaikan assessment?</h3>

            <p>
              Setelah assessment diselesaikan, jawaban akan dikirim dan kemungkinan tidak dapat diubah kembali.
            </p>

            <div class="confirm-actions">
              <button type="button" class="btn btn-no" data-dismiss="modal">
                Belum, saya mengecek ulang
              </button>

              <button type="button" class="btn btn-yes" id="btnConfirmSubmitYes">
                Ya, Lanjutkan
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Big Face Warning Popup Modal -->
    <div class="modal fade face-alert-modal" id="modalFaceAlert" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content face-alert-content">
          <div class="modal-body text-center" style="padding: 34px 30px;">
            <div id="faceAlertIconWrap" class="face-alert-icon-wrap icon-danger">
              <span id="faceAlertIcon" class="fa fa-user-times"></span>
            </div>

            <h3 id="faceAlertTitle" class="face-alert-title">Peringatan: Wajah Tidak Terdeteksi!</h3>
            <p id="faceAlertMessage" class="face-alert-desc">
              Sistem pengawasan mendeteksi bahwa wajah Anda tidak terlihat di depan kamera. Harap posisikan wajah Anda tegak menghadap ke kamera untuk melanjutkan assessment.
            </p>

            <div class="face-alert-cam-preview">
              <div class="face-alert-live-tag">
                <span id="faceAlertLiveDot" class="live-dot"></span> LIVE SCANNER
              </div>
              <div id="faceAlertCamStatus" class="face-alert-cam-status status-searching">
                <span class="fa fa-search fa-spin"></span>&nbsp; Mencari wajah Anda...
              </div>
            </div>

            <div class="face-alert-actions" style="display:flex;flex-direction:column;gap:8px;">
              <button type="button" class="btn btn-face-dismiss" id="btnDismissFaceAlert">
                <span class="fa fa-check"></span> &nbsp; Saya Sudah di Depan Kamera
              </button>
              <button type="button" class="btn" id="btnReloadAssessmentCamera" style="display:none;width:100%;min-height:42px;border-radius:12px!important;background:linear-gradient(90deg,#FCFCFC 0%,#E0E0E0 100%)!important;color:#3f3f46!important;border:1px solid #cbd5e1!important;font-size:12px!important;font-weight:800!important;">
                <span class="fa fa-refresh"></span> &nbsp; Muat Ulang Halaman (Munculkan Popup Browser)
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Participant Violation History Modal -->
    <div class="modal fade" id="modalMyViolations" tabindex="-1" role="dialog" style="z-index:99998;">
      <div class="modal-dialog" role="document" style="max-width:600px;margin:50px auto;">
        <div class="modal-content" style="border:0;border-radius:20px;overflow:hidden;box-shadow:0 25px 60px rgba(15,23,42,.35);">
          <div class="modal-header" style="background:linear-gradient(90deg,#53D0FF 0%,#01A7E6 100%);color:#fff;padding:16px 22px;border:0;display:flex;align-items:center;justify-content:space-between;">
            <h4 class="modal-title" style="margin:0;font-size:16px;font-weight:800;color:#fff;">
              <span class="fa fa-exclamation-triangle"></span> &nbsp;Riwayat Log Pelanggaran Saya
            </h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;opacity:1;text-shadow:none;font-size:22px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding:20px 22px;max-height:65vh;overflow-y:auto;background:#f8fafc;">
            <div id="myViolationsSummary" style="display:flex;align-items:center;justify-content:space-between;background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:12px 16px;margin-bottom:14px;">
              <span style="font-size:12px;font-weight:700;color:#475569;">Total Pelanggaran Terdeteksi:</span>
              <span id="myViolationsTotalBadge" style="background:#fee2e2;color:#dc2626;font-size:13px;font-weight:800;padding:4px 12px;border-radius:999px;">0 Pelanggaran</span>
            </div>
            <div id="myViolationsList" style="display:flex;flex-direction:column;gap:10px;">
              <div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px;">Memuat riwayat pelanggaran...</div>
            </div>
          </div>
          <div class="modal-footer" style="background:#fff;border-top:1px solid #e2e8f0;padding:12px 22px;display:flex;justify-content:space-between;align-items:center;">
            <a href="<?php echo base_url(); ?>Violation" target="_blank" style="font-size:12px;font-weight:700;color:#0284c7;text-decoration:none;">
              <span class="fa fa-external-link"></span> &nbsp;Buka Halaman Log Pelanggaran
            </a>
            <button type="button" class="btn btn-default" data-dismiss="modal" style="background:linear-gradient(90deg,#FCFCFC 0%,#E0E0E0 100%);color:#52525b;font-weight:700;border-radius:12px;padding:8px 18px;border:1px solid #d4d4d8;">
              Tutup
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var lastViolationSentAt = {};
      var COOLDOWN_MS = 10000;

      window.captureCameraSnapshot = function () {
        try {
          if (window.__araNoWebcamConnected) {
            return null;
          }
          var vid = document.getElementById('cameraPreview');
          if (!vid || !vid.srcObject || vid.readyState < 2 || !vid.videoWidth || !vid.videoHeight) {
            return null;
          }
          var maxW = 640;
          var scale = Math.min(1, maxW / vid.videoWidth);
          var snapCanvas = document.createElement('canvas');
          snapCanvas.width = Math.round(vid.videoWidth * scale);
          snapCanvas.height = Math.round(vid.videoHeight * scale);
          var ctx = snapCanvas.getContext('2d');
          if (!ctx) return null;
          ctx.drawImage(vid, 0, 0, snapCanvas.width, snapCanvas.height);
          return snapCanvas.toDataURL('image/jpeg', 0.70);
        } catch (e) {
          console.warn('Gagal capture camera snapshot:', e);
          return null;
        }
      };

      window.recordAraViolation = function (type, label, description, source, extraCooldownMs, snapshotImage) {
        try {
          var vType = type || 'unknown';
          var now = Date.now();
          var cd = typeof extraCooldownMs === 'number' ? extraCooldownMs : COOLDOWN_MS;
          if (lastViolationSentAt[vType] && (now - lastViolationSentAt[vType]) < cd) {
            return;
          }
          lastViolationSentAt[vType] = now;

          var userID = document.getElementById('hid_user_id') ? document.getElementById('hid_user_id').value : '';
          var examID = (document.getElementById('hid_exam_id') && document.getElementById('hid_exam_id').value)
            ? document.getElementById('hid_exam_id').value
            : (document.getElementById('hid_id') ? document.getElementById('hid_id').value : '');
          var classID = document.getElementById('hid_class_id') ? document.getElementById('hid_class_id').value : '';
          var responseID = document.getElementById('hid_response') ? document.getElementById('hid_response').value : '';

          var snapshot = (typeof snapshotImage !== 'undefined' && snapshotImage !== null)
            ? snapshotImage
            : (typeof window.captureCameraSnapshot === 'function' ? window.captureCameraSnapshot() : null);

          var payload = {
            userID: userID,
            examID: examID,
            classID: classID,
            responseID: responseID,
            violation_type: vType,
            violation_label: label || '',
            description: description || '',
            snapshot_image: snapshot,
            source: source || (window.flutter_inappwebview ? 'ara_desktop' : 'web'),
            platform: navigator.userAgent || ''
          };

          var endpoint = (typeof base_url !== 'undefined' ? base_url : '<?php echo base_url(); ?>') + 'Violation/record';

          fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
            keepalive: true,
            credentials: 'same-origin'
          })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (res && typeof res.total_count !== 'undefined') {
              var badgeEl = document.getElementById('violationCountNum');
              if (badgeEl) badgeEl.textContent = res.total_count;
            }
          })
          .catch(function (err) {
            console.warn('Failed to log violation:', err);
          });
        } catch (e) {
          console.warn('Error in recordAraViolation:', e);
        }
      };

      window.openMyViolationModal = function () {
        if (typeof $ === 'undefined') return;
        $('#modalMyViolations').modal('show');
        var listEl = document.getElementById('myViolationsList');
        var totalBadge = document.getElementById('myViolationsTotalBadge');
        if (listEl) {
          listEl.innerHTML = '<div style="text-align:center;padding:24px;color:#64748b;font-size:13px;"><i class="fa fa-spinner fa-spin"></i> Memuat data log pelanggaran...</div>';
        }
        var examID = (document.getElementById('hid_exam_id') && document.getElementById('hid_exam_id').value)
          ? document.getElementById('hid_exam_id').value
          : '';
        var url = (typeof base_url !== 'undefined' ? base_url : '<?php echo base_url(); ?>') + 'Violation/user_json?examID=' + encodeURIComponent(examID);

        fetch(url, { credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            var items = (res && res.data) ? res.data : [];
            if (totalBadge) totalBadge.textContent = items.length + ' Pelanggaran';
            var badgeEl = document.getElementById('violationCountNum');
            if (badgeEl) badgeEl.textContent = items.length;

            if (!listEl) return;
            if (items.length === 0) {
              listEl.innerHTML = '<div style="text-align:center;padding:28px 16px;background:#fff;border-radius:14px;border:1px dashed #cbd5e1;color:#16a34a;font-weight:700;font-size:13px;"><i class="fa fa-check-circle"></i> Belum ada pelanggaran tercatat pada sesi ujian ini.</div>';
              return;
            }

            var html = '';
            for (var i = 0; i < items.length; i++) {
              var it = items[i];
              var isCam = it.violation_type && (it.violation_type.indexOf('face') !== -1 || it.violation_type.indexOf('camera') !== -1);
              var isApp = it.source === 'ara_desktop' || it.source === 'ara_mobile' || (it.violation_type && it.violation_type.indexOf('app') !== -1);
              var badgeBg = isCam ? '#fee2e2' : (isApp ? '#fef3c7' : '#e0f2fe');
              var badgeColor = isCam ? '#dc2626' : (isApp ? '#d97706' : '#0284c7');
              var srcLabel = it.source === 'ara_desktop' ? 'ARA Desktop' : (it.source === 'ara_mobile' ? 'ARA Mobile' : 'Browser Web');

              html += '<div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:12px 14px;">' +
                '<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;flex-wrap:wrap;">' +
                  '<span style="background:' + badgeBg + ';color:' + badgeColor + ';font-size:11px;font-weight:800;padding:3px 10px;border-radius:999px;">' +
                    (it.violation_label || it.violation_type) +
                  '</span>' +
                  '<span style="font-size:11px;font-weight:700;color:#64748b;">' + (it.created_at || '') + ' &bull; ' + srcLabel + '</span>' +
                '</div>' +
                '<div style="font-size:12px;color:#334155;line-height:1.45;">' + (it.description || '-') + '</div>' +
                (it.snapshot_image ? '<div style="margin-top:8px;"><a href="' + ((typeof base_url !== 'undefined' ? base_url : '<?php echo base_url(); ?>') + it.snapshot_image) + '" target="_blank" rel="noopener"><img src="' + ((typeof base_url !== 'undefined' ? base_url : '<?php echo base_url(); ?>') + it.snapshot_image) + '" style="max-height:75px;border-radius:8px;border:1px solid #e2e8f0;object-fit:cover;" alt="Bukti Foto" /></a></div>' : '') +
                (it.examTitle ? '<div style="font-size:11px;color:#94a3b8;margin-top:4px;font-weight:600;">Ujian: ' + it.examTitle + '</div>' : '') +
              '</div>';
            }
            listEl.innerHTML = html;
          })
          .catch(function () {
            if (listEl) {
              listEl.innerHTML = '<div style="text-align:center;padding:20px;color:#ef4444;font-size:12px;">Gagal memuat riwayat pelanggaran.</div>';
            }
          });
      };

      // Detect tab switching / browser minimize when running in regular web browser
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
          // If inside ARA Desktop/Mobile InAppWebView, KioskSecurityService logs native app_exit/unauthorized_app directly
          if (!window.flutter_inappwebview) {
            window.recordAraViolation(
              'tab_switch',
              'Pindah Tab / Minimize Browser',
              'Peserta terdeteksi berpindah tab browser atau meminimalkan jendela saat mengerjakan ujian.',
              'web'
            );
          }
        }
      });
    })();
  </script>

  <script type="text/javascript" src="<?php echo base_url(); ?>dist/js/take.js?t=<?php echo time() ?>"></script>

<script>
  var stopGap = <?php echo (int)$request->stopGap; ?>;

  $(document).ready(function () {
    var guideTotalSeconds = <?php echo (int)($request->countdown != "" ? $request->countdown : 5); ?>;
    guideTotalSeconds = Math.max(0, parseInt(guideTotalSeconds, 10) || 0);

    var guideTimer = null;
    var guideStorageKey =
      "assessment_guide_state_" +
      "<?php echo (int)$this->session->userdata('userID'); ?>_" +
      "<?php echo (int)$req; ?>";

    function getGuideState() {
      try {
        var raw = localStorage.getItem(guideStorageKey);
        if (!raw) return {};

        var state = JSON.parse(raw);
        return state && typeof state === "object" ? state : {};
      } catch (e) {
        return {};
      }
    }

    function saveGuideState(state) {
      try {
        localStorage.setItem(guideStorageKey, JSON.stringify(state));
      } catch (e) {
        // Bila localStorage tidak tersedia, countdown tetap berjalan pada halaman ini.
      }
    }

    function markGuideFinished() {
      var state = getGuideState();
      state.finished = true;
      state.finishedAt = Date.now();
      state.remainingSeconds = 0;
      state.totalSeconds = guideTotalSeconds;
      saveGuideState(state);
    }

    function showQuestionPage() {
      clearInterval(guideTimer);
      $("#assessmentGuidePage").hide();
      $("#assessmentQuestionPage").fadeIn(200, function () {
        if (typeof window.checkExamScreenshotTriggers === "function") {
          window.checkExamScreenshotTriggers();
        }
      });
    }

    function showGuidePage() {
      $("#assessmentQuestionPage").hide();
      $("#assessmentGuidePage").show();
    }

    function setGuideReady() {
      clearInterval(guideTimer);

      $("#guideCountdownText").text("Siap dimulai");
      $("#guideCountdownProgress").css("width", "100%");
      $("#btnStartGuide")
        .prop("disabled", false)
        .html('<strong>Saya Mengerti, Lanjut Tes</strong> &nbsp;<span class="fa fa-arrow-right"></span>');

      var state = getGuideState();
      state.remainingSeconds = 0;
      state.totalSeconds = guideTotalSeconds;
      state.countdownCompleted = true;
      saveGuideState(state);
    }

    function renderGuideCountdown(remainingMilliseconds) {
      var remainingSeconds = Math.max(0, Math.ceil(remainingMilliseconds / 1000));
      var elapsedMilliseconds = Math.max(0, (guideTotalSeconds * 1000) - remainingMilliseconds);
      var percent = guideTotalSeconds > 0
        ? Math.min(100, (elapsedMilliseconds / (guideTotalSeconds * 1000)) * 100)
        : 100;

      $("#guideCountdownText").text(remainingSeconds + " detik");
      $("#guideCountdownProgress").css("width", percent + "%");
      $("#btnStartGuide")
        .prop("disabled", true)
        .html(
          '<strong>Mohon Tunggu ' + remainingSeconds +
          ' Detik</strong> &nbsp;<span class="fa fa-clock-o"></span>'
        );

      var state = getGuideState();
      state.remainingSeconds = remainingSeconds;
      state.totalSeconds = guideTotalSeconds;
      saveGuideState(state);
    }

    function startGuideCountdown() {
      clearInterval(guideTimer);

      var now = Date.now();
      var state = getGuideState();

      /*
       * Timestamp akhir disimpan. Jadi saat halaman di-refresh,
       * countdown dihitung dari waktu nyata dan tidak kembali ke awal.
       */
      if (
        !state.endAt ||
        !state.startedAt ||
        parseInt(state.totalSeconds, 10) !== guideTotalSeconds ||
        Number(state.endAt) < Number(state.startedAt)
      ) {
        state = {
          finished: false,
          countdownCompleted: false,
          startedAt: now,
          endAt: now + (guideTotalSeconds * 1000),
          totalSeconds: guideTotalSeconds,
          remainingSeconds: guideTotalSeconds
        };
        saveGuideState(state);
      }

      function tickGuideCountdown() {
        var currentState = getGuideState();

        if (currentState.finished === true) {
          showQuestionPage();
          return;
        }

        var remainingMilliseconds = Number(currentState.endAt) - Date.now();

        if (remainingMilliseconds <= 0 || guideTotalSeconds <= 0) {
          setGuideReady();
          return;
        }

        renderGuideCountdown(remainingMilliseconds);
      }

      tickGuideCountdown();
      guideTimer = setInterval(tickGuideCountdown, 250);
    }

    if ($("#hid_pass").val() == "1") {
      markGuideFinished();
      showQuestionPage();

      // Simpan jawaban yang mungkin sebelumnya sudah pernah terisi.
      if (typeof autosave_without_loading === "function") {
        autosave_without_loading();
      }
    } else {
      showGuidePage();

      if ($("#hid_recording").val() == "1") {
        startScreenRecordingLite();
      }

      var initialGuideState = getGuideState();

      if (stopGap === 1) {
        showQuestionPage();
      } else if (initialGuideState.finished === true) {
        showQuestionPage();
      } else {
        startGuideCountdown();
      }      
    }

    $(document).on("click", "#btnStartGuide", function () {
      if ($(this).prop("disabled")) return;

      markGuideFinished();
      showQuestionPage();

      // Simpan jawaban yang mungkin sebelumnya sudah pernah terisi.
      if (typeof autosave_without_loading === "function") {
        autosave_without_loading();
      }
    });

    $("#btnToggleQuestionNav").click(function () {
      $("#assessmentLayout").toggleClass("nav-closed");

      if ($("#assessmentLayout").hasClass("nav-closed")) {
        $(".col-nav").hide();
        $(this).html('<span class="fa fa-eye"></span> Tampilkan Daftar Isi');
      } else {
        $(".col-nav").show();
        $(this).html('<span class="fa fa-eye-slash"></span> Sembunyikan Daftar Isi');
      }
    });
  });

  $(function () {
    const track = document.getElementById('actualTimelineTrack');
    if (!track) return;

    const item = track.querySelector('.actual-timeline-dot.active')?.closest('.actual-timeline-item');
    if (!item) return;

    track.style.scrollBehavior = 'auto';

    track.scrollLeft =
        item.offsetLeft -
        (track.clientWidth / 2) +
        (item.clientWidth / 2);
});
</script>
<script type="module">
  /*
   * ============================================================
   * MEDIAPIPE FACE DETECTION FOR ASSESSMENT MONITORING
   * Based on MediaPipe Tasks Vision 0.10.35
   * ============================================================
   */
  import {
    FaceDetector,
    FilesetResolver
  } from "<?= base_url() ?>models/mediapipe/vision_bundle.mjs";

  (function () {
    var cameraStream = null;
    var cameraEl = document.getElementById('cameraFloat');
    // Mount #cameraFloat langsung ke document.documentElement (<html>) agar tidak terpengaruh oleh document.body.style.zoom (misal 80%)
    if (cameraEl && document.documentElement && cameraEl.parentElement !== document.documentElement) {
      document.documentElement.appendChild(cameraEl);
    }
    var preview = document.getElementById('cameraPreview');
    var canvas = document.getElementById('cameraFaceCanvas');
    var statusText = document.getElementById('cameraStatusText');
    var statusDot = document.getElementById('cameraStatusDot');
    var faceWarning = document.getElementById('cameraFaceWarning');
    var faceWarningText = document.getElementById('cameraFaceWarningText');
    var openBtn = document.getElementById('cameraOpen');
    var header = document.getElementById('cameraFloatHeader');

    var faceDetector = null;
    var lastVideoTime = -1;
    var faceMissingSince = null;
    var animFrameId = null;
    var isStarting = false;
    var alertModalOpen = false;
    var autoHideTimeout = null;

    var FACE_MISSING_DELAY = 500; // ms before warning triggers
    var MIN_DETECTION_CONFIDENCE = 0.5;

    var modalEl = typeof $ !== 'undefined' ? $('#modalFaceAlert') : null;
    var modalIconWrap = document.getElementById('faceAlertIconWrap');
    var modalIcon = document.getElementById('faceAlertIcon');
    var modalTitle = document.getElementById('faceAlertTitle');
    var modalDesc = document.getElementById('faceAlertMessage');
    var modalCamStatus = document.getElementById('faceAlertCamStatus');
    var modalLiveDot = document.getElementById('faceAlertLiveDot');

    function updateStatus(state, message) {
      if (statusText) statusText.textContent = message;
      if (statusDot) {
        statusDot.className = 'camera-status-dot ' + (state || '');
      }
    }

    function showBigAlert(type, title, desc, camStatus) {
      if (autoHideTimeout) {
        clearTimeout(autoHideTimeout);
        autoHideTimeout = null;
      }

      if (modalIconWrap) {
        modalIconWrap.className = 'face-alert-icon-wrap ' + (type === 'warning' ? 'icon-warning' : (type === 'success' ? 'icon-success' : 'icon-danger'));
      }
      if (modalIcon) {
        modalIcon.className = 'fa ' + (type === 'warning' ? 'fa-users' : (type === 'success' ? 'fa-check-circle' : 'fa-user-times'));
      }
      if (modalTitle) modalTitle.textContent = title;
      if (modalDesc) modalDesc.textContent = desc;
      if (modalCamStatus) {
        modalCamStatus.className = 'face-alert-cam-status ' + (type === 'warning' ? 'status-multi' : (type === 'success' ? 'status-ok' : 'status-searching'));
        modalCamStatus.innerHTML = camStatus;
      }
      if (modalLiveDot) {
        modalLiveDot.className = 'live-dot ' + (type === 'success' ? 'dot-green' : '');
      }

      if (!alertModalOpen && modalEl && modalEl.length) {
        alertModalOpen = true;
        modalEl.modal({ backdrop: 'static', keyboard: false, show: true });
      }
    }

    function hideBigAlert() {
      if (alertModalOpen && modalEl && modalEl.length) {
        alertModalOpen = false;
        modalEl.modal('hide');
      }
    }

    var cameraPermAttempts = 0;
    var btnDismissEl = document.getElementById('btnDismissFaceAlert');
    var btnReloadCamEl = document.getElementById('btnReloadAssessmentCamera');

    if (btnReloadCamEl) {
      btnReloadCamEl.addEventListener('click', function () {
        window.location.reload();
      });
    }

    if (typeof $ !== 'undefined') {
      $('#btnDismissFaceAlert').on('click', function () {
        // Jika kamera belum aktif (belum di-approve), jangan tutup begitu saja: paksa minta izin kamera lagi!
        if (!cameraStream) {
          startCamera(true);
          return;
        }
        hideBigAlert();
      });

      if (modalEl && modalEl.length) {
        modalEl.on('hidden.bs.modal', function () {
          alertModalOpen = false;
        });
      }
    }

    var noWebcamConnected = !!window.__araNoWebcamConnected;
    var hardwareBusyRetries = 0;
    var MAX_HARDWARE_BUSY_RETRIES = 3;

    function isNoWebcamError(err) {
      if (typeof window.__araIsNoWebcamError === 'function') {
        return window.__araIsNoWebcamError(err);
      }
      if (!err) return false;
      var name = String(err.name || '');
      var msg = String(err.message || '');
      return (
        name === 'NotFoundError' ||
        name === 'DevicesNotFoundError' ||
        name === 'OverconstrainedError' ||
        name === 'ConstraintNotSatisfiedError' ||
        /device not found|requested device not found|no video input|camera not found/i.test(msg)
      );
    }

    function hasVideoInputHardware() {
      if (typeof window.__araHasVideoInputHardware === 'function') {
        return window.__araHasVideoInputHardware();
      }
      if (!navigator.mediaDevices || typeof navigator.mediaDevices.enumerateDevices !== 'function') {
        return Promise.resolve(false);
      }
      return navigator.mediaDevices.enumerateDevices().then(function (devices) {
        return Array.isArray(devices) && devices.some(function (d) { return d && d.kind === 'videoinput'; });
      }).catch(function () {
        return false;
      });
    }

    function showCamera() {
      noWebcamConnected = false;
      window.__araNoWebcamConnected = false;
      if (cameraEl) {
        cameraEl.classList.remove('is-hidden-no-webcam');
        cameraEl.classList.add('is-visible');
        cameraEl.setAttribute('aria-hidden', 'false');
        if (typeof window.initAraCameraWindow === 'function') {
          window.initAraCameraWindow(cameraEl);
        }
        if (typeof cameraEl.ensureWindowPosition === 'function') {
          cameraEl.ensureWindowPosition();
        }
      }
      if (openBtn) openBtn.style.display = 'none';
    }

    function hideCamera() {
      if (cameraEl) {
        cameraEl.classList.remove('is-visible', 'has-warning', 'has-multi-warning', 'is-ok');
        cameraEl.classList.add('is-hidden-no-webcam');
        cameraEl.setAttribute('aria-hidden', 'true');
      }
      if (openBtn) openBtn.style.display = 'none';
    }

    function markNoWebcamConnected() {
      noWebcamConnected = true;
      window.__araNoWebcamConnected = true;
      window.__araWebcamAvailable = false;
      isPermissionAlertOpen = false;
      stopFaceMonitor();
      if (cameraStream) {
        try {
          cameraStream.getTracks().forEach(function (t) { t.stop(); });
        } catch (e) {}
        cameraStream = null;
      }
      if (preview) preview.srcObject = null;
      if (btnReloadCamEl) btnReloadCamEl.style.display = 'none';
      hideCamera();
      hideBigAlert();
    }

    function stopFaceMonitor() {
      if (animFrameId) {
        cancelAnimationFrame(animFrameId);
        animFrameId = null;
      }
      lastVideoTime = -1;
      faceMissingSince = null;
      hideBigAlert();
      if (faceWarning) faceWarning.classList.remove('is-visible');
      if (cameraEl) cameraEl.classList.remove('has-warning', 'has-multi-warning', 'is-ok');
      if (canvas) {
        var c = canvas.getContext('2d');
        if (c) c.clearRect(0, 0, canvas.width, canvas.height);
      }
    }

    function stopCamera() {
      stopFaceMonitor();
      if (cameraStream) {
        cameraStream.getTracks().forEach(function (t) { t.stop(); });
        cameraStream = null;
      }
      if (preview) preview.srcObject = null;
    }

    if (document.getElementById('cameraClose')) {
      document.getElementById('cameraClose').addEventListener('click', function () {
        stopCamera();
        hideCamera();
        updateStatus('dot-danger', 'Kamera ditutup');
      });
    }

    if (document.getElementById('cameraMinimize')) {
      document.getElementById('cameraMinimize').addEventListener('click', function () {
        if (cameraEl) cameraEl.classList.toggle('minimized');
      });
    }

    if (openBtn) {
      openBtn.addEventListener('click', function () {
        if (cameraStream) showCamera();
        else startCamera();
      });
    }

    var detectorInitPromise = null;
    var MEDIAPIPE_CACHE_NAME = 'ara-mediapipe-cache-v1';

    async function getCachedModelBuffer(url) {
      try {
        if ('caches' in window && window.caches) {
          var cache = await window.caches.open(MEDIAPIPE_CACHE_NAME);
          var cachedRes = await cache.match(url);
          if (!cachedRes) {
            var netRes = await fetch(url, { cache: 'force-cache' });
            if (netRes && netRes.ok) {
              try { await cache.put(url, netRes.clone()); } catch (putErr) {}
              cachedRes = netRes;
            }
          }
          if (cachedRes && cachedRes.ok) {
            var arrBuf = await cachedRes.arrayBuffer();
            return new Uint8Array(arrBuf);
          }
        }
      } catch (cacheErr) {}
      return null;
    }

    function initializeFaceDetector() {
      if (faceDetector) return Promise.resolve(faceDetector);
      if (detectorInitPromise) return detectorInitPromise;

      detectorInitPromise = (async function () {
        try {
          var localWasmPath = "<?= base_url() ?>models/mediapipe/wasm";
          var modelAssetPath = "<?= base_url() ?>models/mediapipe/blaze_face_short_range.tflite";

          // Muat WASM runtime lokal & buffer model dari CacheStorage secara paralel agar instan (<100ms)
          var results = await Promise.all([
            FilesetResolver.forVisionTasks(localWasmPath).catch(function () {
              return FilesetResolver.forVisionTasks("https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.35/wasm");
            }),
            getCachedModelBuffer(modelAssetPath)
          ]);

          var vision = results[0];
          var modelBuffer = results[1];
          var baseOptsGpu = modelBuffer
            ? { modelAssetBuffer: modelBuffer, delegate: "GPU" }
            : { modelAssetPath: modelAssetPath, delegate: "GPU" };
          var baseOptsCpu = modelBuffer
            ? { modelAssetBuffer: modelBuffer, delegate: "CPU" }
            : { modelAssetPath: modelAssetPath, delegate: "CPU" };

          try {
            faceDetector = await FaceDetector.createFromOptions(vision, {
              baseOptions: baseOptsGpu,
              runningMode: "VIDEO",
              minDetectionConfidence: MIN_DETECTION_CONFIDENCE
            });
          } catch (gpuErr) {
            faceDetector = await FaceDetector.createFromOptions(vision, {
              baseOptions: baseOptsCpu,
              runningMode: "VIDEO",
              minDetectionConfidence: MIN_DETECTION_CONFIDENCE
            });
          }

          if (cameraStream) {
            lastCameraDetectTime = 0;
            detectFaces(performance.now());
          }
          return faceDetector;
        } catch (error) {
          console.warn('MediaPipe fallback:', error);
          if (cameraStream) updateStatus('dot-ok', 'Kamera aktif');
          return null;
        } finally {
          detectorInitPromise = null;
        }
      })();

      return detectorInitPromise;
    }

    var isFaceMissingEpisodeLogged = false;
    var isMultiFaceEpisodeLogged = false;
    var isPermissionAlertOpen = false;

    async function getCameraPermissionState() {
      if (!navigator.permissions || typeof navigator.permissions.query !== 'function') {
        return 'unknown';
      }
      try {
        var status = await navigator.permissions.query({ name: 'camera' });
        return status && status.state ? status.state : 'unknown'; // 'granted' | 'prompt' | 'denied'
      } catch (e) {
        return 'unknown';
      }
    }

    async function acquireCameraStream() {
      // 1. Jika stream kamera dari pre-boot awal sudah aktif di video preview, langsung pakai (0ms!)
      if (preview && preview.srcObject && preview.srcObject.getTracks && preview.srcObject.getTracks().some(function (t) { return t.readyState === 'live'; })) {
        return preview.srcObject;
      }

      // 2. Jika pre-boot promise sedang berjalan, tunggu hasilnya tanpa membuka request duplikat
      if (window.__araEarlyCameraPromise) {
        var earlyPromise = window.__araEarlyCameraPromise;
        window.__araEarlyCameraPromise = null;
        try {
          var earlyStream = await earlyPromise;
          if (earlyStream && earlyStream.getTracks && earlyStream.getTracks().some(function (t) { return t.readyState === 'live'; })) {
            return earlyStream;
          }
        } catch (earlyErr) {
          if (
            isNoWebcamError(earlyErr) ||
            window.__araNoWebcamConnected ||
            (earlyErr && (earlyErr.name === 'NotAllowedError' || earlyErr.name === 'PermissionDeniedError' || earlyErr.name === 'SecurityError'))
          ) {
            throw earlyErr;
          }
        }
      }

      var constraintsList = [
        { video: { facingMode: 'user', width: { ideal: 320 }, height: { ideal: 320 }, frameRate: { ideal: 15, max: 24 } }, audio: false },
        { video: { facingMode: 'user' }, audio: false },
        { video: true, audio: false }
      ];
      var lastErr = null;

      for (var i = 0; i < constraintsList.length; i++) {
        try {
          return await navigator.mediaDevices.getUserMedia(constraintsList[i]);
        } catch (err) {
          lastErr = err;
          // Jika ditolak permission atau memang tidak ada kamera sama sekali (NotFoundError), hentikan pengulangan constraint
          if (
            err &&
            (err.name === 'NotAllowedError' ||
             err.name === 'PermissionDeniedError' ||
             err.name === 'SecurityError' ||
             err.name === 'NotFoundError' ||
             err.name === 'DevicesNotFoundError')
          ) {
            if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
              break;
            }
            throw err;
          }
        }
      }

      // Jika gagal karena kamera pertama sibuk / virtual camera, coba device videoinput lain yang memiliki deviceId
      if (navigator.mediaDevices && typeof navigator.mediaDevices.enumerateDevices === 'function') {
        try {
          var devices = await navigator.mediaDevices.enumerateDevices();
          var videoInputs = devices.filter(function (d) { return d && d.kind === 'videoinput' && d.deviceId; });
          for (var j = 0; j < videoInputs.length; j++) {
            try {
              return await navigator.mediaDevices.getUserMedia({
                video: { deviceId: { exact: videoInputs[j].deviceId } },
                audio: false
              });
            } catch (devErr) {
              lastErr = devErr;
            }
          }
        } catch (enumErr) {}
      }

      throw lastErr || new Error('Tidak dapat mengakses perangkat kamera');
    }

    async function startCamera(fromRetryBtn) {
      if (isStarting) return;
      var hasLiveTrack = cameraStream && cameraStream.getTracks && cameraStream.getTracks().some(function (t) { return t.readyState === 'live'; });
      if (hasLiveTrack) {
        if (isPermissionAlertOpen) {
          isPermissionAlertOpen = false;
          hideBigAlert();
        }
        showCamera();
        return;
      }
      isStarting = true;

      // Cek permission secara non-blocking agar tidak menunda pembukaan kamera
      getCameraPermissionState().then(function (initialPerm) {
        if (initialPerm === 'granted' && isPermissionAlertOpen) {
          isPermissionAlertOpen = false;
          hideBigAlert();
        }
      });

      if (btnDismissEl && fromRetryBtn) {
        btnDismissEl.innerHTML = '<span class="fa fa-spinner fa-spin"></span> &nbsp; Menghubungkan Kamera...';
      }

      if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
        markNoWebcamConnected();
        isStarting = false;
        return;
      }

      try {
        if (!preview || !preview.srcObject) {
          updateStatus('dot-loading', 'Menghubungkan...');
        }
        const stream = await acquireCameraStream();
        const hasLiveVideo = typeof window.__araHasLiveVideoTrack === 'function'
          ? window.__araHasLiveVideoTrack(stream)
          : !!(stream && stream.getVideoTracks && stream.getVideoTracks().some(function (t) { return t && t.readyState === 'live'; }));
        if (!hasLiveVideo) {
          try {
            if (stream && typeof stream.getTracks === 'function') {
              stream.getTracks().forEach(function (t) { t.stop(); });
            }
          } catch (stopErr) {}
          var noTrackErr = new Error('Requested device not found');
          noTrackErr.name = 'NotFoundError';
          throw noTrackErr;
        }

        cameraStream = stream;
        window.__araWebcamAvailable = true;
        hardwareBusyRetries = 0;
        if (preview && preview.srcObject !== stream) {
          preview.srcObject = stream;
        }

        cameraPermAttempts = 0;
        isPermissionAlertOpen = false;
        if (cameraEl) cameraEl.classList.remove('has-warning');
        if (faceWarning) faceWarning.classList.remove('is-visible');

        if (btnDismissEl) {
          btnDismissEl.innerHTML = '<span class="fa fa-check"></span> &nbsp; Saya Sudah di Depan Kamera';
        }
        if (btnReloadCamEl) {
          btnReloadCamEl.style.display = 'none';
        }
        hideBigAlert();

        updateStatus('dot-ok', '✓ Kamera aktif');
        showCamera();

        try {
          preview.play().catch(function () {});
        } catch (playErr) {}

        if (canvas && preview.videoWidth > 0) {
          canvas.width = preview.videoWidth;
          canvas.height = preview.videoHeight;
        } else if (preview) {
          preview.onloadedmetadata = function () {
            if (canvas && preview.videoWidth > 0) {
              canvas.width = preview.videoWidth;
              canvas.height = preview.videoHeight;
            }
          };
        }

        var cameraTrack = cameraStream.getVideoTracks()[0];
        if (cameraTrack) {
          cameraTrack.addEventListener('ended', function () {
            cameraStream = null;
            window.__araWebcamAvailable = false;
            if (preview) preview.srcObject = null;
            stopFaceMonitor();
            hideCamera();
            if (!document.hidden) {
              startCamera();
            }
          });
        }

        // Detektor wajah dimuat secara paralel — langsung deteksi di frame pertama tanpa jeda
        if (!faceDetector) {
          initializeFaceDetector().then(function () {
            lastCameraDetectTime = 0;
            detectFaces(performance.now());
          });
        } else {
          lastCameraDetectTime = 0;
          detectFaces(performance.now());
        }

      } catch (err) {
        var hasHw = await hasVideoInputHardware();
        var noCamErr = isNoWebcamError(err);

        // IMPORTANT (DO NOT OVERWRITE - see .agents/skills/mobile-uiux/SKILL.md):
        // Jika tidak ada webcam tersambung (NotFoundError / tidak ada perangkat videoinput),
        // langsung sembunyikan #cameraFloat dan jangan munculkan modal blokir izin kamera.
        if (noCamErr || !hasHw) {
          markNoWebcamConnected();
          return;
        }

        var permNow = await getCameraPermissionState();
        var isExplicitPermErr = !!(
          err &&
          (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError' || err.name === 'SecurityError')
        );
        var isPermissionDeniedErr = permNow !== 'granted' && (permNow === 'denied' || isExplicitPermErr);

        if (!isPermissionDeniedErr || permNow === 'granted') {
          hardwareBusyRetries++;
          console.warn('Perangkat kamera belum dapat menghasilkan stream (percobaan #' + hardwareBusyRetries + '):', err);
          if (isPermissionAlertOpen) {
            isPermissionAlertOpen = false;
            hideBigAlert();
          }
          if (btnReloadCamEl) {
            btnReloadCamEl.style.display = 'none';
          }
          hideCamera();
          if (hardwareBusyRetries >= MAX_HARDWARE_BUSY_RETRIES) {
            markNoWebcamConnected();
          }
        } else {
          // Webcam terdeteksi tersambung (hasHw === true), tetapi izin browser ditolak oleh peserta -> minta izin
          noWebcamConnected = false;
          window.__araNoWebcamConnected = false;
          cameraPermAttempts++;
          isPermissionAlertOpen = true;
          console.warn('Izin kamera belum diberikan (Percobaan #' + cameraPermAttempts + '):', err);
          updateStatus('dot-danger', 'Izin kamera belum disetujui');
          showCamera();
          if (cameraEl) cameraEl.classList.add('has-warning');
          if (faceWarning) {
            if (faceWarningText) faceWarningText.textContent = 'Izin kamera diperlukan selama tes berlangsung. Klik Izinkan Kamera.';
            faceWarning.className = 'camera-face-warning warning-danger is-visible';
          }
          if (btnDismissEl) {
            btnDismissEl.innerHTML = '<span class="fa fa-video-camera"></span> &nbsp; Minta Izin & Aktifkan Kamera Sekarang' + (cameraPermAttempts > 1 ? ' (Percobaan #' + cameraPermAttempts + ')' : '');
          }
          if (btnReloadCamEl) {
            btnReloadCamEl.style.display = 'block';
          }
          showBigAlert(
            'danger',
            'Izin Akses Kamera Diperlukan!',
            'Akses kamera belum disetujui atau tidak sengaja tertutup. Klik tombol "Allow / Izinkan" pada popup pojok kiri atas browser (atau klik ikon Gembok 🔒 di sebelah alamat website atas lalu ubah Camera menjadi Allow), kemudian klik tombol biru di bawah ini.',
            '<span class="fa fa-lock text-red"></span>&nbsp; Menunggu persetujuan kamera (Percobaan #' + cameraPermAttempts + ')'
          );
          if (cameraPermAttempts === 1 && typeof window.recordAraViolation === 'function') {
            window.recordAraViolation(
              'camera_permission_denied',
              'Izin Kamera Ditolak / Tidak Tersedia',
              'Akses kamera ditolak oleh peserta (' + (err && err.message ? err.message : 'Permission denied') + ').',
              'web'
            );
          }
        }
      } finally {
        isStarting = false;
      }
    }

    // 4 FPS (setiap 250ms) agar super mulus & tidak lag di perangkat peserta
    const CAMERA_FPS = 4;
    const FRAME_INTERVAL = 1000 / CAMERA_FPS;
    let lastCameraDetectTime = 0;

    function detectFaces(timestamp) {
      if (!cameraStream || !preview) return;

      if (!faceDetector) {
        animFrameId = requestAnimationFrame(detectFaces);
        return;
      }

      if (!timestamp) timestamp = performance.now();
      const elapsed = timestamp - lastCameraDetectTime;

      if (elapsed >= FRAME_INTERVAL) {
        lastCameraDetectTime = timestamp;
        if (preview.readyState >= 2 && preview.currentTime !== lastVideoTime) {
          try {
            const result = faceDetector.detectForVideo(
              preview,
              timestamp
            );
            processFaces(result);
            lastVideoTime = preview.currentTime;
          } catch (e) {
            console.warn('Face detection frame error:', e);
          }
        }
      }

      animFrameId = requestAnimationFrame(detectFaces);
    }

    function processFaces(result) {
      if (!canvas || !preview) return;

      if (preview.videoWidth && (canvas.width !== preview.videoWidth || canvas.height !== preview.videoHeight)) {
        canvas.width = preview.videoWidth;
        canvas.height = preview.videoHeight;
      }

      const ctx = canvas.getContext('2d');
      ctx.clearRect(0, 0, canvas.width, canvas.height);

      const faces = result.detections || [];

      if (faces.length === 0) {
        if (faceMissingSince === null) {
          faceMissingSince = performance.now();
        }
        const missingTime = performance.now() - faceMissingSince;

        if (missingTime >= FACE_MISSING_DELAY) {
          updateStatus('dot-danger', 'Wajah tidak terdeteksi!');
          if (cameraEl) {
            cameraEl.classList.remove('is-ok', 'has-multi-warning');
            cameraEl.classList.add('has-warning');
          }
          if (faceWarning) {
            if (faceWarningText) faceWarningText.textContent = 'Wajah tidak terdeteksi! Pastikan muka Anda menghadap kamera.';
            faceWarning.className = 'camera-face-warning warning-danger is-visible';
          }
          showBigAlert(
            'danger',
            'Peringatan: Wajah Tidak Terdeteksi!',
            'Sistem pengawasan mendeteksi bahwa wajah Anda tidak berada di depan kamera. Harap posisikan wajah Anda menghadap ke kamera.',
            '<span class="fa fa-search fa-spin"></span>&nbsp; Mencari wajah peserta...'
          );
          if (!isFaceMissingEpisodeLogged) {
            isFaceMissingEpisodeLogged = true;
            isMultiFaceEpisodeLogged = false;
            if (typeof window.recordAraViolation === 'function') {
              window.recordAraViolation(
                'face_missing',
                'Keluar Kamera / Wajah Tidak Terdeteksi',
                'Peserta terdeteksi keluar dari jangkauan kamera atau wajah tidak terlihat di depan kamera.',
                'web'
              );
            }
          }
        }
      } else if (faces.length === 1) {
        faceMissingSince = null;
        isFaceMissingEpisodeLogged = false;
        isMultiFaceEpisodeLogged = false;
        if (cameraEl) {
          cameraEl.classList.remove('has-warning', 'has-multi-warning');
          cameraEl.classList.add('is-ok');
        }
        if (faceWarning) {
          faceWarning.classList.remove('is-visible');
        }
        updateStatus('dot-ok', '✓ Wajah terdeteksi (1 peserta)');

        if (alertModalOpen) {
          if (modalIconWrap) modalIconWrap.className = 'face-alert-icon-wrap icon-success';
          if (modalIcon) modalIcon.className = 'fa fa-check-circle';
          if (modalTitle) modalTitle.textContent = '✓ Wajah Terdeteksi Kembali!';
          if (modalDesc) modalDesc.textContent = 'Terima kasih, wajah Anda telah terverifikasi kembali di depan kamera.';
          if (modalCamStatus) {
            modalCamStatus.className = 'face-alert-cam-status status-ok';
            modalCamStatus.innerHTML = '<span class="fa fa-check-circle text-green"></span>&nbsp; Wajah terdeteksi (1 peserta)';
          }
          if (modalLiveDot) modalLiveDot.className = 'live-dot dot-green';

          if (!autoHideTimeout) {
            autoHideTimeout = setTimeout(function () {
              hideBigAlert();
              autoHideTimeout = null;
            }, 800);
          }
        }
      } else {
        faceMissingSince = null;
        isFaceMissingEpisodeLogged = false;
        if (cameraEl) {
          cameraEl.classList.remove('is-ok', 'has-warning');
          cameraEl.classList.add('has-multi-warning');
        }
        if (faceWarning) {
          if (faceWarningText) faceWarningText.textContent = 'Peringatan: Terdeteksi ' + faces.length + ' orang di depan kamera! Hanya peserta yang diperbolehkan di depan kamera.';
          faceWarning.className = 'camera-face-warning warning-caution is-visible';
        }
        updateStatus('dot-warning', 'Terdeteksi ' + faces.length + ' wajah!');

        showBigAlert(
          'warning',
          'Peringatan: Terdeteksi Lebih Dari 1 Orang!',
          'Hanya 1 peserta yang diperbolehkan berada di depan kamera selama assessment. Harap pastikan tidak ada orang lain di dekat Anda.',
          '<span class="fa fa-users text-yellow"></span>&nbsp; Terdeteksi ' + faces.length + ' wajah di kamera!'
        );
        if (!isMultiFaceEpisodeLogged) {
          isMultiFaceEpisodeLogged = true;
          if (typeof window.recordAraViolation === 'function') {
            window.recordAraViolation(
              'multiple_faces',
              'Terdeteksi Lebih Dari 1 Wajah di Kamera',
              'Terdeteksi ' + faces.length + ' orang di depan kamera selama sesi assessment berlangsung.',
              'web'
            );
          }
        }
      }

      for (let i = 0; i < faces.length; i++) {
        const detection = faces[i];
        const box = detection.boundingBox;
        if (!box) continue;

        const isMulti = faces.length > 1;
        const color = isMulti ? '#f59e0b' : '#00ff00';
        const fillColor = isMulti ? 'rgba(245, 158, 11, 0.1)' : 'rgba(0, 255, 0, 0.08)';

        ctx.fillStyle = fillColor;
        ctx.fillRect(box.originX, box.originY, box.width, box.height);

        ctx.strokeStyle = color;
        ctx.lineWidth = 4;
        ctx.strokeRect(
          box.originX,
          box.originY,
          box.width,
          box.height
        );

        const cornerLen = Math.min(22, box.width * 0.22, box.height * 0.22);
        ctx.lineWidth = 6;
        ctx.beginPath();
        ctx.moveTo(box.originX, box.originY + cornerLen);
        ctx.lineTo(box.originX, box.originY);
        ctx.lineTo(box.originX + cornerLen, box.originY);
        ctx.moveTo(box.originX + box.width - cornerLen, box.originY);
        ctx.lineTo(box.originX + box.width, box.originY);
        ctx.lineTo(box.originX + box.width, box.originY + cornerLen);
        ctx.moveTo(box.originX + box.width, box.originY + box.height - cornerLen);
        ctx.lineTo(box.originX + box.width, box.originY + box.height);
        ctx.lineTo(box.originX + box.width - cornerLen, box.originY + box.height);
        ctx.moveTo(box.originX + cornerLen, box.originY + box.height);
        ctx.lineTo(box.originX, box.originY + box.height);
        ctx.lineTo(box.originX, box.originY + box.height - cornerLen);
        ctx.stroke();

        const cx = box.originX + box.width / 2;
        const cy = box.originY + box.height / 2;
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.6)';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(cx - 7, cy); ctx.lineTo(cx + 7, cy);
        ctx.moveTo(cx, cy - 8); ctx.lineTo(cx, cy + 8);
        ctx.stroke();

        const labelText = isMulti ? '⚠️ WAJAH ' + (i + 1) : '✓ WAJAH TERDETEKSI';
        ctx.save();
        ctx.translate(cx, Math.max(20, box.originY - 14));
        ctx.scale(-1, 1);
        ctx.font = 'bold 12px Arial, sans-serif';
        const tw = ctx.measureText(labelText).width;
        const pw = tw + 16;
        const ph = 22;
        ctx.fillStyle = 'rgba(15, 23, 42, 0.85)';
        ctx.fillRect(-pw / 2, -ph / 2, pw, ph);
        ctx.strokeStyle = color;
        ctx.lineWidth = 1.5;
        ctx.strokeRect(-pw / 2, -ph / 2, pw, ph);
        ctx.fillStyle = '#ffffff';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(labelText, 0, 0);
        ctx.restore();
      }
    }

    /*
     * ============================================================
     * ARA FLOATING WINDOW MANAGER (120FPS GPU TRANSLATE3D + 1:1 SQUARE)
     * - 1:1 Cursor-Locked Dragging via Header / Body (Edge-to-Edge 0..100% Viewport)
     * - 8-Direction Resizing from All 4 Outer Edges (N, S, E, W) & 4 Corners (NW, NE, SW, SE)
     * - Locked 1:1 Square Aspect Ratio (Kotak 1:1)
     * - Immune to document.body.style.zoom because mounted on document.documentElement
     * ============================================================
     */
    if (cameraEl && typeof window.initAraCameraWindow === 'function') {
      window.initAraCameraWindow(cameraEl);
    }

    // Cek berkala hanya jika webcam memang tersedia (jangan tampilkan paksa bila tidak ada webcam tersambung)
    setInterval(function () {
      if (document.hidden) return;
      var hasActiveStream = cameraStream && cameraStream.getTracks && cameraStream.getTracks().some(function (t) { return t.readyState === 'live'; });
      if (hasActiveStream) {
        if (isPermissionAlertOpen) {
          isPermissionAlertOpen = false;
          hideBigAlert();
        }
        showCamera();
        return;
      }
      if (noWebcamConnected) {
        hideCamera();
        return;
      }
      if (!isStarting) {
        startCamera();
      }
    }, 3500);

    window.addEventListener('focus', function () {
      var hasActiveStream = cameraStream && cameraStream.getTracks && cameraStream.getTracks().some(function (t) { return t.readyState === 'live'; });
      if (hasActiveStream || isStarting) return;
      if (noWebcamConnected) {
        hasVideoInputHardware().then(function (hasHw) {
          if (hasHw) {
            noWebcamConnected = false;
            window.__araNoWebcamConnected = false;
            hardwareBusyRetries = 0;
            startCamera();
          }
        });
        return;
      }
      startCamera();
    });

    if (navigator.mediaDevices && typeof navigator.mediaDevices.addEventListener === 'function') {
      navigator.mediaDevices.addEventListener('devicechange', function () {
        hasVideoInputHardware().then(function (hasHw) {
          var hasActiveStream = cameraStream && cameraStream.getTracks && cameraStream.getTracks().some(function (t) { return t.readyState === 'live'; });
          if (!hasHw) {
            markNoWebcamConnected();
            return;
          }
          noWebcamConnected = false;
          window.__araNoWebcamConnected = false;
          hardwareBusyRetries = 0;
          if (!hasActiveStream && !isStarting) {
            startCamera();
          }
        });
      });
    }

    if (navigator.permissions && navigator.permissions.query) {
      navigator.permissions.query({ name: 'camera' }).then(function (permStatus) {
        var hasActiveStream = cameraStream && cameraStream.getTracks && cameraStream.getTracks().some(function (t) { return t.readyState === 'live'; });
        if (permStatus.state === 'granted') {
          isPermissionAlertOpen = false;
          hideBigAlert();
          if (hasActiveStream) {
            showCamera();
          }
        }
        permStatus.onchange = function () {
          noWebcamConnected = false;
          window.__araNoWebcamConnected = false;
          hardwareBusyRetries = 0;
          if (permStatus.state === 'granted') {
            isPermissionAlertOpen = false;
            hideBigAlert();
          }
          startCamera();
        };
      }).catch(function () {});
    }

    window.addEventListener('beforeunload', stopCamera); 
    // Inisialisasi detektor wajah secara paralel hanya jika perangkat videoinput terdeteksi (hemat bandwidth & CPU pada PC tanpa webcam)
    <?php // if ($request->recording == 1) { ?>
    hasVideoInputHardware().then(function (hasHw) {
      if (hasHw && !noWebcamConnected && !window.__araNoWebcamConnected) {
        initializeFaceDetector();
      }
    });
    startCamera();
    <?php // } ?> 
  })();
</script>

<script>
  let screenStream = null;
  let mediaRecorder = null;
  let chunkIndex = 0;
  let recordingSession = Date.now();

  window.startScreenRecordingLite = async function() {
      try {
          screenStream = await navigator.mediaDevices.getDisplayMedia({
              video: {
                  width: { ideal: 854 },
                  height: { ideal: 480 },
                  frameRate: { ideal: 5, max: 8 }
              },
              audio: false
          });

          mediaRecorder = new MediaRecorder(screenStream, {
              mimeType: "video/webm;codecs=vp8",
              videoBitsPerSecond: 250000
          });

          mediaRecorder.ondataavailable = function(e) {
              if (e.data && e.data.size > 0) {
                  uploadRecordingChunk(e.data);
              }
          };

          mediaRecorder.start(10000);

          console.log("Light screen recording started");

      } catch (err) {
          console.log("Screen recording gagal / tidak diizinkan:", err);
      }
  };

  window.stopScreenRecordingLite = function() {
      if (mediaRecorder && mediaRecorder.state !== "inactive") {
          mediaRecorder.stop();
      }

      if (screenStream) {
          screenStream.getTracks().forEach(track => track.stop());
      }

      setTimeout(function() {
          finalizeRecording();
      }, 1500);
  };

  function uploadRecordingChunk(blob) {
      let formData = new FormData();

      formData.append("video", blob, "chunk_" + chunkIndex + ".webm");
      formData.append("session_id", recordingSession);
      formData.append("chunk_index", chunkIndex);
      formData.append("userID", $("#hid_user_id").val());
      formData.append("examID", $("#hid_exam_id").val());
      formData.append("classID", $("#hid_class_id").val());

      fetch(base_url + "Exam/upload_screen_chunk", {
          method: "POST",
          body: formData
      });

      chunkIndex++;
  }

  function finalizeRecording() {
      let formData = new FormData();

      formData.append("session_id", recordingSession);
      formData.append("userID", $("#hid_user_id").val());
      formData.append("examID", $("#hid_exam_id").val());
      formData.append("classID", $("#hid_class_id").val());

      fetch(base_url + "Exam/finalize_screen_recording", {
          method: "POST",
          body: formData
      })
      .then(res => res.text())
      .then(res => console.log(res));
  }

  window.addEventListener("beforeunload", function(){
      if(mediaRecorder){
          stopScreenRecordingLite();
      }
  });
</script>
</body>
</html>
