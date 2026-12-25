<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= APP_NAME ?> | Assessment</title>
  
  <?php include "includes/include_js_css.php"; ?>

</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
  <?php $this->load->view('includes/new_header'); ?>
  <?php $sidebar_active = 'exam'; ?>
  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="pt-[110px] pb-20 min-h-screen" :class="sidebarOpen ? 'lg:ml-[250px]' : ''">
    <div class="p-4 sm:p-6 lg:p-8">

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
        <div class="relative z-10 p-6 sm:p-8">
          <h2 class="text-white text-xl font-bold">Informasi Assessment</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-4 sm:p-6">
        <div class="bg-white rounded-2xl p-4 sm:p-6">
          
          <?php if (isset($err)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
              <?= $err ?>
            </div>
          <?php endif; ?>

          <?php if (isset($request)): ?>
            
            <form method="POST" action="<?= base_url() ?>Assessment/update" enctype="multipart/form-data" class="space-y-5">
              <input type="hidden" id="classID" name="classID" value="<?= $classID ?>" />
              <input type="hidden" id="reqID" name="reqID" value="<?= $req ?>" />

              <!-- Judul Assessment -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Judul Assessment</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="examTitle"
                  id="examTitle"
                  value="<?= $request->examTitle ?>"
                  placeholder="Nama Kelas.." />
              </div>

              <!-- Kategori Assessment -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Kategori Assessment</label>
                <select name="categoryID" id="categoryID"
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                  <option value="-1">- Tidak ada -</option>
                  <?php foreach($category as $c) : ?>
                    <option value="<?= $c->categoryID ?>" <?= ($c->categoryID == $request->categoryID) ? "selected" : "" ?>><?= $c->categoryNm ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Tgl Mulai & Tgl Selesai -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Mulai</label>
                  <input type="text" required readonly
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime"
                    name="startDt"
                    id="startDt"
                    value="<?= ($request->startDt == null) ? '' : date('Y-m-d H:i:s',strtotime($request->startDt)) ?>" />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Selesai</label>
                  <input type="text" required readonly
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime"
                    name="endDt"
                    id="endDt"
                    value="<?= ($request->endDt == null) ? '' : date('Y-m-d H:i:s',strtotime($request->endDt)) ?>" />
                </div>
              </div>

              <!-- Duration -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Duration</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="duration"
                    id="duration"
                    value="<?= $request->duration ?>"
                    placeholder="Duration.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Type</label>
                  <select name="durationTypeID" id="durationTypeID"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                    <?php foreach($duration_type as $value) : ?>
                      <option value="<?= $value->durationTypeID ?>" <?= ($request->durationTypeID == $value->durationTypeID) ? "selected" : "" ?>><?= $value->durationNm ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- Grace Period -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Grace Period</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="graceDuration"
                    id="graceDuration"
                    value="<?= $request->graceDuration ?>"
                    placeholder="Grace Duration.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Type</label>
                  <select name="graceDurationType" id="graceDurationType"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                    <?php foreach($duration_type as $value) : ?>
                      <option value="<?= $value->durationTypeID ?>" <?= ($request->graceDurationType == $value->durationTypeID) ? "selected" : "" ?>><?= $value->durationNm ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- Durasi Per Soal (Pauli) -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Durasi Per Soal (Pauli)</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="durationEach"
                    id="durationEach"
                    value="<?= $request->durationEach ?>"
                    placeholder="Durasi Per Soal.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Type</label>
                  <select name="durationEachType" id="durationEachType"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                    <?php foreach($duration_type as $value) : ?>
                      <option value="<?= $value->durationTypeID ?>" <?= ($request->durationEachType == $value->durationTypeID) ? "selected" : "" ?>><?= $value->durationNm ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <!-- Jumlah Kolom (Pauli) -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Jumlah Kolom (Pauli)</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="pauliCol" value="<?= $request->pauliCol ?>" id="pauliCol" />
                </div>
                <!-- Jumlah Baris (Pauli) -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Jumlah Baris (Pauli)</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="pauliRow" value="<?= $request->pauliRow ?>" id="pauliRow" />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <!-- Max Answers -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Max Answers</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="maxAnswer" value="<?= $request->maxAnswer ?>" id="maxAnswer" />
                </div>
                <!-- Sequence -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Sequence</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="examSeq" value="<?= $request->examSeq ?>" id="examSeq" />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <!-- Num Question In Page -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Num Question In Page</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="questionShownNum" value="<?= $request->questionShownNum ?>" id="questionShownNum" />
                </div>
                <!-- Num Group Items -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Num Group Items</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="groupItems" value="<?= $request->groupItems ?>" id="groupItems" />
                </div>
              </div>

              <!-- Checkboxes -->
              <div class="grid grid-cols-2 md:grid-cols-3 gap-y-4 gap-x-6 pt-2">
                <?php 
                  $checkboxes = [
                    ['label' => 'Stop Gap ?', 'name' => 'stopGap', 'val' => $request->stopGap],
                    ['label' => 'Proceed ?', 'name' => 'proceed', 'val' => $request->proceed],
                    ['label' => 'Checkable ?', 'name' => 'checkable', 'val' => $request->checkable],
                    ['label' => 'Exportable ?', 'name' => 'exportable', 'val' => $request->exportable],
                    ['label' => 'Short Answer ?', 'name' => 'shortAnswer', 'val' => $request->shortAnswer],
                    ['label' => 'Manual Scoring ?', 'name' => 'manualScoring', 'val' => $request->manualScoring],
                    ['label' => 'Pauli Test ?', 'name' => 'isPauli', 'val' => $request->isPauli],
                    ['label' => 'Mandatory ?', 'name' => 'mandatory', 'val' => $request->mandatory],
                    ['label' => 'Grouping ?', 'name' => 'grouping', 'val' => $request->grouping],
                    ['label' => 'Show Time ?', 'name' => 'showTime', 'val' => $request->showTime],
                    ['label' => 'Shuffle ?', 'name' => 'shuffle', 'val' => $request->shuffle],
                    ['label' => 'Can Retake ?', 'name' => 'retake', 'val' => $request->retake],
                    ['label' => 'Open Result ?', 'name' => 'openResult', 'val' => $request->openResult],
                    ['label' => 'Link Prev Result ?', 'name' => 'linkPrevResult', 'val' => $request->linkPrevResult],
                    ['label' => 'Show Notif ?', 'name' => 'showNotif', 'val' => $request->showNotif],
                    ['label' => 'Recording ?', 'name' => 'recording', 'val' => $request->recording],
                    ['label' => 'Active ?', 'name' => 'active', 'val' => $request->active],
                  ];
                  foreach($checkboxes as $cb):
                ?>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="checkbox"
                    name="<?= $cb['name'] ?>"
                    id="<?= $cb['name'] ?>"
                    value="1"
                    <?= $cb['val'] == 1 ? 'checked' : '' ?>
                    class="w-5 h-5 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600"><?= $cb['label'] ?></span>
                </label>
                <?php endforeach; ?>
              </div>

              <!-- Deskripsi (Contoh Soal) -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi (Contoh Soal)</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="description" id="description" rows="5" placeholder="Deskripsi (Contoh).." style="min-height: 200px"><?= $request->description ?></textarea>
              </div>

              <!-- Deskripsi (Aktual) -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi (Aktual)</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="description2" id="description2" rows="5" placeholder="Deskripsi (Aktual).." style="min-height: 200px"><?= $request->description2 ?></textarea>
              </div>

              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Countdown (detik)</label>
                <input type="number" required name="countdown" id="countdown"
                  class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  placeholder="Countdown..." value="<?= $request->countdown ?>" />
              </div>

              <!-- Notification Text -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Notification Text</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="notifText" id="notifText" rows="5" placeholder="Notification Text.." style="min-height: 200px"><?= $request->notifText ?></textarea>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Update Assessment
                </button>
              </div>

            </form>

          <?php else: ?>
            
            <form method="POST" action="<?= base_url() ?>Assessment/save" enctype="multipart/form-data" class="space-y-5">
              <input type="hidden" id="classID" name="classID" value="<?= $classID ?>" />

              <!-- Judul Assessment -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Judul Assessment</label>
                <input type="text" required
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="examTitle"
                  id="examTitle"
                  placeholder="Judul Assessment.." />
              </div>

              <!-- Kategori Assessment -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Kategori Assessment</label>
                <select name="categoryID" id="categoryID"
                  class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                  <option value="-1">- Tidak ada -</option>
                  <?php foreach($category as $c) : ?>
                    <option value="<?= $c->categoryID ?>"><?= $c->categoryNm ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Tgl Mulai & Tgl Selesai -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Mulai</label>
                  <input type="text" required readonly
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime"
                    name="startDt"
                    id="startDt" />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Tgl Selesai</label>
                  <input type="text" required readonly
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400 datetime"
                    name="endDt"
                    id="endDt" />
                </div>
              </div>

              <!-- Duration -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Duration</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="duration"
                    id="duration"
                    placeholder="Duration.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Type</label>
                  <select name="durationTypeID" id="durationTypeID"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                    <?php foreach($duration_type as $value) : ?>
                      <option value="<?= $value->durationTypeID ?>"><?= $value->durationNm ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- Grace Period -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Grace Period</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="graceDuration"
                    id="graceDuration"
                    placeholder="Grace Duration.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Type</label>
                  <select name="graceDurationType" id="graceDurationType"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                    <?php foreach($duration_type as $value) : ?>
                      <option value="<?= $value->durationTypeID ?>"><?= $value->durationNm ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- Durasi Per Soal (Pauli) -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Durasi Per Soal (Pauli)</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="durationEach"
                    id="durationEach"
                    placeholder="Duration Per Soal.." />
                </div>
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Type</label>
                  <select name="durationEachType" id="durationEachType"
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400">
                    <?php foreach($duration_type as $value) : ?>
                      <option value="<?= $value->durationTypeID ?>"><?= $value->durationNm ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <!-- Jumlah Kolom (Pauli) -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Jumlah Kolom (Pauli)</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="pauliCol" id="pauliCol" />
                </div>
                <!-- Jumlah Baris (Pauli) -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Jumlah Baris (Pauli)</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="pauliRow" id="pauliRow" />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <!-- Max Answers -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Max Answers</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="maxAnswer" id="maxAnswer" />
                </div>
                <!-- Sequence -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Sequence</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="examSeq" id="examSeq" />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <!-- Num Question In Page -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Num Question In Page</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="questionShownNum" id="questionShownNum" />
                </div>
                <!-- Num Group Items -->
                <div>
                  <label class="block text-neutral-500 text-xs font-bold mb-2">Num Group Items</label>
                  <input type="number" required
                    class="w-full h-14 bg-gray-200 rounded-2xl px-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                    name="groupItems" id="groupItems" />
                </div>
              </div>

              <!-- Checkboxes -->
              <div class="grid grid-cols-2 md:grid-cols-3 gap-y-4 gap-x-6 pt-2">
                <?php 
                  $checkboxes = [
                    ['label' => 'Stop Gap ?', 'name' => 'stopGap'],
                    ['label' => 'Proceed ?', 'name' => 'proceed'],
                    ['label' => 'Checkable ?', 'name' => 'checkable'],
                    ['label' => 'Exportable ?', 'name' => 'exportable'],
                    ['label' => 'Short Answer ?', 'name' => 'shortAnswer'],
                    ['label' => 'Manual Scoring ?', 'name' => 'manualScoring'],
                    ['label' => 'Pauli Test ?', 'name' => 'isPauli'],
                    ['label' => 'Mandatory ?', 'name' => 'mandatory'],
                    ['label' => 'Grouping ?', 'name' => 'grouping'],
                    ['label' => 'Show Time ?', 'name' => 'showTime'],
                    ['label' => 'Shuffle ?', 'name' => 'shuffle'],
                    ['label' => 'Can Retake ?', 'name' => 'retake'],
                    ['label' => 'Open Result ?', 'name' => 'openResult'],
                    ['label' => 'Link Prev Result ?', 'name' => 'linkPrevResult'],
                    ['label' => 'Show Notif ?', 'name' => 'showNotif'],
                    ['label' => 'Recording ?', 'name' => 'recording'],
                    ['label' => 'Active ?', 'name' => 'active'],
                  ];
                  foreach($checkboxes as $cb):
                ?>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="checkbox"
                    name="<?= $cb['name'] ?>"
                    id="<?= $cb['name'] ?>"
                    value="1"
                    class="w-5 h-5 accent-sky-500" />
                  <span class="text-xs font-bold text-zinc-600"><?= $cb['label'] ?></span>
                </label>
                <?php endforeach; ?>
              </div>

              <!-- Deskripsi (Contoh Soal) -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi (Contoh Soal)</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="description" id="description" rows="5" placeholder="Deskripsi (Contoh Soal).." style="min-height: 200px"></textarea>
              </div>

              <!-- Deskripsi (Aktual) -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Deskripsi (Aktual)</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="description2" id="description2" rows="5" placeholder="Deskripsi (Aktual).." style="min-height: 200px"></textarea>
              </div>

              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Countdown (detik)</label>
                <input type="number" required name="countdown" id="countdown"
                  class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  placeholder="Countdown..." value="5" />
              </div>

              <!-- Notification Text -->
              <div>
                <label class="block text-neutral-500 text-xs font-bold mb-2">Notification Text</label>
                <textarea class="w-full bg-gray-200 rounded-2xl p-6 text-black text-xs font-bold outline-none focus:ring-2 focus:ring-sky-400"
                  name="notifText" id="notifText" rows="5" placeholder="Notification Text.." style="min-height: 200px"></textarea>
              </div>

              <!-- Submit Button -->
              <div class="pt-4">
                <button type="submit"
                  name="sbmtBttn"
                  id="sbmtBttn"
                  class="w-full h-14 bg-gradient-to-r from-cyan-300 to-sky-500 rounded-2xl shadow-[0px_4px_4px_rgba(0,0,0,0.25)] text-white text-xs font-bold hover:opacity-90 transition-opacity">
                  Submit Assessment
                </button>
              </div>

            </form>

          <?php endif; ?>

        </div>
      </div>

    </div>
  </main>

  <script type="text/javascript" src="<?= base_url() ?>dist/js/insert_exam.js"></script>

  <?php include "includes/footer3.php" ?>
</body>
</html>
